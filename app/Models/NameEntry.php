<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NameEntry extends Model
{
    use \App\Models\Concerns\HasContentMeta;

    protected $fillable = [
        'name_en', 'name_ar', 'name_ur', 'pronunciation', 'gender', 'meaning', 'meaning_ur', 'origin', 'category', 'quranic_ref', 'source_ref', 'verification', 'slug', 'status',
    ];

    /** Name lists with their own page under /islamic-names/{key}. gender lists filter by gender; the rest by category. */
    public const LISTS = [
        'boys' => ['title' => 'Muslim Boys Names', 'gender' => 'male', 'intro' => 'Muslim names for boys with Arabic and Urdu spelling and meaning. Every meaning cites a source you can check.'],
        'girls' => ['title' => 'Muslim Girls Names', 'gender' => 'female', 'intro' => 'Muslim names for girls with Arabic and Urdu spelling and meaning. Every meaning cites a source you can check.'],
        'quranic' => ['title' => 'Quranic Names', 'category' => 'quranic', 'intro' => 'Names that are words used in the Quran, each with the verse it appears in. The verse reference links to the full text so you can read it in context.'],
        'prophets' => ['title' => 'Names of the Prophets', 'category' => 'prophet', 'intro' => 'The 25 prophets mentioned by name in the Quran, with Arabic and Urdu spelling and a verse in which each is named. Peace be upon them all.'],
        'sahaba' => ['title' => 'Sahaba Names (Companions)', 'category' => 'sahaba', 'intro' => 'Names of well-known Companions of the Prophet Muhammad ﷺ, men and women, with the meaning of each name and a link to read about the Companion.'],
    ];

    public const VERIFICATION = [
        'needs_review' => 'Needs review', 'source_checked' => 'Word found in the cited source (automatic check)',
        'uncertain' => 'Meaning uncertain (shown with a warning)', 'editor_checked' => 'Checked by editor', 'scholar_checked' => 'Checked by a scholar',
    ];

    /** Boys' and girls' lists both include names used for either (gender = unisex). */
    public function scopeForGender($query, string $gender)
    {
        return $query->whereIn('gender', array_unique([$gender, 'unisex']));
    }

    public function audio()
    {
        return $this->hasOne(AudioTrack::class, 'ref_id')->where('kind', 'name')->where('status', 'published')->latest('id');
    }

    /** A name page without a Quran verse needs at least this many words of meaning to be shown to search engines. */
    public const MIN_INDEX_WORDS = 12;

    /** Surah and ayah from quranic_ref ("Quran 18:46"), or null. */
    public function verseRef(): ?array
    {
        return preg_match('/(\d{1,3}):(\d{1,3})/', (string) $this->quranic_ref, $m) ? [(int) $m[1], (int) $m[2]] : null;
    }

    /**
     * Index rule (11-26-2026): uncertain / unreviewed names and short-meaning names with no verse stay on the
     * site for visitors but are noindex and out of the sitemap (thin pages; ads are off on noindex pages).
     */
    public function isIndexable(): bool
    {
        if ($this->status !== 'published' || in_array($this->verification, ['uncertain', 'needs_review'], true) || ($this->meta?->noindex ?? false)) {
            return false;
        }

        return $this->verseRef() !== null || preg_match_all('/[\p{L}\p{N}]+/u', (string) $this->meaning) >= self::MIN_INDEX_WORDS;
    }

    /**
     * The cited verse from the site's own Quran library: Arabic + published translations + link to it in context.
     * Null when there is no reference or the Quran library is not loaded.
     */
    public function verse(): ?array
    {
        if (! ($ref = $this->verseRef())) {
            return null;
        }
        try {
            $ayah = QuranAyah::where('surah', $ref[0])->where('ayah', $ref[1])->first(['id', 'surah', 'ayah', 'text_uthmani']);
            $surah = $ayah ? QuranSurah::find($ref[0]) : null;
        } catch (\Illuminate\Database\QueryException) {
            return null;
        }
        if (! $ayah || ! $surah) {
            return null;
        }
        $live = QuranTranslation::live();
        $texts = $live->isEmpty() ? collect() : \Illuminate\Support\Facades\DB::table('quran_translation_texts')
            ->where('ayah_id', $ayah->id)->whereIn('translation_id', $live->pluck('id'))->pluck('text', 'translation_id');

        return [
            'surah' => $surah, 'ayah' => $ayah->ayah, 'arabic' => $ayah->text_uthmani,
            'translations' => $live->filter(fn ($t) => isset($texts[$t->id]))->map(fn ($t) => ['t' => $t, 'text' => $texts[$t->id]])->values(),
            'url' => $surah->url().'#ayah-'.$ayah->ayah,
        ];
    }

    public const CATEGORIES = ['general' => 'General', 'quranic' => 'Quranic word', 'prophet' => 'Prophet', 'sahaba' => 'Companion (Sahabi)', 'sahabiyah' => 'Companion (Sahabiyah)'];
}
