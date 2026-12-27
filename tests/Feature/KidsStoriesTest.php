<?php

namespace Tests\Feature;

use App\Content\KidsStories;
use App\Content\KidsStoriesData;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class KidsStoriesTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_story_stays_hidden_until_its_video_is_public(): void
    {
        $slug = 'octopus-and-the-wishing-pearl';
        $this->travelTo(Carbon::parse('2026-12-27 16:59', KidsStories::TZ));
        $this->get("/ur/kids-stories/$slug")->assertNotFound();
        $this->get('/sitemap.xml')->assertDontSee($slug);
        $this->travelTo(Carbon::parse('2026-12-27 17:00', KidsStories::TZ));
        $this->get("/ur/kids-stories/$slug")->assertOk()->assertDontSee('hreflang', false);
        $this->get("/kids-stories/$slug")->assertNotFound();
        $this->get('/kids-stories/not-a-story')->assertNotFound();
    }

    public function test_pages_have_video_story_schema_and_no_ads(): void
    {
        Config::set('services.adsense.client_id', 'ca-pub-1234567890123456');
        $this->travelTo(Carbon::parse('2027-01-16', KidsStories::TZ));
        $sitemap = $this->get('/sitemap.xml')->assertOk()->getContent();
        $this->assertNotFalse(simplexml_load_string($sitemap));
        $titles = [];
        foreach (['en', 'ur'] as $lang) {
            $hub = $this->get(KidsStories::hub($lang))->assertOk()->assertDontSee('adsbygoogle', false)->getContent();
            foreach (KidsStories::live($lang) as $slug => $s) {
                $url = KidsStories::url($slug, $lang);
                $parts = KidsStories::parts($slug, $lang);
                $this->assertLessThanOrEqual(60, mb_strlen($s['title']), $slug);
                $this->assertLessThanOrEqual(155, mb_strlen($s['desc']), $slug);
                $this->assertFileExists(public_path("images/kids-stories/$slug-$lang.jpg"));
                $titles[] = $s['title'];
                $this->assertStringContainsString('href="'.$url.'"', $hub);
                $this->assertStringContainsString("<loc>$url</loc>", $sitemap);
                $html = $this->get($url)->assertOk()->assertDontSee('adsbygoogle', false)->assertDontSee('noindex', false)->getContent();
                $this->assertStringContainsString('youtube-nocookie.com/embed/'.$s['youtube'], $html);
                $this->assertStringContainsString('"@type":"VideoObject"', $html);
                $this->assertStringContainsString('hreflang="ur"', $html);
                $this->assertStringContainsString(e(last(last($parts)[2])[1]), $html);
                $at = array_column($parts, 0);
                $this->assertSame(0, $at[0]);
                $this->assertSame($at, collect($at)->sort()->values()->all());
                $this->assertLessThan($s['seconds'], last($at));
            }
        }
        $this->assertCount(count($titles), array_unique($titles));
    }

    public function test_two_new_stories_a_day_from_january_4(): void
    {
        $ids = [];
        foreach (['en' => [16, 20], 'ur' => [13, 17]] as $lang => $hours) {
            $days = collect(KidsStoriesData::STORIES)->map(fn ($s, $slug) => KidsStories::start($slug, $lang))->groupBy(fn ($d) => $d->toDateString());
            for ($d = Carbon::parse('2027-01-04'); $d->lte('2027-01-15'); $d->addDay()) {
                $this->assertSame($hours, $days[$d->toDateString()]->map->hour->sort()->values()->all());
            }
            $ids = array_merge($ids, array_column(array_column(KidsStoriesData::STORIES, $lang), 'youtube'));
        }
        $this->assertCount(74, array_unique($ids));
    }

    public function test_menu_home_and_search_link_the_stories(): void
    {
        $this->travelTo(Carbon::parse('2027-01-01', KidsStories::TZ));
        $this->get('/')->assertOk()->assertSee(route('kids-stories.index'), false)->assertSee(route('kids-stories.ur.index'), false);
        $this->get('/search?q=sparrow')->assertOk()->assertSee(KidsStories::url('sparrow-and-the-storm', 'en'), false);
        $this->assertCount(37, KidsStoriesData::STORIES);
    }
}
