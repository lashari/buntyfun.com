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

    /** Quote author pages (by author_slug) with the least text of their own; listed on /quotes as before. */
    public const QUOTE_AUTHOR_SLUGS = ['euripides', 'publilius-syrus', 'peter-drucker'];
}
