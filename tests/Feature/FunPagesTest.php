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
        $this->assertCount(8, FunPages::home(Carbon::parse('2027-02-10')));
        $this->assertArrayHasKey('shab-e-meraj', FunPages::home(Carbon::parse('2027-01-06')));
        $this->assertArrayNotHasKey('shab-e-meraj', FunPages::home(Carbon::parse('2027-01-07')));
    }

    public function test_paheliyan_have_answers_and_whatsapp_sends_only_the_question(): void
    {
        $all = array_merge(...array_values(array_column(\App\Content\FunLists::PAHELIYAN, 2)));
        $this->assertCount(count($all), array_unique(array_column($all, 0)));
        foreach ($all as [$q, $a]) {
            $this->assertNotSame('', trim($a), $q);
        }
        [$q, $a] = $all[0];
        $html = $this->get('/fun/urdu-paheliyan')->assertOk()->assertSee($a)->getContent();
        $this->assertStringContainsString('https://wa.me/?text='.rawurlencode($q.' 🤔 '), $html);
        $this->assertStringNotContainsString(rawurlencode($q."\n".$a), $html);
    }

    public function test_shab_e_meraj_page_shows_the_announced_date_and_its_pictures(): void
    {
        $this->get('/fun/shab-e-meraj')->assertOk()->assertSee('Tuesday 5 January 2027')->assertSee('merajCount', false)
            ->assertSee(route('pictures.show', 'shab-e-meraj-images'), false)->assertSee('images/og/shab-e-meraj.jpg', false);
        $this->get('/fun/name-dp-maker')->assertOk()->assertSee('nameDp()', false);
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

    public function test_rare_answer_game_shows_only_finished_games(): void
    {
        $sets = json_decode(file_get_contents(public_path('js/games/rare-answers.json')), true)['sets'];
        $line = fn (int $i) => 'Rarest: '.end($sets[$i]['a'])[0];
        Carbon::setTestNow('2026-12-26 23:00:00');
        $this->get('/fun/rare-answer-game')->assertOk()->assertSee('How the points work')->assertDontSee('Answers from game no.');
        Carbon::setTestNow('2026-12-28 00:30:00');
        $this->get('/fun/rare-answer-game')->assertOk()->assertSee('Answers from game no. 2')->assertSee($line(5))->assertSee($sets[9]['q']);
        Carbon::setTestNow('2028-01-01 12:00:00');
        $this->get('/fun/rare-answer-game')->assertOk()->assertSee('Answers from game no.');
        Carbon::setTestNow();
    }

    public function test_tier_list_maker(): void
    {
        foreach (\App\Content\TierLists::forPage() as $slug => $l) {
            $names = array_column($l['i'], 0);
            $this->assertSame($names, array_unique($names), "$slug has a repeated item");
            $slug === 'blank' ? $this->assertSame([], $l['i']) : $this->assertGreaterThan(12, count($names), $slug);
        }
        $this->get('/fun/tier-list-maker')->assertOk()->assertSee('tierList(', false)->assertSee('Pakistani dramas');
    }

    public function test_coloring_pages(): void
    {
        $all = \App\Content\ColoringPages::for(['ramadan', 'pakistan', 'fun', 'patterns', 'letters']);
        $files = array_map(fn ($f) => basename($f, '.svg'), glob(public_path('images/coloring/*.svg')));
        $this->assertEqualsCanonicalizing($files, collect($all)->flatMap(fn ($s) => array_keys($s[1]))->all());
        $this->get('/fun/coloring-pages')->assertOk()->assertSee('coloring(', false)->assertSee('images/coloring/truck-art.svg', false);
        $this->get('/fun/ramadan-coloring-pages')->assertOk()->assertSee('images/coloring/lantern.svg', false);
        $this->get('/fun/urdu-alphabet-coloring')->assertOk()->assertSee('images/coloring/urdu-letter-38.svg', false)->assertSee('تتلی');
    }

    public function test_eid_card_maker(): void
    {
        $this->get('/fun/eid-card-maker')->assertOk()->assertSee('eidCard(', false)->assertSee('عید مبارک');
        $this->get('/pictures/eid-mubarak-images')->assertOk()->assertSee('/fun/eid-card-maker', false);
    }

    public function test_ramadan_bingo_and_planner(): void
    {
        foreach (\App\Content\RamadanDeeds::SETS as $k => [, $deeds]) {
            $this->assertGreaterThanOrEqual(30, count($deeds), $k);
            $this->assertCount(count($deeds), array_unique($deeds), $k);
            foreach ($deeds as $d) {
                $this->assertLessThan(40, strlen($d), $d);
            }
        }
        $this->get('/fun/ramadan-bingo')->assertOk()->assertSee('Read one page of Quran');
        $this->get('/fun/ramadan-planner')->assertOk()->assertSee('Karachi')->assertSee('printMonth()', false);
        $this->get('/ramadan-calendar')->assertOk()->assertSee(route('fun.show', 'ramadan-planner'), false);
        // The planner reads 30 days from either start date.
        foreach (\App\Content\Ramadan::provinces() as $cities) {
            foreach ($cities as $c) {
                $this->assertGreaterThanOrEqual(31, count(explode(' ', $c['times'])), $c['name']);
            }
        }
        $this->assertContains(\App\Content\Ramadan::START, ['2027-02-08', '2027-02-09'], 'the planner offers these two dates');
    }
}
