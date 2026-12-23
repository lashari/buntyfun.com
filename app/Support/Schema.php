<?php

namespace App\Support;

/**
 * Small JSON-LD builders shared by views (11-25-2026, SEO 10/10 pass).
 * Only facts we hold go in: no ratings, reviews or invented fields.
 */
class Schema
{
    /**
     * ItemList for a hub/list page. $items = iterable of [url, name].
     * Empty list -> [] so the layout prints nothing.
     */
    public static function itemList(string $name, iterable $items, int $startAt = 1): array
    {
        $list = [];
        $pos = $startAt;
        foreach ($items as [$url, $label]) {
            $list[] = ['@type' => 'ListItem', 'position' => $pos++, 'url' => $url, 'name' => $label];
        }

        return $list ? [[
            '@context' => 'https://schema.org', '@type' => 'ItemList', 'name' => $name,
            'numberOfItems' => count($list), 'itemListElement' => $list,
        ]] : [];
    }

    /** One browser game. No ratings or play counts: we do not hold real ones. */
    public static function game(\App\Models\Game $game): array
    {
        $g = \App\Content\GameGuides::for($game->slug) ?? [];
        $thumb = \App\Content\OssGames::thumb($game->slug);

        return array_filter([
            '@context' => 'https://schema.org', '@type' => ['VideoGame', 'WebApplication'],
            'name' => $game->title, 'url' => route('games.show', $game), 'description' => $g['summary'] ?? null,
            'image' => $thumb ? url($thumb) : null, 'genre' => $g['genre'] ?? null,
            'applicationCategory' => 'GameApplication', 'operatingSystem' => 'Any', 'gamePlatform' => 'Web browser',
            'isAccessibleForFree' => true, 'inLanguage' => 'en',
            'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'],
            'publisher' => ['@id' => 'https://buntyfun.com/#organization'],
        ]);
    }
}
