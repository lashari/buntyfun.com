<?php

namespace Tests\Feature;

use App\Content\SeasonalBanner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class SeasonalBannerTest extends TestCase
{
    use RefreshDatabase;

    public function test_banner_follows_the_calendar(): void
    {
        $at = fn ($d) => SeasonalBanner::current(Carbon::parse($d))['url'] ?? null;
        $this->assertStringEndsWith('/new-year-wishes', $at('2026-12-10'));
        $this->assertStringEndsWith('/pictures/quaid-e-azam-quotes', $at('2026-12-25'));
        $this->assertStringEndsWith('/new-year-wishes', $at('2026-12-26'));
        $this->assertStringEndsWith('/new-year-wishes', $at('2027-01-01'));
        $this->assertStringEndsWith('/fun/shab-e-meraj', $at('2027-01-02'));
        $this->assertStringEndsWith('/fun/shab-e-meraj', $at('2027-01-06'));
        $this->assertStringEndsWith('/ramadan-calendar', $at('2027-01-07'));
        $this->assertStringEndsWith('/ramadan-calendar', $at('2027-03-07'));
        $this->assertStringEndsWith('/eid-mubarak-messages', $at('2027-03-08'));
        $this->assertNull($at('2027-04-10'));
        $this->assertStringEndsWith('/eid-mubarak-messages', $at('2027-05-16'));
        $this->assertNull($at('2027-07-01'));
        $this->assertStringEndsWith('/new-year-wishes', $at('2027-11-02'));
    }

    public function test_home_shows_the_current_banner(): void
    {
        Carbon::setTestNow('2027-02-01');
        $this->get('/')->assertOk()->assertSee('Ramadan Calendar 2027')->assertSee('Ramadan 2027')->assertDontSee('Free HD downloads');
        Carbon::setTestNow('2027-03-10 08:00:00');
        $this->get('/')->assertOk()->assertDontSee('Sehri & iftar, 68 cities')->assertSee('Free HD downloads');
        Carbon::setTestNow('2026-12-10');
        $this->get('/')->assertOk()->assertSee('New Year Wishes');
        Carbon::setTestNow();
    }
}
