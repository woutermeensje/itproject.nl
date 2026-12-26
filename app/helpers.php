<?php

use App\Models\Page;

if (! function_exists('site_url')) {
    /** URL in WordPress-stijl, mét slash aan het eind: /contact/ (zoals de oude site, zodat Google geen verschil ziet). */
    function site_url(string $path = '/'): string
    {
        $path = trim($path, '/');

        return $path === '' ? url('/').'/' : url('/').'/'.$path.'/';
    }
}

if (! function_exists('media')) {
    /** Afbeelding uit /wp-content/uploads, eventueel van een ander domein (MEDIA_URL). */
    function media(?string $path): ?string
    {
        if (! $path || str_starts_with($path, 'http')) {
            return $path;
        }

        return config('site.media_url').$path;
    }
}

if (! function_exists('media_html')) {
    /** Zet MEDIA_URL voor de afbeeldingen in opgeslagen HTML. */
    function media_html(?string $html): string
    {
        $base = config('site.media_url');

        return $base ? str_replace('src="/wp-content/', 'src="'.$base.'/wp-content/', (string) $html) : (string) $html;
    }
}

if (! function_exists('with_contact_email')) {
    /** Vervangt oude @cablemanagement.nl-adressen in WordPress-teksten door CONTACT_EMAIL, zodat dit ook na een nieuwe import klopt. */
    function with_contact_email(?string $text): ?string
    {
        return $text === null ? null : preg_replace_callback('~[a-z0-9._%+-]+@cablemanagement\.nl\b~i', fn () => config('site.company.email'), $text);
    }
}

if (! function_exists('image_stem')) {
    /** Oude WordPress-bestandsnaam zonder formaat (-1024x683, -scaled) en extensie: de sleutel in config/seo.php. */
    function image_stem(string $url): string
    {
        $name = str_replace("\u{00AD}", '', pathinfo(rawurldecode(parse_url($url, PHP_URL_PATH) ?? ''), PATHINFO_FILENAME));

        return preg_replace('~-(\d+x\d+|scaled)$~', '', $name);
    }
}

if (! function_exists('local_image')) {
    /**
     * Lokale WebP-versies van een oude WordPress-afbeelding (zie `php artisan images:webp`).
     * Geeft [breedte => '/images/naam-breedte.webp'] van groot naar klein, of [] als er (nog) geen zijn.
     */
    function local_image(?string $url): array
    {
        static $cache = [];
        $slug = $url ? (config('seo.images')[image_stem($url)] ?? null) : null;
        if (! $slug) {
            return [];
        }

        if (! isset($cache[$slug])) {
            $files = [];
            foreach (glob(public_path("images/{$slug}-*.webp")) ?: [] as $file) {
                if (preg_match('~-(\d+)\.webp$~', $file, $m)) {
                    $files[(int) $m[1]] = '/images/'.basename($file);
                }
            }
            krsort($files);
            $cache[$slug] = $files;
        }

        return $cache[$slug];
    }
}

if (! function_exists('seo_img')) {
    /**
     * Afbeelding uit WordPress klaarzetten volgens SEO.md:
     * - lokale WebP met srcset als die er is (anders blijft de oude URL staan);
     * - alt-tekst uit config/seo.php ('image_alts'), op basis van de bestandsnaam;
     * - geen title-attribuut;
     * - decoding="async" (loading="lazy" staat er al in).
     */
    function seo_img(string $img): string
    {
        if (preg_match('~src="([^"]+)"~', $img, $src)) {
            // De oude site is offline: een WordPress-afbeelding zonder lokale versie (en zonder MEDIA_URL) laten we weg.
            if (str_starts_with($src[1], '/wp-content/') && ! local_image($src[1])) {
                return '';
            }

            $name = image_stem($src[1]);
            $alt = config('seo.image_alts')[$name] ?? null;

            if ($alt !== null) {
                $img = preg_replace('~\salt="[^"]*"~', '', $img);
                $img = str_replace('<img ', '<img alt="'.e($alt).'" ', $img);
            }

            if ($local = local_image($src[1])) {
                [$w, $h] = getimagesize(public_path(reset($local)));
                $img = preg_replace('~\s(src|srcset|sizes|width|height)="[^"]*"~', '', $img);
                $attrs = 'src="'.e(reset($local)).'" width="'.$w.'" height="'.$h.'"';
                if (count($local) > 1) {
                    $attrs .= ' srcset="'.e(collect($local)->map(fn ($file, $width) => $file.' '.$width.'w')->implode(', ')).'"'
                        .' sizes="(max-width: 860px) 100vw, 820px"';
                }
                $img = str_replace('<img ', '<img '.$attrs.' ', $img);
            }
        }

        $img = preg_replace('~\stitle="[^"]*"~', '', $img);

        return str_contains($img, 'decoding=') ? $img : str_replace('<img ', '<img decoding="async" ', $img);
    }
}

if (! function_exists('page_breadcrumbs')) {
    /**
     * Kruimelpad volgens de piramide uit SEO.md: Home › Categorie › Pagina.
     * De categorie komt uit het hoofdmenu (submenu-items) of uit 'parents' in config/seo.php.
     */
    function page_breadcrumbs(Page $page): array
    {
        $parent = config('seo.parents')[$page->path] ?? null;

        if ($parent === null) {
            foreach (config('site.menu') as $item) {
                if (in_array('/'.$page->path.'/', array_column($item['children'] ?? [], 'url'), true)) {
                    $parent = trim($item['url'], '/');
                    break;
                }
            }
        }

        $crumbs = [];
        if ($parent !== null && $parent !== $page->path && ($parentPage = Page::where('path', $parent)->first(['path', 'title']))) {
            $crumbs[] = ['label' => $parentPage->title, 'url' => $parentPage->url()];
        }
        $crumbs[] = ['label' => $page->title, 'url' => $page->url()];

        return $crumbs;
    }
}

if (! function_exists('page_html')) {
    /**
     * Maakt opgeslagen WordPress-HTML klaar voor de pagina:
     * - afbeeldingen via MEDIA_URL;
     * - oude e-mailadressen worden CONTACT_EMAIL;
     * - maximaal één <h1>: de eerste blijft (of geen, als de pagina zelf al een h1 heeft), de rest wordt <h2>;
     * - afbeelding + kop, meerdere keren achter elkaar, wordt een raster met kaartjes;
     * - twee of meer afbeeldingen direct na elkaar (zoals de logo's van opdrachtgevers) komen in een rij.
     */
    function page_html(?string $html, bool $keepFirstH1 = true): string
    {
        $html = with_contact_email(media_html($html));

        $seen = ! $keepFirstH1;
        $html = preg_replace_callback('~<h1>(.*?)</h1>~s', function ($m) use (&$seen) {
            if ($seen) {
                return '<h2>'.$m[1].'</h2>';
            }
            $seen = true;

            return $m[0];
        }, $html);

        $html = preg_replace_callback('~<img [^>]+>~', fn ($m) => seo_img($m[0]), $html);

        // Afbeelding met een kop eronder, meerdere keren achter elkaar (diensten, projecten, merken): kaartjes in een raster.
        // Een kaartje linkt naar de pagina waar het over gaat (config/seo.php, 'card_links').
        $html = preg_replace_callback('~(?:<img [^>]+>\s*<h([23])>(?:(?!</?h[1-6]|<p|<img|<ul|<ol|<div|<a class="btn).)*</h\1>\s*){2,}~s', function ($m) {
            $cards = preg_replace_callback('~(<img [^>]+>)\s*<h([23])>((?:(?!</?h[1-6]|<p|<img|<ul|<ol|<div|<a class="btn).)*)</h\2>~s', function ($c) {
                $url = config('seo.card_links')[mb_strtolower(trim(html_entity_decode(strip_tags($c[3]))))] ?? null;
                $title = $url && ! str_contains($c[3], '<a ') ? '<a href="'.e($url).'">'.$c[3].'</a>' : $c[3];

                // Een kaartje is ± een derde van de breedte (op mobiel de helft).
                $image = str_replace('sizes="(max-width: 860px) 100vw, 820px"', 'sizes="(max-width: 640px) 50vw, 380px"', $c[1]);

                return '<div class="card">'.$image.'<h3>'.$title.'</h3></div>';
            }, trim($m[0]));

            return '<div class="cards">'.$cards.'</div>';
        }, $html);

        return preg_replace_callback('~(?:<img [^>]+>\s*){2,}~', fn ($m) => '<div class="img-row">'.trim($m[0]).'</div>', $html);
    }
}

if (! function_exists('content_blocks')) {
    /**
     * Zet losse WordPress-content in witte blokken (.blok), één blok per sectie (een <h2> met alles eronder).
     * - Een <h1> helemaal bovenaan blijft erboven staan, als paginatitel.
     * - Een kop die met € begint (een prijs) start geen nieuw blok.
     * - Kaartjes (.cards) hebben al een eigen rand en komen tussen de blokken in te staan, niet erin.
     * - Een stuk zonder tekst of afbeelding krijgt geen (leeg) blok.
     */
    function content_blocks(string $html): string
    {
        $out = '';
        if (preg_match('~^\s*<h1>.*?</h1>~s', $html, $m)) {
            $out = $m[0];
            $html = substr($html, strlen($m[0]));
        }

        $cards = '~(<div class="cards">(?:\s*<div class="card">.*?</div>)*\s*</div>)~s';

        // Een kop met een prijs (<h2>€45,00</h2>) hoort bij het blok erboven.
        foreach (preg_split('~(?=<h2(?:\s[^>]*)?>(?!\s*(?:€|&euro;)))~u', $html) as $section) {
            foreach (preg_split($cards, $section, -1, PREG_SPLIT_DELIM_CAPTURE) as $part) {
                if (str_starts_with($part, '<div class="cards">')) {
                    $out .= $part;
                } elseif (trim(strip_tags($part, '<img><iframe><table>')) !== '') {
                    $out .= '<section class="blok content-blok">'.trim($part).'</section>';
                }
            }
        }

        return $out;
    }
}

if (! function_exists('home_sections')) {
    /**
     * Verdeelt de tekst van de homepage in secties (een <h2> met alles eronder), zodat elke sectie een eigen opmaak krijgt.
     * De teksten blijven uit de database komen; alleen de volgorde binnen een sectie en de vormgeving liggen vast in de view.
     *
     * @return array<int, array{type: string, title: string, body: string, logos: string, cards: string, image: string, button: string, more: string}>
     */
    function home_sections(string $html): array
    {
        $sections = [];

        foreach (preg_split('~(?=<h2(?:\s[^>]*)?>)~', $html, -1, PREG_SPLIT_NO_EMPTY) as $part) {
            $section = ['type' => 'text', 'title' => '', 'body' => '', 'logos' => '', 'cards' => '', 'image' => '', 'button' => '', 'more' => ''];

            $take = function (string $pattern) use (&$part): string {
                if (! preg_match($pattern, $part, $match)) {
                    return '';
                }
                $part = str_replace($match[0], '', $part);

                return $match[1] ?? $match[0];
            };

            $section['title'] = $take('~^\s*<h2[^>]*>(.*?)</h2>~s');
            $section['cards'] = $take('~<div class="cards">(?:\s*<div class="card">.*?</div>)*\s*</div>~s');
            $section['logos'] = $take('~<div class="img-row">.*?</div>~s');

            // Knop met eventueel een los woord erachter (in WordPress was dat een tweede knop).
            if (preg_match('~^(.*?)(<a [^>]*class="btn[^>]*>.*?</a>)(.*)$~s', $part, $match)) {
                [, $part, $section['button'], $after] = $match;
                $section['more'] = trim(strip_tags($after));
            }

            $section['image'] = $take('~<img [^>]+>~');
            $section['body'] = trim(preg_replace(['~<img [^>]+>~', '~<a [^>]*>\s*</a>~'], '', $part));

            if ($section['body'] !== '' && ! str_contains($section['body'], '<')) {
                $section['body'] = '<p>'.$section['body'].'</p>';
            }

            $section['type'] = match (true) {
                $section['logos'] !== '' || $section['cards'] !== '' => 'intro',
                $section['button'] !== '' => 'cta',
                mb_strtolower(trim(strip_tags($section['title']))) === 'contact' => 'contact',
                default => 'text',
            };

            if ($section['title'].$section['body'].$section['logos'].$section['cards'].$section['image'] !== '') {
                $sections[] = $section;
            }
        }

        return $sections;
    }
}

if (! function_exists('service_sections')) {
    /**
     * Verdeelt de tekst van een dienstpagina over de landingspagina-opmaak:
     * - intro: de eerste alinea, voor in het introblok (de <h1> en de knop erbij staan daar ook al);
     * - clients: kop en logo's van opdrachtgevers;
     * - body: de rest. Een eerste kop die gelijk is aan de paginatitel vervalt, want die staat al in het introblok.
     *
     * De vaste blokken Contact, Planning, Tarieven en Ons team onderaan de oude pagina's tonen we niet: de zijbalk vervangt ze.
     *
     * @return array{intro: string, clients: string, body: string}
     */
    function service_sections(string $html, string $title): array
    {
        $plain = fn (string $text): string => trim(html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5));
        $sections = ['intro' => '', 'clients' => '', 'body' => ''];

        foreach (preg_split('~(?=<h2(?:\s[^>]*)?>)~', $html) as $index => $part) {
            $heading = preg_match('~^<h2[^>]*>(.*?)</h2>~s', $part, $match) ? $plain($match[1]) : '';

            if ($index === 0) {
                $part = preg_replace(['~<h1[^>]*>.*?</h1>~s', '~<a [^>]*class="btn[^>]*>.*?</a>~s'], '', $part);
                if (preg_match('~^\s*<p>(.*?)</p>~s', $part, $match)) {
                    $sections['intro'] = $plain($match[1]);
                    $part = substr($part, strlen($match[0]));
                }
            } elseif (str_contains($part, 'class="img-row"')) {
                $sections['clients'] .= trim($part);

                continue;
            } elseif (in_array(mb_strtolower($heading), ['contact', 'planning', 'tarieven', 'ons team'], true)) {
                continue;
            } elseif ($sections['body'] === '' && mb_strtolower($heading) === mb_strtolower($title)) {
                $part = substr($part, strlen($match[0]));
            }

            $sections['body'] .= trim($part);
        }

        return $sections;
    }
}
