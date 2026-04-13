<?php

namespace App\Http\Controllers;

use App\Models\CmsPage;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function show(CmsPage $page): View
    {
        abort_if(
            $page->status !== 'published' ||
            ($page->published_at && $page->published_at->isFuture()),
            404
        );

        return view('pages.show', [
            'page' => $page,
        ]);
    }
}
