<?php

namespace Tests\Feature;

use App\Models\NameEntry;
use App\Models\QuranAyah;
use App\Models\QuranSurah;
use App\Models\QuranTranslation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class NameIndexRuleTest extends TestCase
{
    use RefreshDatabase;

    private function makeName(string $slug, array $over = []): NameEntry
    {
        return NameEntry::create(array_merge(['name_en' => ucfirst($slug), 'name_ar' => 'أمل', 'gender' => 'female', 'meaning' => 'Hope.',
            'origin' => 'Arabic', 'source_ref' => 'Test source', 'slug' => $slug, 'status' => 'published', 'verification' => 'source_checked'], $over));
    }

    private function quran(): void
    {
        QuranSurah::create(['number' => 18, 'slug' => 'al-kahf', 'name_ar' => 'الكهف', 'name_en' => 'Al-Kahf', 'name_meaning' => 'The Cave', 'revelation' => 'Meccan', 'ayah_count' => 110]);
        QuranAyah::create(['id' => 2186, 'surah' => 18, 'ayah' => 46, 'juz' => 15, 'text_uthmani' => 'ٱلْمَالُ وَٱلْبَنُونَ زِينَةُ ٱلْحَيَوٰةِ ٱلدُّنْيَا', 'text_simple' => 'المال والبنون']);
        $t = QuranTranslation::create(['code' => 'en.pickthall', 'language' => 'en', 'name' => 'Pickthall', 'translator' => 'Marmaduke Pickthall', 'license' => 'Public domain', 'status' => 'published']);
        DB::table('quran_translation_texts')->insert(['translation_id' => $t->id, 'ayah_id' => 2186, 'text' => 'Wealth and children are an ornament of life of the world. But the good deeds which endure are better in thy Lord\'s sight for reward, and better in respect of hope.']);
    }

    public function test_name_with_verse_shows_it_and_is_indexed(): void
    {
        $this->quran();
        $this->makeName('amal', ['quranic_ref' => 'Quran 18:46']);
        $this->get('/islamic-names/amal')->assertOk()
            ->assertSee('Amal in the Quran')->assertSee('Surah Al-Kahf (The Cave), 18:46')
            ->assertSee('better in respect of hope')->assertSee('Marmaduke Pickthall')
            ->assertSee(route('quran.surah', '18-al-kahf').'#ayah-46', false)
            ->assertDontSee('quran.com', false)->assertDontSee('noindex', false);
        $this->get('/sitemap.xml')->assertSee('/islamic-names/amal');
    }

    public function test_thin_or_unchecked_names_stay_visible_but_noindex_without_ads(): void
    {
        Config::set('services.adsense.client_id', 'ca-pub-1234567890123456');
        $this->makeName('hiba', ['meaning' => 'Gift.']);
        $this->makeName('layla', ['meaning' => str_repeat('word ', 14), 'verification' => 'uncertain']);
        $this->makeName('nadia', ['meaning' => 'The one who calls out; a caller, an announcer, generous and kind in speech to others.']);

        foreach (['hiba', 'layla'] as $slug) {
            $this->get("/islamic-names/{$slug}")->assertOk()->assertSee('noindex', false)->assertDontSee('adsbygoogle', false);
        }
        $this->get('/islamic-names/nadia')->assertOk()->assertDontSee('noindex', false);
        $this->get('/islamic-names')->assertSee('Hiba');
        $this->get('/sitemap.xml')->assertDontSee('/islamic-names/hiba')->assertDontSee('/islamic-names/layla')->assertSee('/islamic-names/nadia');
    }

    public function test_missing_quran_library_falls_back_to_external_link(): void
    {
        $this->makeName('lulu', ['quranic_ref' => 'Quran 52:24']);
        $this->get('/islamic-names/lulu')->assertOk()->assertSee('https://quran.com/52/24', false)->assertDontSee('in the Quran</h2>', false);
    }
}
