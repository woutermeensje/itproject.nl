<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        return response()
            ->view('sitemap', [
                'pages' => Page::orderBy('path')->get(['path', 'noindex', 'updated_at'])->reject->isNoindex(),
            ])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
