<?php

namespace App\Content;

use Illuminate\Support\Carbon;

/**
 * Tinka Nest kids stories (12-25-2026): one hub and one page per episode, in English and Urdu.
 * A story appears by itself once its YouTube video is public (start time, Pakistan time) and its video id is filled in.
 */
class KidsStories
{
    public const CHANNEL = ['en' => 'https://www.youtube.com/@TinkaNest', 'ur' => 'https://www.youtube.com/@TinkaNestUrdu'];

    public const TZ = 'Asia/Karachi';

    public static function start(string $slug, string $lang): Carbon
    {
        return Carbon::parse(KidsStoriesData::STORIES[$slug][$lang]['start'], self::TZ);
    }

    public static function isLive(string $slug, string $lang): bool
    {
        $s = KidsStoriesData::STORIES[$slug][$lang] ?? null;

        return $s && $s['youtube'] && now()->greaterThanOrEqualTo(self::start($slug, $lang));
    }

    /** Public stories in one language, first episode first. @return array<string, array> */
    public static function live(string $lang): array
    {
        return collect(KidsStoriesData::STORIES)->filter(fn ($s, $slug) => self::isLive($slug, $lang))
            ->map(fn ($s) => ['ep' => $s['ep'], 'playlist' => $s['playlist']] + $s[$lang])->all();
    }

    /** The story text: [start second, part name, [[who, line], ...]]. In its own file so other pages do not load it. */
    public static function parts(string $slug, string $lang): array
    {
        return require resource_path("kids-stories/$slug-$lang.php");
    }

    /** Up to 6 other public stories: same series first, then the newest. */
    public static function more(string $slug, string $lang): \Illuminate\Support\Collection
    {
        $series = KidsStoriesData::STORIES[$slug]['playlist'];

        return collect(self::live($lang))->except($slug)->sortBy(fn ($s) => [$s['playlist'] === $series ? 0 : 1, -$s['ep']])->take(6);
    }

    public static function hub(string $lang): string
    {
        return route($lang === 'ur' ? 'kids-stories.ur.index' : 'kids-stories.index');
    }

    public static function url(string $slug, string $lang): string
    {
        return route($lang === 'ur' ? 'kids-stories.ur.show' : 'kids-stories.show', $slug);
    }

    public static function image(string $slug, string $lang): string
    {
        return asset("images/kids-stories/$slug-$lang.jpg");
    }

    /** 125 -> 2:05 */
    public static function clock(int $seconds): string
    {
        return intdiv($seconds, 60).':'.str_pad((string) ($seconds % 60), 2, '0', STR_PAD_LEFT);
    }

    /** hreflang => url, only when both languages are public (hreflang must point both ways). */
    public static function alternates(?string $slug = null): array
    {
        if ($slug ? ! (self::isLive($slug, 'en') && self::isLive($slug, 'ur')) : ! (self::live('en') && self::live('ur'))) {
            return [];
        }
        $u = fn ($l) => $slug ? self::url($slug, $l) : self::hub($l);

        return ['en' => $u('en'), 'ur' => $u('ur'), 'x-default' => $u('en')];
    }

    /** schema.org VideoObject with the story chapters as Clips. */
    public static function videoSchema(string $slug, string $lang): array
    {
        $s = KidsStoriesData::STORIES[$slug][$lang];
        $watch = 'https://www.youtube.com/watch?v='.$s['youtube'];
        $clips = [];
        $parts = self::parts($slug, $lang);
        foreach ($parts as $i => [$at, $name]) {
            $clips[] = ['@type' => 'Clip', 'name' => $name, 'startOffset' => $at, 'endOffset' => $parts[$i + 1][0] ?? $s['seconds'],
                'url' => $watch.'&t='.$at.'s'];
        }

        return [
            '@context' => 'https://schema.org', '@type' => 'VideoObject', 'name' => $s['name'], 'description' => $s['sum'],
            'thumbnailUrl' => [self::image($slug, $lang)], 'uploadDate' => self::start($slug, $lang)->toIso8601String(),
            'duration' => 'PT'.intdiv($s['seconds'], 60).'M'.($s['seconds'] % 60).'S',
            'embedUrl' => 'https://www.youtube.com/embed/'.$s['youtube'], 'url' => self::url($slug, $lang), 'sameAs' => $watch,
            'inLanguage' => $lang, 'isFamilyFriendly' => true, 'hasPart' => $clips,
            'publisher' => ['@type' => 'Organization', 'name' => $lang === 'ur' ? 'Tinka Nest Urdu' : 'Tinka Nest', 'url' => self::CHANNEL[$lang]],
        ];
    }

    /** Rows for the sitemap, with <video:video> data on story pages. */
    public static function sitemap(): array
    {
        $rows = [];
        foreach (['en', 'ur'] as $lang) {
            $live = self::live($lang);
            if (! $live) {
                continue;
            }
            $newest = collect($live)->keys()->map(fn ($slug) => self::start($slug, $lang))->sortBy->getTimestamp()->last();
            $rows[] = ['loc' => self::hub($lang), 'changefreq' => 'weekly', 'lastmod' => $newest];
            foreach ($live as $slug => $s) {
                $rows[] = ['loc' => self::url($slug, $lang), 'changefreq' => 'monthly', 'lastmod' => self::start($slug, $lang), 'video' => [
                    'thumbnail' => self::image($slug, $lang), 'title' => $s['name'], 'description' => $s['desc'],
                    'player' => 'https://www.youtube.com/embed/'.$s['youtube'], 'duration' => $s['seconds'],
                    'date' => self::start($slug, $lang)->toIso8601String(),
                ]];
            }
        }

        return $rows;
    }

    /** [url, name, search words] for the site search. */
    public static function searchPages(): array
    {
        $out = [];
        foreach (['en' => 'Kids Stories', 'ur' => 'بچوں کی کہانیاں'] as $lang => $label) {
            if ($live = self::live($lang)) {
                $out[] = [self::hub($lang), $label, 'kids stories bedtime story kahani cartoon video tinka nest'];
                foreach ($live as $slug => $s) {
                    $out[] = [self::url($slug, $lang), $s['name'], $s['title'].' '.$s['desc'].' kahani story'];
                }
            }
        }

        return $out;
    }
}
