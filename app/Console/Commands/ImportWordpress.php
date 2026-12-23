<?php

namespace App\Console\Commands;

use App\Models\Page;
use App\Support\HtmlCleaner;
use Illuminate\Console\Command;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;

/**
 * Haalt alle pagina's van de WordPress-site op via de (openbare) REST API,
 * inclusief Yoast-titels en -beschrijvingen.
 * Je kunt het commando zo vaak draaien als je wilt: bestaande pagina's worden bijgewerkt,
 * pagina's die in WordPress niet meer bestaan worden verwijderd.
 */
class ImportWordpress extends Command
{
    protected $signature = 'wp:import';

    protected $description = 'Importeer de pagina\'s van de WordPress-site';

    private string $base;

    private HtmlCleaner $cleaner;

    public function handle(): int
    {
        $this->base = rtrim(config('site.wordpress_url'), '/');
        $this->cleaner = new HtmlCleaner($this->base);

        $this->components->task("Pagina's importeren", fn () => $this->importPages());

        $this->newLine();
        $this->table(['Pad', 'Titel', 'Formulier', 'Tekens'], Page::orderBy('path')->get()->map(fn (Page $p) => [
            '/'.$p->path, $p->title, $p->has_form ? 'ja' : '', mb_strlen(strip_tags((string) $p->content)),
        ]));

        return self::SUCCESS;
    }

    private function http(): PendingRequest
    {
        return Http::baseUrl($this->base)
            ->withUserAgent('Site-import/1.0')
            ->timeout(120)
            ->retry(3, 2000)
            ->acceptJson();
    }

    /** Haalt alle pagina's van een lijst-endpoint op (100 per keer). */
    private function fetchAll(string $endpoint, array $query = []): array
    {
        $items = [];
        $page = 1;

        do {
            $response = $this->http()->get($endpoint, $query + ['per_page' => 100, 'page' => $page]);
            $response->throw();
            $items = array_merge($items, $response->json());
            $totalPages = (int) $response->header('X-WP-TotalPages') ?: 1;
            $page++;
        } while ($page <= $totalPages);

        return $items;
    }

    private function importPages(): void
    {
        $items = $this->fetchAll('/wp-json/wp/v2/pages', ['_fields' => 'id,date,link,title,content,excerpt,template,yoast_head_json']);

        $removed = array_keys(config('site.removed'));
        $items = array_values(array_filter($items, fn (array $item) => ! in_array(trim(urldecode(parse_url($item['link'], PHP_URL_PATH) ?? ''), '/'), $removed, true)));

        foreach ($items as $item) {
            $raw = $item['content']['rendered'] ?? '';
            $meta = $item['yoast_head_json'] ?? [];

            Page::updateOrCreate(['wp_id' => $item['id']], [
                'type' => 'page',
                'template' => preg_replace(['~\.php$~', '~^page-~', '~-template$~'], '', $item['template'] ?? '') ?: null,
                'path' => trim(urldecode(parse_url($item['link'], PHP_URL_PATH) ?? ''), '/'),
                'title' => $this->text($item['title']['rendered']),
                'content' => $this->cleaner->clean($raw),
                'excerpt' => $this->text(strip_tags($item['excerpt']['rendered'] ?? '')) ?: null,
                'image' => $this->path($meta['og_image'][0]['url'] ?? null),
                'has_form' => str_contains($raw, 'elementor-form'),
                'seo_title' => $this->text($meta['title'] ?? null),
                'seo_description' => $this->text($meta['description'] ?? null),
                'noindex' => ($meta['robots']['index'] ?? 'index') === 'noindex',
                'published_at' => Carbon::parse($item['date']),
            ]);
        }

        Page::whereNotIn('wp_id', Arr::pluck($items, 'id'))->delete();
    }

    private function path(?string $url): ?string
    {
        return $url ? $this->cleaner->relativeUrl($url) : null;
    }

    private function text(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        return trim(str_replace("\u{00a0}", ' ', html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    }
}
