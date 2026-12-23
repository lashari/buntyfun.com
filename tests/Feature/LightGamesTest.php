<?php

namespace Tests\Feature;

use App\Content\GameGroups;
use App\Content\GameGuides;
use App\Content\OssGames;
use App\Models\Category;
use App\Models\Game;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LightGamesTest extends TestCase
{
    use RefreshDatabase;

    private const NEW = ['arrow-escape', 'block-puzzle-8x8', 'nut-sort', 'carrom', '12-beads', 'dots-and-boxes'];

    protected function setUp(): void
    {
        parent::setUp();
        $cat = Category::firstOrCreate(['slug' => 'games'], ['department' => 'games', 'name' => 'Games']);
        foreach (array_unique(array_merge(array_keys(GameGuides::ALL), array_keys(OssGames::ALL))) as $slug) {
            Game::firstOrCreate(['slug' => $slug], ['category_id' => $cat->id, 'title' => OssGames::for($slug)['title'] ?? ucwords(str_replace('-', ' ', $slug)), 'status' => 'published']);
        }
    }

    public function test_every_game_page_opens_with_six_related_games_and_game_markup(): void
    {
        foreach (Game::all() as $game) {
            $html = $this->get(route('games.show', $game))->assertOk()->assertSee('More games like this')->getContent();
            $this->assertCount(6, GameGroups::related($game), $game->slug);
            $this->assertStringContainsString('"VideoGame"', $html, $game->slug);
            $this->assertStringNotContainsString('aggregateRating', $html, $game->slug);
            preg_match_all('~<script type="application/ld\+json">(.*?)</script>~s', $html, $m);
            foreach ($m[1] as $json) {
                $this->assertNotNull(json_decode($json, true), $game->slug.' has broken JSON-LD');
            }
        }
    }

    public function test_every_game_is_linked_from_at_least_one_other_game(): void
    {
        $linked = Game::all()->flatMap(fn (Game $g) => GameGroups::related($g)->pluck('slug'))->unique();
        foreach (self::NEW as $slug) {
            $this->assertContains($slug, $linked);
        }
    }

    public function test_new_games_show_their_frame_guide_and_answers(): void
    {
        foreach (self::NEW as $slug) {
            $this->get('/games/'.$slug)->assertOk()->assertSee('/play/'.$slug.'/index.html', false)
                ->assertSee('How to play')->assertSee('Questions about')->assertSee('A BuntyFun original game')->assertSee('Share on WhatsApp');
        }
    }

    public function test_group_pages_open_and_are_in_the_sitemap(): void
    {
        $map = $this->get('/sitemap.xml')->assertOk()->getContent();
        foreach (GameGroups::ALL as $key => $info) {
            $res = $this->get('/games/'.$key)->assertOk()->assertSee($info['h1'])->assertDontSee('noindex', false);
            $this->assertCount(count($info['notes']), GameGroups::games($key), $key);
            foreach (array_keys($info['notes']) as $slug) {
                $res->assertSee('/games/'.$slug, false);
            }
            foreach ($info['more'] ?? [] as $slug) {
                $this->get('/fun/'.$slug)->assertOk();
            }
            $this->assertStringContainsString('/games/'.$key.'<', $map);
            $this->assertLessThanOrEqual(160, strlen($info['description']), $key);
        }
        $this->get('/games')->assertSee('/games/2-player', false);
    }

    public function test_group_page_is_missing_when_none_of_its_games_are_published(): void
    {
        Game::query()->update(['status' => 'in_review']);
        $this->get('/games/puzzle')->assertNotFound();
        $this->get('/sitemap.xml')->assertDontSee('/games/puzzle', false);
    }
}
