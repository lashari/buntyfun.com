<?php

namespace Tests\Feature;

use App\Content\ClassicQuotes;
use App\Content\QuoteAuthors;
use App\Content\QuoteSources;
use App\Content\QuoteTopics;
use App\Models\Quote;
use Database\Seeders\ClassicQuotesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuotePagesTest extends TestCase
{
    use RefreshDatabase;

    private function quote(string $body, string $author, string $topic = 'wisdom'): Quote
    {
        return Quote::create(['body' => $body, 'author' => $author, 'author_slug' => Quote::slugForAuthor($author), 'topic' => $topic,
            'hash' => Quote::hashFor($body), 'status' => 'published']);
    }

    public function test_author_page_has_intro_sources_first_and_wrong_names_marked(): void
    {
        foreach (range(1, 4) as $i) {
            $this->quote("A plain line number $i.", 'Benjamin Franklin');
        }
        $wrong = $this->quote('Tell me and I forget. Teach me and I remember. Involve me and I learn.', 'Benjamin Franklin');
        $this->quote('Well done is better than well said.', 'Benjamin Franklin');

        $this->get('/quotes/author/benjamin-franklin')->assertOk()->assertDontSee('noindex', false)
            ->assertSee('1706–1790')->assertSee(QuoteAuthors::get('benjamin-franklin')[1])
            ->assertSeeInOrder(['Well done is better than well said.', 'Poor Richard', 'A plain line number 1.'])
            ->assertSee('Probably not Benjamin Franklin.')->assertSee('1 has a source')->assertSee('and 1 is probably by someone else');
        $this->assertStringEndsWith('often credited to Benjamin Franklin', $wrong->shareText());
        $this->get(route('quotes.show', $wrong))->assertOk()->assertSee('Probably not Benjamin Franklin.');
        $this->get('/quotes/who-really-said-it')->assertOk()->assertSee('Tell me and I forget')->assertDontSee('Well done is better');
        $this->get('/quotes')->assertOk()->assertSee(route('quotes.wrong'), false)->assertDontSee('every quote is read by our editors');
    }

    public function test_topic_page_has_advice_and_author_links(): void
    {
        foreach (range(1, 12) as $i) {
            $this->quote("Keep going, step $i.", 'Ovid', 'motivation');
        }
        $this->get('/quotes/topic/motivation')->assertOk()->assertDontSee('noindex', false)
            ->assertSee('How to use motivational quotes')->assertSee(QuoteTopics::MORE['motivation'][0])->assertSee('Ovid quotes');
        $this->assertStringContainsString('<loc>'.route('quotes.wrong').'</loc>', $this->get(route('sitemap'))->getContent());
    }

    public function test_classic_quotes_open_the_small_topics_and_all_have_a_source(): void
    {
        foreach (ClassicQuotes::rows() as $row) {
            $this->assertSame('sourced', QuoteSources::for($row['body'])[0] ?? null, $row['body']);
        }
        $edited = Quote::create(['status' => 'rejected'] + ClassicQuotes::rows()[0]);
        $this->seed(ClassicQuotesSeeder::class);
        $this->seed(ClassicQuotesSeeder::class);
        $this->assertSame(count(ClassicQuotes::rows()), Quote::count());
        $this->assertSame('rejected', $edited->fresh()->status);

        $sitemap = $this->get(route('sitemap'))->getContent();
        foreach (array_keys(ClassicQuotes::ALL) as $topic) {
            $this->get("/quotes/topic/$topic")->assertOk()->assertDontSee('noindex', false)->assertSee(e(QuoteTopics::MORE[$topic][0]), false)->assertSee('Source: ');
            $this->assertStringContainsString("/quotes/topic/$topic</loc>", $sitemap);
        }
    }

    public function test_content_lists_are_well_formed(): void
    {
        $this->assertSame([], array_diff(array_keys(QuoteTopics::MORE), array_keys(QuoteTopics::ALL)));
        foreach (QuoteAuthors::ALL as $slug => $a) {
            $this->assertCount(3, $a, $slug);
            $this->assertGreaterThan(40, strlen($a[1]), $slug);
        }
        foreach (QuoteSources::ALL as $hash => $c) {
            $this->assertMatchesRegularExpression('/^[0-9a-f]{40}$/', $hash);
            $this->assertContains($c[0], ['sourced', 'wrong', 'unsure']);
            $this->assertNotSame('', $c[1]);
        }
    }
}
