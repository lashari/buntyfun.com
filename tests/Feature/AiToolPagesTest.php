<?php

namespace Tests\Feature;

use App\Content\AiToolGuides;
use App\Content\AiToolPages;
use App\Content\ContentDates;
use App\Models\AiTool;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AiToolPagesTest extends TestCase
{
    use RefreshDatabase;

    private function tool(string $slug): AiTool
    {
        return AiTool::create(['slug' => $slug, 'title' => 'T '.$slug, 'description' => 'D.', 'prompt_template' => 'About {input}', 'status' => 'published']);
    }

    public function test_pages_render_without_double_copy_labels_or_a_human_author_claim(): void
    {
        foreach (AiToolPages::ALL as $slug => $page) {
            $this->assertNull(AiToolGuides::for($slug), $slug);
            $r = $this->get(route('ai-tools.show', $this->tool($slug)))->assertOk();
            foreach ($page['blocks'] as $b) {
                $r->assertSee($b['h']);
            }
            $text = preg_replace('/\s+/', ' ', strip_tags(preg_replace('/\s(@|x-|:)[\w.:-]+="[^"]*"/', '', $r->getContent())));
            $this->assertStringNotContainsString('Copied!', $text, $slug);
            $r->assertDontSee('Written by our team')->assertDontSee('How it works');
        }
    }

    public function test_pages_share_no_lines_or_headings(): void
    {
        $lines = $heads = [];
        foreach (AiToolPages::ALL as $page) {
            foreach ($page['blocks'] as $b) {
                $heads[] = $b['h'];
                array_push($lines, ...($b['lines'] ?? []));
            }
        }
        $this->assertSame($lines, array_values(array_unique($lines)));
        $this->assertSame($heads, array_values(array_unique($heads)));
    }

    public function test_sitemap_dates_are_real_and_never_in_the_future(): void
    {
        $this->tool('joke-generator');
        $xml = simplexml_load_string($this->get('/sitemap.xml')->assertOk()->getContent());
        $missing = [];
        foreach ($xml->url as $u) {
            isset($u->lastmod) ? $this->assertLessThanOrEqual(now()->timestamp, strtotime((string) $u->lastmod), (string) $u->loc) : $missing[] = (string) $u->loc;
        }
        $this->assertSame([url('/').'/quran-tutor/'], $missing); // separate static app: its date is not known here
        $this->assertSame('2026-12-23', ContentDates::for(url('/quotes/author/rumi'))->toDateString());
        $this->assertNull(ContentDates::for(url('/no-such-page')));
        $row = now()->addDay();
        $this->assertSame($row->timestamp, ContentDates::latest(url('/games/ludo'), $row)->timestamp);
    }
}
