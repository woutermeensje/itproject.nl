<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Support\PageContent;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class SitemapController extends Controller
{
    public function xml(Request $request): Response
    {
        $entries = $this->pages()->map(fn (Page $page): array => [
            'url' => $page->url(),
            'modified' => $page->updated_at?->toAtomString(),
            'images' => array_keys((new PageContent($page))->images()),
        ]);

        return $this->document($request, view('sitemap', compact('entries'))->render(), 'application/xml');
    }

    public function llms(Request $request): Response
    {
        $groups = $this->pages()->groupBy(fn (Page $page): string => match ($page->parentPath() ?? $page->path) {
            'diensten' => 'Diensten',
            'projecten' => 'Projecten',
            'contact' => 'Contact en aanvragen',
            default => 'Overzicht',
        });

        $lines = ['# '.config('site.name'), '', '> '.config('site.slogan')];
        foreach ($groups as $label => $pages) {
            $lines[] = '';
            $lines[] = '## '.$label;
            $lines[] = '';
            foreach ($pages->sortBy(fn (Page $page): bool => $page->parentPath() !== null) as $page) {
                $title = addcslashes(Str::squish(strip_tags($page->title)), '\\[]');
                $description = Str::squish(strip_tags($page->metaDescription() ?? ''));
                $lines[] = "- [{$title}]({$page->url()})".($description !== '' ? ' — '.$description : '');
            }
        }

        $lines[] = '';
        $lines[] = '## Sitemap';
        $lines[] = '';
        $lines[] = '- [XML-sitemap met afbeeldingen]('.route('sitemap').')';

        return $this->document($request, implode("\n", $lines)."\n", 'text/plain');
    }

    /** @return Collection<int, Page> */
    private function pages(): Collection
    {
        $pages = Page::query()
            ->whereNotIn('path', [...array_keys(config('site.removed')), 'vacatures'])
            ->orderBy('path')
            ->get()
            ->reject->isNoindex();

        if (! config('seo.pages.vacatures.noindex', false)) {
            $pages->push(new Page(['path' => 'vacatures', 'title' => 'Vacatures']));
        }

        return $pages;
    }

    private function document(Request $request, string $body, string $type): Response
    {
        $response = response($body, 200, ['Content-Type' => $type.'; charset=UTF-8']);
        $response->setPublic()->setMaxAge(300)->setEtag(hash('sha256', $body));
        $response->isNotModified($request);

        return $response;
    }
}
