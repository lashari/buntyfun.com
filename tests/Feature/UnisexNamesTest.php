<?php

namespace Tests\Feature;

use App\Models\NameEntry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UnisexNamesTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_name_for_both_is_on_the_boys_and_girls_lists_and_filters(): void
    {
        foreach (['Bilal' => 'male', 'Maryam' => 'female', 'Noor' => 'unisex'] as $n => $g) {
            NameEntry::create(['name_en' => $n, 'name_ar' => 'نور', 'name_ur' => 'نور', 'gender' => $g, 'meaning' => 'A test meaning.', 'source_ref' => 'Test',
                'slug' => strtolower($n), 'status' => 'published', 'verification' => 'editor_checked']);
        }
        $url = fn ($s) => 'islamic-names/'.$s.'"';
        foreach (['/islamic-names/boys', '/islamic-names?gender=male'] as $p) {
            $this->get($p)->assertOk()->assertSee($url('noor'), false)->assertSee($url('bilal'), false)->assertDontSee($url('maryam'), false);
        }
        foreach (['/islamic-names/girls', '/islamic-names?gender=female'] as $p) {
            $this->get($p)->assertOk()->assertSee($url('noor'), false)->assertSee($url('maryam'), false)->assertDontSee($url('bilal'), false);
        }
        $this->get('/islamic-names?gender=unisex')->assertOk()->assertSee($url('noor'), false)->assertDontSee($url('bilal'), false);
        $this->get('/islamic-names/noor')->assertOk()->assertSee('Boy or girl');
    }
}
