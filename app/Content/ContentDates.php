<?php

namespace App\Content;

use Carbon\Carbon;

/**
 * Sitemap <lastmod> for text that lives in code, not in a table. Dates are the day the visible text really changed
 * (from git). Change a date only together with the text: Google ignores lastmod on sites where it is not true.
 * First match wins. Pages with no entry and no table date get no lastmod.
 */
class ContentDates
{
    public const PATHS = [
        '' => '2026-12-23',
        'ai-fun/joke-generator' => '2026-12-23',
        'ai-fun/birthday-message-generator' => '2026-12-23',
        'ai-fun/pickup-line-generator' => '2026-12-23',
        'ai-fun/greeting-generator' => '2026-12-23',
        'ai-fun/*' => '2026-12-10',
        'ai-fun' => '2026-11-25',
        'games' => '2026-12-23',
        'games/*' => '2026-12-23',
        'quotes' => '2026-12-23',
        'quotes/*' => '2026-12-23',
        'fun' => '2026-12-22',
        'fun/*' => '2026-12-22',
        'pictures' => '2026-12-22',
        'pictures/quaid-e-azam-quotes' => '2026-12-23',
        'pictures/*' => '2026-12-22',
        'ramadan-calendar' => '2026-12-23',
        'ramadan-calendar/*' => '2026-12-25',
        'sehri-iftar-dua' => '2026-12-22',
        'zakat-calculator' => '2026-12-22',
        'wallpapers' => '2026-11-25',
        'wallpapers/*' => '2026-12-10',
        'islamic-names' => '2026-11-25',
        'islamic-names/boys' => '2026-11-25',
        'islamic-names/girls' => '2026-11-25',
        'islamic-names/quranic' => '2026-11-25',
        'islamic-names/prophets' => '2026-11-25',
        'islamic-names/sahaba' => '2026-11-25',
        'islamic-names/*' => '2026-12-10',
        'quran' => '2026-11-25',
        'quran/*' => '2026-11-25',
        'naats' => '2026-11-25',
        'naats/c/*' => '2026-11-25',
        'duas' => '2026-11-25',
        'duas/c/*' => '2026-11-25',
        '99-names-of-allah' => '2026-11-25',
        'islamic-calendar' => '2026-11-25',
        'listen' => '2026-11-29',
        'birthday-wishes' => '2026-12-22',
        'birthday-wishes/for/*' => '2026-11-24',
        'birthday-wishes/urdu' => '2026-11-24',
        'new-year-wishes' => '2026-11-23',
        '*-messages' => '2026-12-10',
        'messages' => '2026-11-25',
        '*-wishes' => '2026-12-10',
        'motivational-quotes' => '2026-12-10',
        'urdu-*' => '2026-11-24',
        'ur/entertainment' => '2026-11-25',
        'quizzes' => '2026-11-26',
        'quizzes/topic/*' => '2026-11-25',
        'about' => '2026-11-20',
        'contact' => '2026-11-20',
        'privacy-policy' => '2026-11-20',
        'terms' => '2026-11-20',
        'editorial-policy' => '2026-11-20',
    ];

    public static function for(string $url): ?Carbon
    {
        $path = trim((string) parse_url($url, PHP_URL_PATH), '/');
        if ($path === 'daily') {
            return today();
        }
        foreach (self::PATHS as $pattern => $date) {
            if ($pattern === $path || ($pattern !== '' && fnmatch($pattern, $path))) {
                return Carbon::parse($date);
            }
        }

        return null;
    }

    /** The later of the row's own date and the date its page text changed. */
    public static function latest(string $url, ?\DateTimeInterface $row = null): ?Carbon
    {
        return collect([self::for($url), $row ? Carbon::instance($row) : null])->filter()->sortBy->getTimestamp()->last();
    }
}
