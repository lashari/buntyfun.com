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
}
