<?php

namespace Tests\Feature;

use App\Content\OssGames;
use App\Models\Category;
use App\Models\Game;
use App\Models\Naat;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

/** Pages made mainly for children never load the ad script or a manual unit. */
class KidsNoAdsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Config::set('services.adsense.client_id', 'ca-pub-1234567890123456');
        Config::set('services.adsense.slot_id', '1234567890');
    }

    private function game(string $slug, ?array $audience = null): Game
    {
        $cat = Category::firstOrCreate(['slug' => 'games'], ['department' => 'games', 'name' => 'Games']);

        return Game::create(['category_id' => $cat->id, 'slug' => $slug, 'title' => OssGames::for($slug)['title'] ?? $slug,
            'status' => 'published', 'config_json' => $audience ? ['audience' => $audience] : null]);
    }

    public function test_kids_games_have_no_ads_other_games_do(): void
    {
        $kids = $this->game('snakes-and-ladders');
        $all = $this->game('2048');
        $this->assertTrue(OssGames::isForKids($kids));
        $this->assertFalse(OssGames::isForKids($all));

        $this->get(route('games.show', $kids))->assertOk()->assertDontSee('adsbygoogle', false);
        $this->get(route('games.show', $all))->assertOk()->assertSee('adsbygoogle.js', false);
    }

    public function test_admin_audience_choice_wins(): void
    {
        $g = $this->game('2048', ['kids']);
        $this->assertTrue(OssGames::isForKids($g));
        $this->get(route('games.show', $g))->assertOk()->assertDontSee('adsbygoogle', false);
    }

    public function test_naats_for_children_have_no_ads(): void
    {
        $n = Naat::create(['slug' => 'kids-naat', 'title' => 'Kids Naat', 'category' => 'kids', 'license' => 'Permission letter', 'status' => 'published']);
        $this->get(route('naats.category', 'kids'))->assertOk()->assertDontSee('adsbygoogle', false);
        $this->get(route('naats.show', $n))->assertOk()->assertDontSee('adsbygoogle', false);
    }

    public function test_coloring_pages_have_no_ads_other_fun_pages_do(): void
    {
        foreach (['coloring-pages', 'ramadan-coloring-pages', 'urdu-alphabet-coloring'] as $s) {
            $this->get("/fun/$s")->assertOk()->assertDontSee('adsbygoogle', false);
        }
        $this->get('/fun/riddles')->assertOk()->assertSee('adsbygoogle.js', false);
    }
}
