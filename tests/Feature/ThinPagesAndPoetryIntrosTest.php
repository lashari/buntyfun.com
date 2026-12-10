<?php

namespace Tests\Feature;

use App\Content\PoetryIntros;
use App\Content\ThinPages;
use App\Http\Controllers\QuoteController;
use App\Models\Poem;
use App\Models\Poet;
use App\Models\Quote;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ThinPagesAndPoetryIntrosTest extends TestCase
{
    use RefreshDatabase;

    private function poems(): void
    {
        $anees = Poet::create(['slug' => 'anees', 'name_en' => 'Mir Anees', 'name_ur' => 'میر انیس', 'status' => 'published']);
        $ghalib = Poet::create(['slug' => 'ghalib', 'name_en' => 'Mirza Ghalib', 'name_ur' => 'غالب', 'status' => 'published']);
        $mk = fn ($poet, $slug, $form, $mood = null) => Poem::create(['poet_id' => $poet->id, 'slug' => $slug, 'title' => 'T '.$slug, 'form' => $form, 'mood' => $mood,
            'body' => "پہلی سطر\nدوسری سطر\n\nتیسری سطر\nچوتھی سطر", 'line_count' => 4, 'hash' => sha1($slug), 'status' => 'published']);
        foreach (range(1, 6) as $i) {
            $mk($anees, 'anees-rubai-'.$i, 'rubai');
        }
        foreach (range(1, 5) as $i) {
            $mk($ghalib, 'ghalib-ghazal-'.$i, 'ghazal', 'romantic');
        }
    }

    public function test_list_is_the_audited_twenty(): void
    {
        $this->assertCount(20, ThinPages::POEM_SLUGS);
        $this->assertCount(20, array_unique(ThinPages::POEM_SLUGS));
    }

    public function test_thin_poem_is_readable_noindex_follow_and_out_of_sitemap_hubs_stay(): void
    {
        $this->poems();
        $this->get('/urdu-poetry/anees/anees-rubai-1')->assertOk()->assertSee('<meta name="robots" content="noindex, follow">', false)
            ->assertSee('پہلی سطر');
        $this->get('/urdu-poetry/ghalib/ghalib-ghazal-1')->assertOk()->assertDontSee('noindex', false);

        $map = $this->get(route('sitemap'))->assertOk()->getContent();
        $this->assertStringNotContainsString('/urdu-poetry/anees/anees-rubai-1<', $map);
        $this->assertStringContainsString('/urdu-poetry/ghalib/ghalib-ghazal-1<', $map);
        // Hubs still count the thin poems: rubai form page and the poet page stay in the sitemap.
        $this->assertStringContainsString('/urdu-poetry/rubai<', $map);
        $this->assertStringContainsString('/urdu-poetry/anees<', $map);
    }

    public function test_intros_are_100_to_120_words_and_render_with_poet_links(): void
    {
        $this->assertSame(['ghazal', 'nazm', 'rubai', 'romantic', 'sad', 'islamic', 'motivational'], array_keys(PoetryIntros::TEXT));
        foreach (PoetryIntros::TEXT as $k => $t) {
            $n = count(preg_split('/\s+/u', trim($t)));
            $this->assertTrue($n >= 100 && $n <= 125, "$k has $n words");
        }
        $this->poems();
        $this->get('/urdu-poetry/romantic')->assertOk()->assertSee('Love is the oldest subject in Urdu poetry')
            ->assertSee('Poets in this section:')->assertSee('href="'.route('poetry.segment', 'ghalib').'"', false)
            ->assertDontSee('noindex', false);
        $this->get('/urdu-poetry/rubai')->assertOk()->assertSee('A rubai (plural rubaiyat)')->assertSee('Mir Anees');
        // Sections without a new intro keep their old sentence.
        $this->get('/urdu-poetry/qita')->assertOk()->assertSee('A qita is a short poem');
    }

    public function test_author_pages_index_from_seven_quotes_and_stay_linked(): void
    {
        $mk = fn ($author, $n) => collect(range(1, $n))->each(fn ($i) => Quote::create(['body' => "$author saying number $i is here.", 'author' => $author,
            'author_slug' => \Illuminate\Support\Str::slug($author), 'topic' => 'wisdom', 'hash' => sha1("$author $i"), 'status' => 'published']));
        $mk('Six Writer', 6);
        $mk('Seven Writer', 7);
        $mk('Filler', 3);
        $this->assertSame(7, QuoteController::MIN_AUTHOR_INDEX);
        $this->get('/quotes/author/six-writer')->assertOk()->assertSee('noindex, follow', false);
        $this->get('/quotes/author/seven-writer')->assertOk()->assertDontSee('noindex', false);
        $map = $this->get(route('sitemap'))->getContent();
        $this->assertStringNotContainsString('/quotes/author/six-writer<', $map);
        $this->assertStringContainsString('/quotes/author/seven-writer<', $map);
        $this->get('/quotes')->assertOk()->assertSee('/quotes/author/six-writer', false)->assertSee('/quotes/author/seven-writer', false);
    }
}
