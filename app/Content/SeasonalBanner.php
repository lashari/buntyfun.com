<?php

namespace App\Content;

use Carbon\CarbonInterface;

/**
 * The one seasonal strip under the home menu. Picks itself by date, so nobody has to swap it by hand.
 * Islamic dates move with the moon: the ranges below start a few weeks early (people search ahead)
 * and are updated once a year from the expected dates. Outside every range no strip is shown.
 */
class SeasonalBanner
{
    /** [from, to (inclusive), message page or /path, emoji, title, urdu, subtitle]; first match wins. */
    public const DATED = [
        // Quaid Day, 25 December 2026: 150 years.
        ['2026-12-23', '2026-12-25', '/pictures/quaid-e-azam-quotes', '🇵🇰', 'Quaid-e-Azam Quotes', 'یومِ قائد', 'His words with photo, speech and date, for 25 December →'],
        // Shab e Meraj: night of 5 January 2027 (Rajab 1448 began 11 December, announced by the Ruet-e-Hilal Committee).
        ['2027-01-02', '2027-01-06', '/fun/shab-e-meraj', '🌌', 'Shab e Meraj 2027', 'شبِ معراج مبارک', 'Date, countdown, messages and pictures →'],
        // Ramadan 1448 expected ~8 Feb 2027, Eid ul-Fitr ~9-10 Mar 2027, Eid ul-Adha ~16-17 May 2027.
        ['2027-01-07', '2027-03-07', '/ramadan-calendar', '🌙', 'Ramadan Calendar 2027', 'رمضان مبارک', 'Sehri and iftar times for 68 cities, with a live countdown →'],
        ['2027-03-08', '2027-03-16', 'eid-mubarak-messages', '🌙', 'Eid Mubarak Messages', 'عید مبارک', 'Eid ul-Fitr and Chand Raat wishes — copy or WhatsApp →'],
        ['2027-05-03', '2027-05-21', 'eid-mubarak-messages', '🐐', 'Eid ul-Adha Mubarak Messages', 'عید الاضحیٰ مبارک', 'Bakra Eid wishes for family, friends and work →'],
    ];

    /** @return array{url: string, emoji: string, title: string, urdu: string, subtitle: string}|null */
    public static function current(?CarbonInterface $now = null): ?array
    {
        $now ??= now();
        $day = $now->format('Y-m-d');
        foreach (self::DATED as [$from, $to, $page, $emoji, $title, $urdu, $sub]) {
            if ($day >= $from && $day <= $to) {
                return ['url' => $page[0] === '/' ? url($page) : route('messages.page', $page), 'emoji' => $emoji, 'title' => $title, 'urdu' => $urdu, 'subtitle' => $sub];
            }
        }
        // New Year: every year from 1 November to 15 January.
        if ($now->month >= 11 || ($now->month === 1 && $now->day <= 15)) {
            return ['url' => route('messages.new-year'), 'emoji' => '🎆', 'title' => 'New Year Wishes '.NewYearWishes::YEAR,
                'urdu' => 'نیا سال مبارک', 'subtitle' => 'For family, friends, love & work — copy or WhatsApp →'];
        }

        return null;
    }
}
