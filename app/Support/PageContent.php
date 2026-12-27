<?php

namespace App\Support;

use App\Models\Page;

/** De pagina en de sitemap gebruiken dezelfde selectie uit de oude WordPress-blokken. */
class PageContent
{
    public readonly string $html;

    public readonly array $sections;

    /** @var array{image: string, alt: string}|null */
    public readonly ?array $hero;

    public function __construct(private readonly Page $page)
    {
        $this->hero = $page->isHome()
            ? ['image' => config('seo.default_image'), 'alt' => config('seo.default_image_alt')]
            : (config('site.services')[$page->path] ?? null);

        $this->html = page_html($page->content, keepFirstH1: ! $page->isHome());
        $this->sections = match (true) {
            $page->isHome() => home_sections($this->html),
            $this->hero !== null => service_sections($this->html, $page->title),
            default => [],
        };
    }

    /** @return array<string, string> Lokaal afbeeldingspad met alt-tekst, één keer per pagina. */
    public function images(): array
    {
        $images = [];
        if ($this->hero) {
            $images[$this->hero['image']] = $this->hero['alt'];
        }

        $html = $this->html;
        if ($this->page->isHome()) {
            $html = '';
            foreach ($this->sections as $section) {
                $html .= match ($section['type']) {
                    'intro' => $section['logos'].$section['cards'],
                    'contact' => $section['image'],
                    default => '',
                };
                if ($section['type'] === 'text') {
                    $images[config('seo.home_feature_image')] = config('seo.image_alts')['ChatGPT-Image-Feb-5-2026-04_21_55-PM'];
                }
            }
        } elseif ($this->hero) {
            $html = $this->sections['body'].$this->sections['clients'];
        }

        preg_match_all('~<img [^>]+>~', $html, $tags);
        foreach ($tags[0] as $tag) {
            if (preg_match('~\ssrc="(/images/[a-zA-Z0-9._-]+\.(?:webp|avif|png|jpe?g|svg))"~', $tag, $src)
                && is_file(public_path($src[1]))) {
                preg_match('~\salt="([^"]*)"~', $tag, $alt);
                $images[$src[1]] = html_entity_decode($alt[1] ?? '', ENT_QUOTES | ENT_HTML5);
            }
        }

        return $images;
    }

    /** @return array{image: string, alt: string} */
    public function preview(): array
    {
        if ($this->hero) {
            return $this->hero;
        }

        // Behoud de gekozen deelafbeelding, ook als de foto niet in de lopende tekst staat.
        $featured = local_image($this->page->image);
        if ($featured && ! str_contains(reset($featured), 'logo')) {
            return [
                'image' => reset($featured),
                'alt' => config('seo.image_alts')[image_stem($this->page->image)] ?? '',
            ];
        }

        foreach ($this->images() as $image => $alt) {
            if (! str_contains($image, 'logo') && ! str_ends_with($image, '.svg') && $alt !== '') {
                return compact('image', 'alt');
            }
        }

        return ['image' => config('seo.default_image'), 'alt' => config('seo.default_image_alt')];
    }
}
