<?php

namespace Tests\Feature;

use App\Content\MessagePages;
use App\Content\QuizLibrary;
use Database\Seeders\CategorySeeder;
use Database\Seeders\MessagePagesSeeder;
use Database\Seeders\QuizLibrarySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RamadanEidTest extends TestCase
{
    use RefreshDatabase;

    public function test_ramadan_page_has_all_sections_links_and_is_in_sitemap(): void
    {
        $this->seed(MessagePagesSeeder::class);
        $page = MessagePages::PAGES['ramadan-mubarak-messages'];
        $r = $this->get('/ramadan-mubarak-messages')->assertOk()->assertDontSee('noindex', false)
            ->assertSee('Ramadan Mubarak Messages')->assertSee('Also on BuntyFun')
            ->assertSee('href="'.url('/duas/breaking-fast').'"', false);
        foreach ($page['sections'] as [$heading]) {
            $r->assertSee($heading);
        }
        $this->get('/sitemap.xml')->assertSee('/ramadan-mubarak-messages');
        $this->get('/eid-mubarak-messages')->assertOk()->assertSee('Chand Raat Mubarak messages');
    }

    public function test_ramadan_quiz_cites_verses_and_seeds(): void
    {
        $quiz = collect(QuizLibrary::QUIZZES)->firstWhere('slug', 'ramadan-quiz');
        $this->assertCount(10, $quiz['questions']);
        foreach ($quiz['questions'] as [$q, $answers, $why]) {
            $this->assertCount(1, array_filter($answers, fn ($a) => $a[1] === true), $q);
            $this->assertNotEmpty($why, $q);
        }
        $this->seed(CategorySeeder::class);
        $this->seed(QuizLibrarySeeder::class);
        $this->get('/quizzes/ramadan-quiz')->assertOk()->assertSee('Ramadan Quiz');
    }
}
