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

    public function url(): string
    {
        return site_url($this->path);
    }
}
