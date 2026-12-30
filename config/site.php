<?php

/*
 * Public identity of the site, shown on About / Contact / Privacy / Terms.
 * Left empty on purpose: the owner fills these in .env — never invent them.
 */
return [
    'contact_email' => env('SITE_CONTACT_EMAIL'),
    'operator' => env('SITE_OPERATOR'),          // person or business that runs BuntyFun
    'country' => env('SITE_COUNTRY'),            // where the operator is based (governing law in Terms)
    // BuntyFun's own social accounts (checked live 6 Dec 2026). Used for the Organization
    // sameAs on the home page and the footer links. No other brand's accounts belong here.
    'social' => [
        'Facebook' => 'https://www.facebook.com/buntyfun',
        'Instagram' => 'https://www.instagram.com/buntyfun.official/',
        'Pinterest' => 'https://www.pinterest.com/buntyfun_com/',
        'LinkedIn' => 'https://www.linkedin.com/company/buntyfun/',
    ],
    'policies_updated' => '2026-11-20',          // bump when Privacy/Terms text changes

    // Single wish/Urdu/message pages are one short text each. They stay reachable and
    // shareable, but are noindex so search engines index the richer hub pages instead.
    'index_single_snippets' => (bool) env('SEO_INDEX_SINGLE_SNIPPETS', false),

    // Single name, dua, surah, naat, poem and wallpaper pages in the sitemap.
    // Off: the sitemap lists hubs, categories, quote authors, quizzes, games and tools only (pages stay indexable).
    'sitemap_leaf_pages' => (bool) env('SEO_SITEMAP_LEAF_PAGES', false),
];
