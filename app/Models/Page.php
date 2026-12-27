<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'has_form' => 'boolean',
            'noindex' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function isHome(): bool
    {
        return $this->path === '';
    }

    /** Niet indexeren? config/seo.php ('noindex') gaat voor op wat Yoast had. */
    public function isNoindex(): bool
    {
        return (bool) (config('seo.pages')[$this->path]['noindex'] ?? $this->noindex);
    }

    public function metaTitle(): string
    {
        return config('seo.pages')[$this->path]['title'] ?? $this->title.' - '.config('site.name');
    }

    public function metaDescription(): ?string
    {
        $seo = config('seo.pages')[$this->path] ?? null;

        return $seo === null ? with_contact_email($this->seo_description) : ($seo['description'] ?? null);
    }

    public function parentPath(): ?string
    {
        $parent = config('seo.parents')[$this->path] ?? null;

        if ($parent === null) {
            foreach (config('site.menu') as $item) {
                if (in_array('/'.$this->path.'/', array_column($item['children'] ?? [], 'url'), true)) {
                    $parent = trim($item['url'], '/');
                    break;
                }
            }
        }

        return $parent;
    }

    public function url(): string
    {
        return site_url($this->path);
    }
}
