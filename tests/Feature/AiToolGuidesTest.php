<?php

namespace Tests\Feature;

use App\Content\AiToolGuides;
use App\Models\AiTool;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AiToolGuidesTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_tool_has_tips_questions_and_related_pages(): void
    {
        foreach (array_keys(AiToolGuides::ALL) as $slug) {
            $g = AiToolGuides::for($slug);
            $this->assertCount(3, $g['tips'], $slug);
            $this->assertGreaterThanOrEqual(3, count($g['faq']), $slug);
            $this->assertNotEmpty($g['related'], $slug);
            foreach ($g['related'] as [, $path]) {
                $this->assertStringStartsWith('/', $path, $slug);
            }
        }
        $this->assertSame([], array_diff(array_keys(AiToolGuides::MORE), array_keys(AiToolGuides::ALL)));
    }

    public function test_tool_page_shows_the_guide(): void
    {
        $tool = AiTool::create(['slug' => 'joke-generator', 'title' => 'Joke Generator', 'description' => 'Jokes.',
            'prompt_template' => 'Joke about {input}', 'status' => 'published']);

        $this->get(route('ai-tools.show', $tool))->assertOk()
            ->assertSee('Tips for a better result')
            ->assertSee('Are the jokes safe to share with family?')
            ->assertSee('href="'.url('/daily').'"', false);
    }
}
