<?php

namespace Tests\Feature;

use App\Content\ThinPages;
use App\Models\Poem;
use App\Models\Poet;
use App\Models\Wallpaper;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WallpaperAuditTest extends TestCase
{
    use RefreshDatabase;

    private function wp(string $slug): Wallpaper
    {
        return Wallpaper::create([
            'title' => 'T '.$slug, 'slug' => $slug, 'category' => 'space', 'orientation' => 'desktop', 'width' => 3840, 'height' => 2160,
            'file_path' => 'wallpapers/x.jpg', 'license' => 'public_domain', 'status' => 'published', 'attribution' => 'NASA',
            'description' => str_repeat('A real caption word for this wallpaper page. ', 5),
        ]);
    }

    public function test_lists_match_the_approved_audit(): void
    {
        $this->assertCount(20, array_unique(ThinPages::WALLPAPER_SLUGS));
        $this->assertCount(1, ThinPages::WALLPAPER_REDIRECTS);
        $titles = (require database_path('migrations/2026_12_10_000001_wallpaper_plain_titles.php'))::TITLES;
        $this->assertCount(32, $titles);
        $this->assertEmpty(array_intersect(array_keys($titles), ThinPages::WALLPAPER_SLUGS));
    }

    public function test_listed_wallpaper_is_noindex_and_out_of_sitemap_others_unchanged(): void
    {
        $thin = $this->wp(ThinPages::WALLPAPER_SLUGS[0]);
        $keep = $this->wp('andromeda-galaxy-abc123');
        $this->get(route('wallpapers.show', $thin))->assertOk()->assertSee('<meta name="robots" content="noindex, follow">', false);
        $this->get(route('wallpapers.show', $keep))->assertOk()->assertDontSee('noindex', false);
        $map = $this->get(route('sitemap'))->getContent();
        $this->assertStringNotContainsString($thin->slug.'<', $map);
        $this->assertStringContainsString($keep->slug.'<', $map);
        // Still listed in its category for visitors.
        $this->get(route('wallpapers.category', 'space'))->assertOk()->assertSee($thin->slug, false);
    }

    public function test_exact_duplicate_redirects_301_to_kept_copy(): void
    {
        $from = array_key_first(ThinPages::WALLPAPER_REDIRECTS);
        $this->wp($from);
        $to = $this->wp(ThinPages::WALLPAPER_REDIRECTS[$from]);
        $this->get('/wallpapers/'.$from)->assertStatus(301)->assertRedirect(route('wallpapers.show', $to));
        $this->assertStringNotContainsString($from.'<', $this->get(route('sitemap'))->getContent());
    }

    public function test_poetry_category_under_five_poems_is_noindex(): void
    {
        $p = Poet::create(['slug' => 'ghalib', 'name_en' => 'Mirza Ghalib', 'name_ur' => 'غالب', 'status' => 'published']);
        foreach (range(1, 5) as $i) {
            Poem::create(['poet_id' => $p->id, 'slug' => 'g-'.$i, 'title' => 'T'.$i, 'form' => 'ghazal', 'mood' => $i <= 2 ? 'friendship' : null,
                'body' => "a\nb", 'line_count' => 2, 'hash' => sha1('g'.$i), 'status' => 'published']);
        }
        $this->get('/urdu-poetry/friendship')->assertOk()->assertSee('<meta name="robots" content="noindex, follow">', false);
        $this->get('/urdu-poetry/ghazal')->assertOk()->assertDontSee('content="noindex', false);
    }
}
