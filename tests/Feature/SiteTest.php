<?php

namespace Tests\Feature;

use App\Http\Middleware\AddTrailingSlash;
use App\Http\Middleware\CanonicalDomain;
use App\Mail\NewRequestMail;
use App\Models\ContactRequest;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        // De testclient haalt zelf de slash aan het eind weg; de middleware testen we hieronder apart.
        $this->withoutMiddleware(AddTrailingSlash::class);

        Page::create(['wp_id' => 1, 'path' => '', 'title' => 'ITproject.nl – Jouw IT project uitbesteden', 'content' => '<h2>Opdrachtgevers</h2><img src="/wp-content/a.png" alt="A"><img src="/wp-content/b.png" alt="B"><h1>Bekijk de opties</h1><p>Tekst</p>', 'seo_title' => 'IT Werkzaamheden Uitbesteden | ITproject.nl']);
        Page::create(['wp_id' => 2, 'path' => 'cablemanagement', 'title' => 'Cablemanagement', 'content' => '<h1>Cablemanagement</h1><p>Kabels</p><h1>Tweede</h1>', 'has_form' => true, 'seo_description' => 'Omschrijving']);
        Page::create(['wp_id' => 3, 'path' => 'montage', 'title' => 'Montage', 'content' => '<p>Monitorarmen</p>']);
        Page::create(['wp_id' => 4, 'path' => 'project-bespreken', 'title' => 'Project bespreken', 'content' => '<h1>Informatie aanvragen:</h1>', 'has_form' => true]);
        Page::create(['wp_id' => 5, 'path' => 'pos-laten-vervangen', 'title' => 'POS laten vervangen', 'content' => '']);
        Page::create(['wp_id' => 6, 'path' => 'verborgen', 'title' => 'Verborgen', 'content' => '<p>x</p>', 'noindex' => true]);
    }

    public function test_pages_load_on_their_wordpress_urls(): void
    {
        foreach (['/', '/cablemanagement/', '/montage/', '/project-bespreken/', '/pos-laten-vervangen/'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_urls_without_trailing_slash_redirect_permanently(): void
    {
        $middleware = new AddTrailingSlash;
        $next = fn () => response('ok');

        $response = $middleware->handle(Request::create('http://localhost/montage'), $next);
        $this->assertSame(301, $response->getStatusCode());
        $this->assertSame('http://localhost/montage/', $response->headers->get('Location'));

        foreach ([Request::create('http://localhost/'), Request::create('http://localhost/montage/'), Request::create('http://localhost/sitemap.xml'), Request::create('http://localhost/contactformulier', 'POST')] as $request) {
            $this->assertSame('ok', $middleware->handle($request, $next)->getContent());
        }
    }

    public function test_unknown_page_is_404(): void
    {
        $this->get('/bestaat-niet/')->assertNotFound()->assertSee('noindex', false);
    }

    public function test_seo_title_description_canonical_and_noindex(): void
    {
        // config/seo.php gaat voor op Yoast
        $this->get('/')->assertSee('<title>'.config('seo.pages')['']['title'].'</title>', false);
        $this->get('/cablemanagement/')
            ->assertSee('<title>Cablemanagement uitbesteden - ITproject.nl</title>', false)
            ->assertSee('<meta name="description" content="'.e(config('seo.pages')['cablemanagement']['description']).'">', false)
            ->assertDontSee('content="Omschrijving"', false)
            ->assertSee('<link rel="canonical" href="http://localhost/cablemanagement/">', false);
        // Niet in config/seo.php: titel uit de paginatitel, beschrijving uit Yoast
        Page::create(['wp_id' => 9, 'path' => 'los', 'title' => 'Losse pagina', 'content' => '<p>x</p>', 'seo_title' => 'Oud | ITProject.nl', 'seo_description' => 'Yoast-tekst']);
        $this->get('/los/')->assertSee('<title>Losse pagina - ITproject.nl</title>', false)->assertSee('content="Yoast-tekst"', false);
        $this->get('/verborgen/')->assertSee('noindex', false);
    }

    public function test_exactly_one_h1_per_page(): void
    {
        foreach (['/', '/cablemanagement/', '/montage/', '/project-bespreken/', '/pos-laten-vervangen/'] as $url) {
            $this->assertSame(1, substr_count($this->get($url)->getContent(), '<h1'), $url);
        }
    }

    public function test_images_in_a_row_are_grouped_and_use_media_url(): void
    {
        config(['site.media_url' => 'https://cablemanagement.nl']);
        $this->get('/')->assertSee('<div class="img-row"><img decoding="async" src="https://cablemanagement.nl/wp-content/a.png" alt="A"', false);
    }

    public function test_home_shows_every_section_from_the_seeded_content(): void
    {
        Page::query()->delete();
        $this->seed();

        $response = $this->get('/')->assertOk()
            ->assertSee('<a href="/diensten/">Diensten</a>', false)
            ->assertSee('<a href="tel:+31852392040">', false)
            ->assertDontSee('content-blok', false);
        foreach (['Opdrachtgevers & Projecten', 'Bekijk de opties', 'Call inplannen', 'Contact', 'IT werkzaamheden uitbesteden', 'Partner voor het uitbesteden', 'Waarom ITproject.nl?', 'Ons team', 'handen uit de mouwen'] as $text) {
            $response->assertSeeText($text);
        }
    }

    public function test_missing_wordpress_images_are_left_out(): void
    {
        $this->get('/')->assertDontSee('/wp-content/', false)->assertSee('Opdrachtgevers');
    }

    public function test_seeder_fills_all_pages_and_can_run_again(): void
    {
        Page::query()->delete();
        $this->seed();
        $this->seed();

        $this->assertSame(24, Page::count());
        foreach (Page::all() as $page) {
            $this->get($page->url())->assertOk()->assertDontSee('/wp-content/', false);
        }
    }

    public function test_image_with_heading_becomes_cards(): void
    {
        Page::create(['wp_id' => 7, 'path' => 'diensten', 'title' => 'Diensten', 'content' => '<h1>Onze Diensten</h1><img src="/a.jpg" alt="A"><h2>Floorwalkers</h2><img src="/b.jpg" alt="B"><h2>Hardware uitrol</h2>']);
        $html = $this->get('/diensten/')->assertSee('<div class="cards"><div class="card"><img decoding="async" src="/a.jpg" alt="A"><h2><a href="/floorwalkers/">Floorwalkers</a></h2></div>', false)->getContent();
        $this->assertSame(2, substr_count($html, 'class="card"'));
    }

    public function test_single_image_with_heading_and_text_is_not_a_card(): void
    {
        Page::create(['wp_id' => 8, 'path' => 'kabels', 'title' => 'Kabels', 'content' => '<h1>Kabels</h1><img src="/logo.png" alt="L"><h2>Cablemanagement</h2><p>Lange tekst</p><h2>Waarom</h2><p>Meer</p><img src="/foto.jpg" alt="F"><h2>Contact</h2>']);
        $this->get('/kabels/')->assertDontSee('class="cards"', false)->assertSee('<p>Lange tekst</p>', false);
    }

    public function test_every_service_page_has_hero_text_and_sidebar(): void
    {
        Page::query()->delete();
        $this->seed();
        $menu = collect(config('site.menu'))->firstWhere('url', '/diensten/')['children'];
        $this->assertEqualsCanonicalizing(array_map(fn ($item) => trim($item['url'], '/'), $menu), array_keys(config('site.services')));

        foreach (config('site.services') as $path => $service) {
            $this->assertFileExists(public_path($service['image']));
            $title = Page::where('path', $path)->value('title');
            $html = $this->get("/{$path}/")->assertOk()
                ->assertSeeInOrder(['<h1 class="hero__title">'.$title, 'dé partner bij de uitrol', 'aria-label="Kruimelpad"', 'service__main', 'id="contactformulier"', 'Onze diensten', 'Projecten', 'Tarieven'], false)
                ->assertDontSee('<h2>'.$title.'</h2>', false)
                ->assertDontSee('Heb je te maken met de aanschaf van nieuwe computers')
                ->getContent();

            foreach (['<h1', 'id="contactformulier"', 'aria-label="Kruimelpad"', '"BreadcrumbList"'] as $once) {
                $this->assertSame(1, substr_count($html, $once), "{$path}: {$once}");
            }
            $sidebar = substr($html, strpos($html, 'service__links'), 1500);
            $this->assertStringNotContainsString('href="/'.$path.'/"', $sidebar);
        }

        $this->get('/hardware-uitrol/')->assertSeeText('Waarom een hardware-uitrol uitbesteden?')->assertSeeText('Pilot inplannen?')->assertSee('Logo van HagaZiekenhuis');
        $this->get('/hardware-transport/')->assertSee('binnenkort meer informatie');
    }

    public function test_empty_page_shows_a_message_instead_of_nothing(): void
    {
        $this->get('/pos-laten-vervangen/')->assertSee('binnenkort meer informatie');
    }

    public function test_subject_only_on_project_bespreken(): void
    {
        $this->get('/project-bespreken/')->assertSee('Waar wil je het over hebben?');
        $this->get('/cablemanagement/')->assertSee('Stuur ons een bericht')->assertDontSee('Waar wil je het over hebben?');
        $this->get('/montage/')->assertDontSee('Stuur ons een bericht');
    }

    public function test_project_bespreken_and_informatie_aanvragen_have_the_same_content(): void
    {
        Page::query()->delete();
        $this->seed();

        $main = function (string $path): string {
            $html = $this->get("/{$path}/")->assertOk()->assertSee('Waar wil je het over hebben?')->getContent();
            preg_match('~<article class="section">.*?</article>~s', $html, $match);

            // Alleen de pagina waar het bericht vandaan komt (en het CSRF-token) mag verschillen.
            return preg_replace(['~name="source_url" value="[^"]*"~', '~name="_token" value="[^"]*"~'], '', $match[0]);
        };

        $this->assertSame($main('project-bespreken'), $main('informatie-aanvragen'));
    }

    public function test_old_email_in_wordpress_content_becomes_contact_email(): void
    {
        config(['site.company.email' => 'contact@voorbeeld.nl']);
        Page::create(['wp_id' => 90, 'path' => 'oud-adres', 'title' => 'Oud adres', 'seo_description' => 'Mail projecten@cablemanagement.nl', 'content' => '<p>Mail <a href="mailto:projecten@cablemanagement.nl">projecten@cablemanagement.nl</a>.</p>']);

        $this->get('/oud-adres/')->assertOk()
            ->assertSee('<a href="mailto:contact@voorbeeld.nl">contact@voorbeeld.nl</a>.', false)
            ->assertSee('content="Mail contact@voorbeeld.nl"', false)
            ->assertDontSee('@cablemanagement.nl');
    }

    public function test_contact_form_saves_and_mails(): void
    {
        config(['site.company.email' => 'contact@voorbeeld.nl']);
        Mail::fake();

        $this->from('http://localhost/project-bespreken/')
            ->post('/contactformulier', ['name' => 'Wouter', 'email' => 'test@example.com', 'subject' => 'Floorwalkers', 'message' => 'Hallo', 'source_url' => 'http://localhost/project-bespreken/'])
            ->assertRedirect('http://localhost/project-bespreken/#contactformulier')
            ->assertSessionHas('contact_sent');

        $request = ContactRequest::sole();
        $this->assertSame('Floorwalkers', $request->subject);
        Mail::assertSent(NewRequestMail::class, fn ($mail) => $mail->hasTo('contact@voorbeeld.nl') && $mail->hasReplyTo('test@example.com'));
    }

    public function test_contact_form_validation_and_unknown_subject(): void
    {
        Mail::fake();
        $this->post('/contactformulier', ['name' => '', 'email' => 'geen-mail', 'message' => ''])->assertSessionHasErrors(['name', 'email', 'message']);
        $this->post('/contactformulier', ['name' => 'A', 'email' => 'a@b.nl', 'message' => 'x', 'subject' => 'Hack'])->assertSessionHasErrors('subject');
        $this->assertSame(0, ContactRequest::count());
        Mail::assertNothingSent();
    }

    public function test_honeypot_saves_nothing(): void
    {
        Mail::fake();
        $this->post('/contactformulier', ['name' => 'Bot', 'email' => 'bot@spam.nl', 'message' => 'spam', 'website' => 'http://spam'])->assertSessionHas('contact_sent');
        $this->assertSame(0, ContactRequest::count());
        Mail::assertNothingSent();
    }

    public function test_sitemap_lists_indexable_pages_and_old_sitemaps_redirect(): void
    {
        $this->get('/sitemap.xml')->assertOk()
            ->assertSee('<loc>http://localhost/cablemanagement/</loc>', false)
            ->assertDontSee('verborgen');
        $this->get('/page-sitemap.xml')->assertRedirect('/sitemap.xml')->assertStatus(301);
        $this->get('/sitemap_index.xml')->assertStatus(301);
    }

    public function test_removed_tarieven_page_redirects_permanently(): void
    {
        $this->get('/tarieven/')->assertStatus(301)->assertHeader('Location', 'http://localhost/project-bespreken/');
        $this->get('/')->assertDontSee('/tarieven/');
        $this->get('/sitemap.xml')->assertDontSee('/tarieven/');
    }

    public function test_removed_pages_redirect_to_vacatures_or_are_gone(): void
    {
        foreach (['/werken-bij/', '/inschrijven/', '/solliciteren/'] as $url) {
            $this->get($url)->assertStatus(301)->assertHeader('Location', 'http://localhost/vacatures/');
        }
        $this->get('/recruitment-blogs/')->assertStatus(410)->assertSee('noindex', false);
        $this->get('/vacatures/')->assertOk()->assertSee('<h1 class="page-title">Vacatures</h1>', false)->assertSee('noindex', false);
        $this->get('/sitemap.xml')->assertDontSee('vacatures')->assertDontSee('werken-bij');
    }

    public function test_contact_page_shows_details_and_form_side_by_side(): void
    {
        Page::create(['wp_id' => 11, 'path' => 'contact', 'title' => 'Contact', 'content' => '<h2>Contact</h2><p>Bel ons</p>', 'has_form' => false]);

        $html = $this->get('/contact/')->assertOk()
            ->assertSeeInOrder(['class="container split"', '<h1>Contact</h1>', 'Bel ons', 'id="contactformulier"'], false)
            ->assertDontSee('<h2>Contact</h2>', false)
            ->getContent();

        $this->assertSame(1, substr_count($html, '<h1'));
        $this->assertSame(1, substr_count($html, 'id="contactformulier"'));
    }

    public function test_planning_displays_contact_details_next_to_one_form(): void
    {
        Page::query()->delete();
        $this->seed();
        config(['site.company.email' => 'planning@voorbeeld.nl']);

        $html = $this->get('/planning/')->assertOk()
            ->assertSeeInOrder([
                'class="container split"', '<h1>Planning</h1>', 'Heb je vragen over de planning?',
                'href="tel:+31852392040"', 'href="mailto:planning@voorbeeld.nl"',
                config('site.company.address'), config('site.company.hours'),
                'id="contactformulier"', 'name="source_url" value="http://localhost/planning/"',
            ], false)
            ->assertDontSee('<h2>Planning</h2>', false)
            ->getContent();

        $this->assertSame(1, substr_count($html, 'id="contactformulier"'));
    }

    public function test_noindex_from_seo_config_overrides_yoast(): void
    {
        Page::create(['wp_id' => 10, 'path' => 'contact', 'title' => 'Contact', 'content' => '<p>Bel ons</p>', 'noindex' => true]);
        $this->get('/contact/')->assertDontSee('name="robots"', false)->assertSee('<link rel="canonical" href="http://localhost/contact/">', false);
        $this->get('/sitemap.xml')->assertSee('<loc>http://localhost/contact/</loc>', false);
    }

    public function test_breadcrumbs_include_the_category(): void
    {
        Page::create(['wp_id' => 11, 'path' => 'diensten', 'title' => 'Diensten', 'content' => '<p>x</p>']);
        Page::create(['wp_id' => 12, 'path' => 'hardware-uitrol', 'title' => 'Hardware uitrol', 'content' => '<p>x</p>']);
        $this->get('/hardware-uitrol/')
            ->assertSee('<a href="http://localhost/diensten/">Diensten</a>', false)
            ->assertSee('"name":"Diensten","item":"http://localhost/diensten/"', false);
    }

    public function test_alt_text_from_seo_config_and_no_title_attribute(): void
    {
        Page::create(['wp_id' => 13, 'path' => 'logos', 'title' => 'Logos', 'content' => '<p>x</p><img src="/wp-content/uploads/2026/02/2Samen-logo-.png" alt="" title="2Samen">']);
        $this->get('/logos/')->assertSee('alt="Logo van Kinderopvang 2Samen"', false)->assertDontSee('title="2Samen"', false);
    }

    public function test_home_has_organization_schema(): void
    {
        $this->get('/')->assertSee('"@type":"Organization"', false)->assertSee('"postalCode":"2291 NS"', false);
        $this->get('/montage/')->assertDontSee('"@type":"Organization"', false);
    }

    public function test_canonical_domain_redirects_in_production_only(): void
    {
        $middleware = new CanonicalDomain;
        $next = fn () => response('ok');
        config(['app.url' => 'https://cablemanagement.nl']);

        $this->assertSame('ok', $middleware->handle(Request::create('http://www.cablemanagement.nl/contact/'), $next)->getContent());

        $this->app['env'] = 'production';
        $response = $middleware->handle(Request::create('http://www.cablemanagement.nl/contact?a=1'), $next);
        $this->assertSame(301, $response->getStatusCode());
        $this->assertSame('https://cablemanagement.nl/contact/?a=1', $response->headers->get('Location'));
        $this->assertSame('ok', $middleware->handle(Request::create('https://cablemanagement.nl/contact/'), $next)->getContent());
    }
}
