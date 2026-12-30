<?php

namespace Tests\Feature;

use App\Content\PictureSets;
use App\Content\Ramadan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeasonPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_picture_pages_show_only_checked_pictures_that_exist(): void
    {
        $sitemap = $this->get('/sitemap.xml')->assertOk()->getContent();
        $this->assertNotFalse(simplexml_load_string($sitemap));
        $this->get('/pictures')->assertOk();
        foreach (PictureSets::SETS as $set => $s) {
            $this->assertLessThanOrEqual(70, mb_strlen($s['title']), $set);
            $this->assertLessThanOrEqual(160, mb_strlen($s['description']), $set);
            $html = $this->get(route('pictures.show', $set))->assertOk()->getContent();
            $this->assertStringContainsString('<loc>'.route('pictures.show', $set).'</loc>', $sitemap);
            foreach ($s['items'] as $i) {
                $file = PictureSets::file($set, $i[0]);
                $this->assertFileExists(public_path($file));
                $this->assertFileExists(public_path("images/pictures/$set/s/$i[0].jpg"));
                if (($s['hd'] ?? false) || $i[1] === 'trend') {
                    $this->assertFileExists(public_path("images/pictures/$set/l/$i[0].jpg"));
                    if ($i[2] !== 'ur' || $s['urdu_ok']) {
                        $this->assertStringContainsString(asset("images/pictures/$set/l/$i[0].jpg"), $html);
                    }
                }
                $visible = $i[2] !== 'ur' || $s['urdu_ok'];
                $this->assertSame($visible, str_contains($html, 'id="'.$i[0].'"'), "$set $i[0]");
                $this->assertSame($visible, str_contains($sitemap, asset($file)), "$set $i[0]");
            }
        }
        $this->get('/pictures/nothing')->assertNotFound();
    }

    public function test_ramadan_pages(): void
    {
        foreach (['/ramadan-calendar', '/sehri-iftar-dua', '/zakat-calculator'] as $url) {
            $this->get($url)->assertOk()->assertSee('FAQPage', false)->assertDontSee('noindex', false);
        }
        foreach (Ramadan::CITIES as $slug => $c) {
            $this->assertCount(31, explode(' ', $c['times']));
            $days = Ramadan::days($slug);
            $this->assertSame(range(1, 30), array_column($days, 'roza'));
            $this->get(route('ramadan.city', $slug))->assertOk()->assertSee('Ramadan Calendar 2027 '.$c['name'])->assertSee($days[29]['iftar']);
        }
        $this->assertSame(['5:53 am', '6:23 pm'], [Ramadan::days('karachi')[0]['sehri'], Ramadan::days('karachi')[0]['iftar']]);
        $this->get('/ramadan-calendar/nowhere')->assertNotFound();
        $this->get(route('search', ['q' => 'zakat']))->assertOk()->assertSee(route('zakat'), false);
    }

    public function test_ramadan_page_lists_every_city_and_follows_the_day(): void
    {
        $all = array_merge(...array_values(Ramadan::provinces()));
        $this->assertCount(68, $all);
        $this->assertSame([], array_diff_key(Ramadan::CITIES, $all));
        foreach ($all as $slug => $c) {
            $this->assertSame(range(1, 30), array_column(Ramadan::daysFrom($c['times']), 'roza'), $slug);
            foreach (explode(' ', $c['times']) as $pair) {
                [$sehri, $iftar] = array_map('intval', explode('-', $pair));
                $this->assertTrue($sehri > 290 && $sehri < 380 && $iftar > 1050 && $iftar < 1150, "$slug $pair");
            }
        }
        $html = $this->get('/ramadan-calendar')->assertOk()->assertSee('Sehri and iftar time today in 68 cities')->getContent();
        foreach ($all as $c) {
            $this->assertStringContainsString($c['name'], $html);
        }
        preg_match('~<title>(.*?)</title>~', $html, $t);
        $this->assertLessThanOrEqual(75, mb_strlen(html_entity_decode($t[1])));
        // 10 pm UTC on 14 February is already 15 February in Pakistan.
        $this->travelTo('2027-02-14 22:00:00');
        $this->get('/ramadan-calendar')->assertOk()->assertSee('Monday 15 February 2027, 7 Ramadan 1448')->assertSee(Ramadan::days('karachi')[6]['iftar']);
        $this->travelTo('2027-03-20 08:00:00');
        $this->get('/ramadan-calendar')->assertOk()->assertSee('Saturday 20 March 2027. Use these times for a nafl or qaza fast today.');
    }

    public function test_times_of_any_day_match_the_lists_and_known_days(): void
    {
        $all = array_merge(...array_values(Ramadan::provinces()));
        $this->assertSame([], array_diff_key($all, Ramadan::COORDS));
        $from = \Carbon\CarbonImmutable::parse(Ramadan::TIMES_FROM);
        foreach ($all as $slug => $c) {
            // The days beside the list are calculated: they must continue it without a jump.
            [$s, $i] = array_map('intval', explode('-', explode(' ', $c['times'])[0]));
            [$bs, $bi] = Ramadan::timesOn($slug, $from->subDay());
            $this->assertTrue(abs($bs - $s) <= 2 && abs($bi - $i) <= 2, $slug);
            $this->assertSame([$s, $i], Ramadan::timesOn($slug, $from));
        }
        // AlAdhan, method 1: Karachi 1 January 2027 Fajr 5:55, Maghrib 17:54 (iftar is rounded up here).
        $this->assertSame([355, 1075], Ramadan::timesOn('karachi', \Carbon\CarbonImmutable::parse('2027-01-01')));
        // 8 pm UTC on 31 December is already 1 January in Pakistan.
        $this->travelTo('2026-12-31 20:00:00');
        $this->get('/ramadan-calendar')->assertOk()->assertSee('Friday 1 January 2027')->assertSee('sehri ends at 5:55 am and iftar is at 5:55 pm in Karachi');
        $this->get('/ramadan-calendar/karachi')->assertOk()->assertSee('Sehri and iftar time today in')->assertSee('5:55 pm');
    }

    public function test_fiqa_jafria_times(): void
    {
        // Dawn, 10 March 2026 (iftar) and 11 March 2026 (sehri): never open the fast before the printed time.
        $dawn = ['islamabad' => ['4:50', '6:22'], 'karachi' => ['5:23', '6:52'], 'lahore' => ['4:48', '6:17'], 'peshawar' => ['4:56', '6:28']];
        foreach ($dawn as $slug => [$sehri, $iftar]) {
            $min = fn ($t) => (int) explode(':', $t)[0] * 60 + (int) explode(':', $t)[1];
            $i = Ramadan::jafria($slug, Ramadan::timesOn($slug, \Carbon\CarbonImmutable::parse('2026-03-10')))[1];
            $s = Ramadan::jafria($slug, Ramadan::timesOn($slug, \Carbon\CarbonImmutable::parse('2026-03-11')))[0];
            $this->assertTrue(abs($i - 720 - $min($iftar)) <= 1 && $s - $min($sehri) <= 2, "$slug $s $i");
        }
        $this->travelTo('2026-12-29 06:00:00');
        // Karachi 5:54 am and 5:53 pm: 10 minutes before, 13 after.
        $this->get('/ramadan-calendar')->assertOk()->assertSee('Fiqa Jafria sehri ends at 5:44 am and iftar is at 6:06 pm in Karachi');
        $this->get('/ramadan-calendar/karachi')->assertOk()->assertSee('Fiqa Jafria sehri and iftar time in Karachi')->assertSee('6:36 pm');
        $this->get('/ramadan-calendar/quetta')->assertOk()->assertSee('iftar 19 minutes after');
    }

    public function test_dua_and_zakat_pages_have_urdu_and_the_tola_table(): void
    {
        $this->get('/sehri-iftar-dua')->assertOk()->assertSee('roza rakhne ki dua')->assertSee('پیاس بجھ گئی')->assertSee('Sahih Muslim 1154');
        $this->get('/zakat-calculator')->assertOk()->assertSee('Rs 10,000')->assertSee('0.29 g')->assertSee('22 karat')->assertSee('آپ کا سونا');
    }

    public function test_zakat_page_explains_the_bank_deduction_and_cz50_date(): void
    {
        // Ramadan::START 2027-02-09, so CZ-50 30 days before is 10 January 2027.
        $this->get('/zakat-calculator')->assertOk()
            ->assertSee('Zakat Calculator Pakistan 2027')
            ->assertSee('Zakat Declaration Form CZ-50')
            ->assertSee('10 January 2027')
            ->assertSee('Rs 503,529')
            ->assertSee('Try an example')
            ->assertDontSee('Prices filled in');
    }

    public function test_zakat_page_fills_checked_prices_from_config(): void
    {
        config(['zakat.gold_rate' => 400000.0, 'zakat.silver_rate' => 5000.0, 'zakat.rates_checked' => '2026-12-30']);
        $this->get('/zakat-calculator')->assertOk()
            ->assertSee('Prices filled in')
            ->assertSee('Rs 400,000')
            ->assertSee('checked 30 December 2026')
            ->assertSee('Rs 262,500');

        // A price without its date is not shown.
        config(['zakat.rates_checked' => null]);
        $this->get('/zakat-calculator')->assertOk()->assertDontSee('Prices filled in');
    }

    public function test_main_pages_have_their_own_link_preview(): void
    {
        foreach (\App\Content\Previews::PAGES as $page => $name) {
            $this->assertFileExists(public_path("images/og/$name.jpg"));
            if (! str_contains($page, '*') && $page !== 'good-morning-messages') {
                $this->get("/$page")->assertOk()->assertSee('<meta property="og:image" content="'.asset("images/og/$name.jpg").'">', false);
            }
        }
        $this->get('/fun/jumma-mubarak-messages')->assertSee(route('pictures.show', 'jumma-mubarak-images'), false);
        $this->get('/birthday-wishes')->assertSee(route('pictures.show', 'happy-birthday-images'), false);
    }

    public function test_new_year_page_and_home_show_pictures(): void
    {
        $this->get('/new-year-wishes')->assertOk()->assertSee(route('pictures.show', 'new-year-images'), false);
        $this->get('/')->assertOk()->assertSee(route('pictures.show', 'new-year-images'), false)->assertSee(route('ramadan.index'), false);
    }

    public function test_every_quaid_quote_has_a_speech_and_date(): void
    {
        $items = PictureSets::items('quaid-e-azam-quotes');
        $html = $this->get('/pictures/quaid-e-azam-quotes')->assertOk()->assertSee('10 lines on Quaid-e-Azam')->getContent();
        foreach ($items as $i) {
            $this->assertMatchesRegularExpression('/\b19[34]\d\b/', $i[5], $i[0]);
            $this->assertStringContainsString(e($i[5]), $html);
        }
        $this->assertCount(5, array_filter($items, fn ($i) => $i[6]));
        $this->get('/quotes')->assertOk()->assertSee(route('pictures.show', 'quaid-e-azam-quotes'), false);
    }

    public function test_city_page_compares_nearby_towns_and_the_length_of_the_fast(): void
    {
        // Lahore 5:27 am / 5:44 pm on the first fast; Kasur 5:27 / 5:45; Karachi iftar 6:23 pm.
        $this->get('/ramadan-calendar/lahore')->assertOk()
            ->assertSee('12 hours 17 minutes')
            ->assertSee('39 min later in Karachi')
            ->assertSeeInOrder(['Kasur', '5:27 am', '(same time)', '5:45 pm', '(1 min later)']);

        foreach (array_keys(Ramadan::CITIES) as $city) {
            $c = Ramadan::compare($city);
            $this->assertNotEmpty($c['near'], $city);
            $this->assertNotContains(Ramadan::CITIES[$city]['name'], array_column([...$c['near'], ...$c['far']], 'name'));
            $this->assertGreaterThan($c['first'], $c['last'], $city);
            $this->get("/ramadan-calendar/$city")->assertOk()->assertSee('How the fast changes in');
        }
    }
}
