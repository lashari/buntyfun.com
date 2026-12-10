<?php

namespace Tests\Feature;

use App\Content\ThinPages;
use App\Content\WallpaperCategoryIntros;
use App\Content\WallpaperNotes;
use App\Models\Wallpaper;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WallpaperNotesTest extends TestCase
{
    use RefreshDatabase;

    public function test_notes_cover_the_93_kept_pages_and_none_of_the_hidden(): void
    {
        $this->assertCount(93, WallpaperNotes::NOTES);
        $this->assertEmpty(array_intersect(array_keys(WallpaperNotes::NOTES), ThinPages::WALLPAPER_SLUGS));
        $this->assertEmpty(array_intersect(array_keys(WallpaperNotes::NOTES), array_keys(ThinPages::WALLPAPER_REDIRECTS)));
        $this->assertCount(93, array_unique(array_column(WallpaperNotes::NOTES, 0)));
    }

    public function test_category_intros_are_about_100_to_120_words(): void
    {
        $this->assertCount(11, WallpaperCategoryIntros::TEXT);
        foreach (WallpaperCategoryIntros::TEXT as $k => $t) {
            $n = count(preg_split('/\s+/u', trim($t)));
            $this->assertTrue($n >= 95 && $n <= 125, "$k has $n words");
        }
    }

    public function test_note_screen_fit_and_intro_render(): void
    {
        $slug = 'andromeda-galaxy-b6tkk0';
        $this->assertArrayHasKey($slug, WallpaperNotes::NOTES);
        $w = Wallpaper::create(['title' => 'Andromeda Galaxy', 'slug' => $slug, 'category' => 'space', 'orientation' => 'both', 'width' => 6200, 'height' => 6200,
            'file_path' => 'wallpapers/a.jpg', 'license' => 'public_domain', 'status' => 'published', 'attribution' => 'NASA',
            'description' => str_repeat('Caption word for the Andromeda picture here. ', 4)]);
        $this->get(route('wallpapers.show', $w))->assertOk()->assertSee('Why we picked this wallpaper')
            ->assertSee(WallpaperNotes::NOTES[$slug][0])->assertSee('nearly square')->assertSee('4K');
        $this->get(route('wallpapers.category', 'space'))->assertOk()->assertSee(substr(WallpaperCategoryIntros::TEXT['space'], 0, 60));
        $this->get(route('wallpapers.category', 'space').'?page=2')->assertDontSee(substr(WallpaperCategoryIntros::TEXT['space'], 0, 60));
    }

    public function test_sitemap_lists_quran_tutor(): void
    {
        $this->assertStringContainsString('/quran-tutor/<', $this->get(route('sitemap'))->getContent());
    }
}
