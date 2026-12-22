<?php

namespace App\Http\Controllers;

use App\Content\FunPages;

class FunController extends Controller
{
    public function index()
    {
        return view('fun.index', ['groups' => FunPages::GROUPS, 'pages' => FunPages::PAGES]);
    }

    public function show(string $page)
    {
        $p = FunPages::PAGES[$page] ?? abort(404);
        // The layout prints FAQ text + FAQPage schema from a content_meta-like object.
        $meta = (object) ['seo_title' => null, 'seo_description' => null, 'og_image' => null, 'noindex' => false,
            'faq' => array_map(fn ($f) => ['q' => $f[0], 'a' => $f[1]], $p['faq'])];
        $related = collect(FunPages::PAGES)->except($page)->sortBy(fn ($x) => $x['group'] === $p['group'] ? 0 : 1)->take(8);

        return view('fun.show', ['slug' => $page, 'p' => $p, 'meta' => $meta, 'related' => $related]);
    }
}
