<?php

namespace Tests\Feature;

use App\Content\DailyGames;
use App\Content\FunPages;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class FunPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_fun_page_renders_with_its_own_seo_and_is_in_the_sitemap(): void
    {
        $sitemap = $this->get('/sitemap.xml')->assertOk()->getContent();
        $this->assertStringContainsString('<loc>'.route('fun.index').'</loc>', $sitemap);
        $titles = [];
        foreach (FunPages::PAGES as $slug => $p) {
            $this->assertLessThanOrEqual(70, mb_strlen($p['title']), $slug);
            $this->assertLessThanOrEqual(160, mb_strlen($p['description']), $slug);
            $this->assertArrayHasKey($p['group'], FunPages::GROUPS, $slug);
            $titles[] = $p['title'];
            $html = $this->get(route('fun.show', $slug))->assertOk()->getContent();
            $this->assertStringContainsString('<h1 class="text-3xl font-bold">'.e($p['h1']).'</h1>', $html, $slug);
            $this->assertStringNotContainsString('noindex', $html, $slug);
            $this->assertStringContainsString('"@type":"FAQPage"', $html, $slug);
            $this->assertStringContainsString('<loc>'.route('fun.show', $slug).'</loc>', $sitemap, $slug);
        }
        $this->assertCount(count($titles), array_unique($titles));
    }

    public function test_hub_home_menu_and_search_link_the_pages(): void
    {
        $hub = $this->get(route('fun.index'))->assertOk()->getContent();
        foreach (array_keys(FunPages::PAGES) as $slug) {
            $this->assertStringContainsString('href="'.route('fun.show', $slug).'"', $hub, $slug);
        }
        $this->get(route('home'))->assertOk()->assertSee('Fun right now')->assertSee(route('fun.show', 'truth-or-dare'), false);
        $this->get(route('search', ['q' => 'riddle']))->assertOk()->assertSee(route('fun.show', 'riddles'), false);
        $this->get('/fun/not-a-page')->assertNotFound();
    }

    public function test_home_tiles_drop_new_year_after_the_season(): void
    {
        $this->assertArrayHasKey('new-year-card-maker', FunPages::home(Carbon::parse('2026-12-22')));
        $this->assertArrayNotHasKey('new-year-card-maker', FunPages::home(Carbon::parse('2027-02-10')));
        $this->assertCount(8, FunPages::home());
    }

    public function test_internal_links_on_fun_pages_use_known_paths(): void
    {
        foreach (FunPages::PAGES as $slug => $p) {
            foreach ($p['links'] as [, $path]) {
                if (str_starts_with($path, '/fun/')) {
                    $this->assertArrayHasKey(substr($path, 5), FunPages::PAGES, "$slug links $path");
                }
            }
        }
    }

    public function test_daily_games_data_is_playable(): void
    {
        $words = array_column(DailyGames::WORDS, 0);
        $this->assertCount(count($words), array_unique($words));
        foreach ($words as $w) {
            $this->assertMatchesRegularExpression('/^[ابپتٹثجچحخدڈذرڑزژسشصضطظعغفقکگلمنںوہھیےآ]{4}$/u', $w);
        }
        foreach (['VERSES', 'SENTENCES_EN', 'SENTENCES_UR', 'PROVERBS'] as $set) {
            $this->assertSame(0, count(constant(DailyGames::class.'::'.$set)) % 3, "$set needs three a day");
        }
        foreach (DailyGames::VERSES as [$path, $a, $b, $word, $wrong]) {
            $this->assertArrayHasKey(strtok($path, '/'), DailyGames::POETS);
            $this->assertSame(1, preg_match_all('/(?<=^|[\\s،؟!])'.preg_quote($word, '/').'(?=$|[\\s،؟!])/u', "$a\n$b"), $path);
            $this->assertCount(4, array_unique([$word, ...$wrong]), $path);
        }
        foreach (DailyGames::PROVERBS as [$text, $word, $wrong]) {
            $this->assertSame(1, substr_count($text, '___'), $text);
            $this->assertCount(4, array_unique([$word, ...$wrong]), $text);
        }
        foreach (DailyGames::GROUPS as $g) {
            $this->assertCount(4, $g);
            $this->assertCount(16, array_unique(array_merge(...array_column($g, 1))), $g[0][0]);
        }
    }
}
