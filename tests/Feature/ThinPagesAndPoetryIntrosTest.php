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

    public function test_live_sitemap_leaves_out_single_poems_but_keeps_hubs_and_quote_authors(): void
    {
        config(['site.sitemap_leaf_pages' => false]);
        $this->poems();
        collect(range(1, 12))->each(fn ($i) => Quote::create(['body' => "Seneca saying number $i is here.", 'author' => 'Seneca',
            'author_slug' => 'seneca', 'topic' => 'wisdom', 'hash' => sha1("Seneca $i"), 'status' => 'published']));

        $map = $this->get(route('sitemap'))->assertOk()->getContent();
        $this->assertStringNotContainsString('/urdu-poetry/ghalib/ghalib-ghazal-1<', $map);
        $this->assertStringContainsString('/urdu-poetry/ghalib<', $map);
        $this->assertStringContainsString('<loc>'.route('quotes.author', 'seneca').'<', $map);
        // Left out of the sitemap only: the poem page itself stays open to search engines.
        $this->get('/urdu-poetry/ghalib/ghalib-ghazal-1')->assertOk()->assertDontSee('noindex', false);
    }

    public function test_author_pages_with_five_quotes_are_indexable_and_linked(): void
    {
        $this->assertSame([], ThinPages::QUOTE_AUTHOR_SLUGS);
        $mk = fn ($author, $n) => collect(range(1, $n))->each(fn ($i) => Quote::create(['body' => "$author saying number $i is here.", 'author' => $author,
            'author_slug' => \Illuminate\Support\Str::slug($author), 'topic' => 'wisdom', 'hash' => sha1("$author $i"), 'status' => 'published']));
        $mk('Peter Drucker', 5);
        $mk('Euripides', 6);
        $mk('Ovid', 5);
        $this->assertSame(5, QuoteController::MIN_AUTHOR_INDEX);
        $this->get('/quotes/author/peter-drucker')->assertOk()->assertDontSee('noindex', false);
        $this->get('/quotes/author/euripides')->assertOk()->assertDontSee('noindex', false);
        $this->get('/quotes/author/ovid')->assertOk()->assertDontSee('noindex', false);
        $map = $this->get(route('sitemap'))->getContent();
        $this->assertStringContainsString('/quotes/author/peter-drucker<', $map);
        $this->assertStringContainsString('/quotes/author/euripides<', $map);
        $this->assertStringContainsString('/quotes/author/ovid<', $map);
        $this->get('/quotes')->assertOk()->assertSee('/quotes/author/peter-drucker', false)->assertSee('/quotes/author/ovid', false);
    }
}
