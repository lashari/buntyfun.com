<?php

namespace Tests\Feature;

use App\Content\AiToolGuides;
use App\Models\AiTool;
use App\Models\NameEntry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SamplesAndNameAnswersTest extends TestCase
{
    use RefreshDatabase;

    public function test_samples_exist_only_for_known_tools_and_show_on_the_page(): void
    {
        $this->assertSame([], array_diff(array_keys(AiToolGuides::SAMPLES), array_keys(AiToolGuides::ALL)));
        foreach (AiToolGuides::SAMPLES as $slug => $list) {
            $this->assertGreaterThanOrEqual(8, count($list), $slug);
            $this->assertSame(count($list), count(array_unique($list)), $slug);
        }
        $tool = AiTool::create(['slug' => 'pickup-line-generator', 'title' => 'Pickup Line Generator', 'description' => 'Lines.',
            'prompt_template' => 'Line about {input}', 'status' => 'published']);
        $this->get(route('ai-tools.show', $tool))->assertOk()
            ->assertSee('Ready-made pickup lines you can copy')
            ->assertSee('you are Cu-Te', false);
    }

    public function test_tool_without_samples_has_no_samples_block(): void
    {
        $tool = AiTool::create(['slug' => 'story-generator', 'title' => 'Funny Story Generator', 'description' => 'Stories.',
            'prompt_template' => 'Story about {input}', 'status' => 'published']);
        $this->get(route('ai-tools.show', $tool))->assertOk()->assertDontSee('you can copy');
    }

    private function makeName(string $en, array $over = []): NameEntry
    {
        return NameEntry::create(array_merge(['name_en' => $en, 'gender' => 'male', 'meaning' => 'A test meaning.',
            'source_ref' => 'Test', 'slug' => strtolower($en), 'status' => 'published', 'verification' => 'source_checked'], $over));
    }

    public function test_name_page_has_quick_answers_from_its_own_fields_and_stable_neighbours(): void
    {
        foreach (['Adam', 'Bilal', 'Daud', 'Hamza', 'Idris', 'Musa', 'Nuh', 'Zayd'] as $n) {
            $this->makeName($n);
        }
        $this->makeName('Maryam', ['gender' => 'female']);
        $this->makeName('Yusuf', ['name_ur' => 'یوسف', 'name_ar' => 'يوسف', 'origin' => 'Hebrew', 'quranic_ref' => 'Quran 12:4', 'category' => 'prophet', 'meaning' => 'God increases.']);

        $r = $this->get('/islamic-names/yusuf')->assertOk()
            ->assertSee('Yusuf: quick answers')
            ->assertSee('What does the name Yusuf mean?')->assertSee('God increases.')
            ->assertSee('Is Yusuf a boy or girl name?')->assertSee('Yusuf is a boy name (Prophet).')
            ->assertSee('In Urdu it is written یوسف.')->assertSee('The name is of Hebrew origin.')
            ->assertSee('This page cites Quran 12:4.')
            ->assertDontSee('How do you pronounce Yusuf?')
            ->assertSee('All names starting with Y');
        // Neighbours: 3 before + (none after) of same gender, in A-Z order; never the girl name.
        $r->assertSeeInOrder(['Musa', 'Nuh', 'Zayd'])->assertDontSee('/islamic-names/maryam', false)->assertDontSee('/islamic-names/adam', false);
        $this->assertSame($r->getContent(), $this->get('/islamic-names/yusuf')->getContent());
    }
}
