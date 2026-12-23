<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('page', ['page' => Page::where('path', '')->firstOrFail()]);
    }

    public function show(string $path): View
    {
        return view('page', ['page' => Page::where('path', trim($path, '/'))->firstOrFail()]);
    }
}
