<?php

namespace App\Content;

/**
 * Pages kept on the site for visitors but marked noindex and left out of the sitemap (12-10-2026 audit:
 * a four-line text with no commentary, about 25-40 words unique to the page). Hubs and poet pages are unaffected.
 */
class ThinPages
{
    public const POEM_SLUGS = [
        'anees-rubai-1', 'anees-rubai-2', 'anees-rubai-3', 'anees-rubai-4', 'anees-rubai-5', 'anees-rubai-6',
        'anees-rubai-7', 'anees-rubai-8', 'anees-rubai-9', 'anees-rubai-10', 'anees-rubai-11', 'anees-rubai-12',
        'anees-rubai-13', 'anees-rubai-14', 'anees-rubai-15', 'anees-rubai-16', 'anees-rubai-17', 'anees-rubai-18',
        'dard-qita-1', 'dard-qita-2',
    ];

    /** Quote author pages (by author_slug) to keep out of Google; listed on /quotes as before. */
    public const QUOTE_AUTHOR_SLUGS = []; // 12-23-2026: the three listed here got an introduction, sources and author links

    /**
     * Single wallpaper pages kept for visitors (and in their category) but noindex + out of the sitemap
     * (12-10-2026 wallpaper audit, approved): longest side under 1920 px, or the 3rd+ photo of the same subject.
     */
    public const WALLPAPER_SLUGS = [
        'trifid-nebula-ihvfz6', 'galaxy-centaurus-a-g0qegk', 'galaxy-ngc-55-bv2af8', 'galaxy-ngc-247-zlnglh',
        'utah-lake-the-west-mountains-and-wasatch-front-utah-7326-kofhak', 'looking-down-on-utah-lake-jun-04-cbkkut',
        'n44c-nebula-yakeuy', 'the-twin-jet-nebula-ruhtpq', 'the-tarantula-nebula-mzyitu',
        'kursunlu-selalesi-tabiat-parki-uoux1v', 'kursunlu-selalesi-selalesi-bolgesi-manzara-fotografi-2-ifxcz8',
        'kursunlu-selalesi-selalesi-bolgesi-manzara-fotografi-ltqhsr', 'kursunlu-selalesi-selalesi-bolgesi-manzara-fotografi-b-gidfmf',
        'sand-dunes-in-the-desert-sahara-desert-dakhla-oasis-egypt-eyykcp', 'planetary-nebula-ngc-7293-also-known-as-the-helix-nebula-tb0t3a',
        'aurora-australis-sinuous-loop-rqscvc', 'earth-observation-4ojui4', 'earth-observation-wgy2ik',
        'sports-car-chevrolet-corvette-c5-rostov-on-don-russia-p1pjj6', 'observatories-combine-to-crack-open-the-crab-nebula-gjorvg',
    ];

    /** Exact duplicate wallpaper pages: 301 to the copy that stays. */
    public const WALLPAPER_REDIRECTS = [
        'hubble-captures-vivid-auroras-in-jupiters-atmosphere-xkstfv' => 'hubble-captures-vivid-auroras-in-jupiters-atmosphere-jw9gnb',
    ];
}
