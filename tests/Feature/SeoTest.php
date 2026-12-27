<?php

namespace Tests\Feature;

use App\Http\Middleware\AddTrailingSlash;
use App\Models\Page;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->withoutMiddleware(AddTrailingSlash::class);
    }

    public function test_search_and_ai_crawlers_get_the_same_public_urls_without_session_cookies(): void
    {
        $this->seed();
        foreach (['tarieven', 'recruitment-blogs', 'vacatures', 'intern'] as $i => $path) {
            Page::create(['wp_id' => 90000 + $i, 'path' => $path, 'title' => 'Niet publiceren', 'noindex' => $path === 'intern']);
        }

        $sitemap = $this->get('/sitemap.xml', ['User-Agent' => 'Googlebot'])->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertHeaderMissing('Set-Cookie');
        $xml = simplexml_load_string($sitemap->getContent());
        $this->assertSame('http://www.sitemaps.org/schemas/sitemap/0.9', $xml->getDocNamespaces()['']);
        $urls = [];
        foreach ($xml->url as $entry) {
            $urls[] = (string) $entry->loc;
        }

        $this->assertCount(24, array_unique($urls));
        foreach (['hardware-transport', 'pos-laten-vervangen', 'montage', 'producten', 'informatie-aanvragen', 'project-bespreken', 'contact'] as $path) {
            $this->assertContains("http://localhost/{$path}/", $urls);
        }
        foreach (['tarieven', 'recruitment-blogs', 'vacatures', 'intern'] as $path) {
            $this->assertNotContains("http://localhost/{$path}/", $urls);
        }

        foreach (['OAI-SearchBot', 'Claude-SearchBot'] as $bot) {
            $text = $this->get('/llms.txt', ['User-Agent' => $bot])->assertOk()
                ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
                ->assertHeaderMissing('Set-Cookie')
                ->assertSee('# ITproject.nl', false)
                ->assertSee('## Diensten', false)
                ->assertSee('http://localhost/sitemap.xml', false)
                ->assertDontSee('Niet publiceren')
                ->getContent();
            preg_match_all('~^- \[.+?\]\((https?://[^)]+/)\)~m', $text, $links);
            $this->assertEqualsCanonicalizing($urls, $links[1]);
        }
    }

    public function test_sitemap_tracks_visible_images_and_metadata_on_every_public_page(): void
    {
        $this->seed();
        $xml = simplexml_load_string($this->get('/sitemap.xml')->assertOk()->getContent());
        $titles = [];
        $descriptions = [];
        $links = [];

        foreach ($xml->url as $entry) {
            $url = (string) $entry->loc;
            $html = $this->get($url.'?utm_source=test')->assertOk()->getContent();
            $document = new DOMDocument;
            $document->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);
            $xpath = new DOMXPath($document);

            $this->assertSame('nl', $document->documentElement->getAttribute('lang'));
            $this->assertSame(1, $xpath->query('//h1')->length, $url);
            $this->assertSame($url, $xpath->evaluate('string(//link[@rel="canonical"]/@href)'));
            $this->assertSame($url, $xpath->evaluate('string(//meta[@property="og:url"]/@content)'));
            $this->assertSame(0, $xpath->query('//meta[@name="robots" and contains(@content, "noindex")]')->length, $url);
            $title = $xpath->evaluate('string(//title)');
            $this->assertStringEndsWith(' - ITproject.nl', $title);
            $this->assertNotContains($title, $titles);
            $titles[] = $title;
            $description = $xpath->evaluate('string(//meta[@name="description"]/@content)');
            if ($description === '') {
                $this->assertContains(parse_url($url, PHP_URL_PATH), [
                    '/hardware-transport/', '/informatie-aanvragen/', '/montage/', '/pos-laten-vervangen/', '/producten/',
                ]);
            } else {
                $this->assertNotContains($description, $descriptions);
                $this->assertGreaterThanOrEqual(120, mb_strlen($description), $url);
                $this->assertLessThanOrEqual(155, mb_strlen($description), $url);
                $descriptions[] = $description;
            }

            $preview = $xpath->evaluate('string(//meta[@property="og:image"]/@content)');
            $this->assertStringStartsWith('http://localhost/images/', $preview);
            $this->assertFileExists(public_path(parse_url($preview, PHP_URL_PATH)));
            $this->assertSame($preview, $xpath->evaluate('string(//meta[@name="twitter:image"]/@content)'));

            $visible = [];
            foreach ($xpath->query('//main//img') as $img) {
                $source = $img->getAttribute('src');
                $this->assertFileExists(public_path($source));
                $this->assertNotEmpty($img->getAttribute('alt'), $url);
                $this->assertFalse($img->hasAttribute('title'));
                if (! str_ends_with($source, '.svg')) {
                    [$width, $height] = getimagesize(public_path($source));
                    $this->assertSame($width, (int) $img->getAttribute('width'), $source);
                    $this->assertSame($height, (int) $img->getAttribute('height'), $source);
                }
                $visible[] = 'http://localhost'.$source;
            }

            $listed = [];
            foreach ($entry->children('http://www.google.com/schemas/sitemap-image/1.1')->image as $image) {
                $listed[] = (string) $image->loc;
            }
            $this->assertEqualsCanonicalizing(array_unique($visible), $listed, $url);

            foreach ($xpath->query('//a/@href') as $link) {
                $href = $link->value;
                if (str_starts_with($href, '/') || str_starts_with($href, 'http://localhost/')) {
                    $target = parse_url($href, PHP_URL_PATH);
                    if ($target !== parse_url($url, PHP_URL_PATH)) {
                        $links[] = $target;
                    }
                }
            }
        }

        $expected = Page::all()->map(fn (Page $page): string => parse_url($page->url(), PHP_URL_PATH));
        $this->assertEqualsCanonicalizing([...$expected, '/vacatures/'], array_values(array_unique($links)));
    }

    public function test_service_schema_and_social_previews_use_the_actual_hero(): void
    {
        $this->seed();
        $html = $this->get('/hardware-migratie/')->assertOk()
            ->assertSee('fetchpriority="high"', false)
            ->assertSee('bureaus-dubbele-monitoren-640.webp 640w', false)
            ->assertSee('property="og:image" content="http://localhost/images/bureaus-dubbele-monitoren-1024.webp"', false)
            ->assertSee('name="twitter:image:alt"', false)
            ->getContent();

        preg_match('~<script type="application/ld\+json">(.*?)</script>~s', $html, $match);
        $graph = collect(json_decode($match[1], true, flags: JSON_THROW_ON_ERROR)['@graph'])->keyBy('@type');
        $page = $graph['WebPage'];
        $this->assertSame('Service', $page['mainEntity']['@type']);
        $this->assertSame('http://localhost/#organization', $page['mainEntity']['provider']['@id']);
        $this->assertSame('http://localhost/images/bureaus-dubbele-monitoren-1024.webp', $page['primaryImageOfPage']['contentUrl']);
        $this->assertSame($graph['BreadcrumbList']['@id'], $page['breadcrumb']['@id']);
    }

    public function test_cache_validation_follows_changes_to_page_content(): void
    {
        $this->travelTo('2026-03-14 08:00:00');
        $page = Page::create(['wp_id' => 1, 'path' => 'test', 'title' => 'Test']);

        $response = $this->get('/sitemap.xml')->assertOk()->assertSee('<lastmod>2026-03-14T08:00:00+00:00</lastmod>', false);
        $headers = ['If-None-Match' => $response->headers->get('ETag')];
        $this->get('/sitemap.xml', $headers)->assertStatus(304);
        $this->travel(1)->day();
        $page->update(['content' => '<p>Bijgewerkt</p>']);
        $this->get('/sitemap.xml', $headers)->assertOk()->assertSee('<lastmod>2026-03-15T08:00:00+00:00</lastmod>', false);
    }

    public function test_switching_on_vacancies_includes_the_static_page_without_inventing_a_date(): void
    {
        config(['seo.pages.vacatures.noindex' => false]);

        $this->get('/sitemap.xml')->assertOk()->assertSee('<loc>http://localhost/vacatures/</loc>', false)->assertDontSee('lastmod');
        $this->get('/llms.txt')->assertOk()->assertSee('[Vacatures](http://localhost/vacatures/)', false);
    }
}
