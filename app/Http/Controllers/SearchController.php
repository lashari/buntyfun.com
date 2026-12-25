<?php

namespace App\Http\Controllers;

use App\Models\AiTool;
use App\Models\BirthdayMessage;
use App\Models\Game;
use App\Models\Message;
use App\Models\NameEntry;
use App\Models\Quiz;
use App\Models\Quote;
use App\Models\UrduContent;
use App\Models\Wallpaper;
use Illuminate\Http\Request;

/** Site search: published items only, each section capped so the page stays short. */
class SearchController extends Controller
{
    public const PER_SECTION = 8;

    /** Picture pages and Ramadan pages: [url, name, words people search]. */
    private static function pages(): array
    {
        $out = [[route('ramadan.index'), 'Ramadan Calendar 2027', 'ramzan sehri iftar time timetable'], [route('ramadan.dua'), 'Sehri and Iftar Dua', 'roza ramadan ramzan'], [route('zakat'), 'Zakat Calculator', 'nisab gold silver']];
        $out = array_merge($out, \App\Content\KidsStories::searchPages());
        foreach (\App\Content\PictureSets::SETS as $slug => $s) {
            $out[] = [route('pictures.show', $slug), $s['name'], $s['title'].' '.$s['description']];
        }
        foreach (\App\Content\Ramadan::CITIES as $slug => $c) {
            $out[] = [route('ramadan.city', $slug), 'Ramadan Calendar '.$c['name'], $c['ur'].' sehri iftar time'];
        }

        return $out;
    }

    public function index(Request $request)
    {
        $q = mb_substr(trim((string) $request->query('q', '')), 0, 80);
        $results = array_fill_keys(['more', 'fun', 'quizzes', 'games', 'quotes', 'wishes', 'messages', 'names', 'urdu', 'wallpapers', 'aiTools', 'poems', 'duas', 'surahs', 'naats'], collect());

        if (mb_strlen($q) >= 2) {
            $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], $q).'%';
            $any = fn ($query, array $cols) => $query->where('status', 'published')
                ->where(fn ($w) => collect($cols)->each(fn ($c) => $w->orWhere($c, 'like', $like)))->take(self::PER_SECTION)->get();

            $results['fun'] = \App\Content\FunPages::search($q, self::PER_SECTION);
            $results['more'] = collect(self::pages())->filter(fn ($p) => str_contains(mb_strtolower($p[1].' '.$p[2]), mb_strtolower($q)))->take(self::PER_SECTION)->values();
            $results['quizzes'] = $any(Quiz::query(), ['title', 'intro']);
            $results['games'] = $any(Game::query(), ['title', 'slug']);
            $results['quotes'] = $any(Quote::query(), ['body', 'author']);
            $results['wishes'] = $any(BirthdayMessage::query(), ['body']);
            $results['messages'] = $any(Message::query(), ['title', 'body']);
            $results['names'] = $any(NameEntry::query(), ['name_en', 'meaning', 'name_ur']);
            $results['urdu'] = $any(UrduContent::query(), ['body']);
            $results['wallpapers'] = $any(Wallpaper::query(), ['title', 'category']);
            $results['aiTools'] = $any(AiTool::query(), ['title']);
            if (\Illuminate\Support\Facades\Schema::hasTable('poems')) {
                $results['poems'] = $any(\App\Models\Poem::query()->with('poet'), ['title', 'body']);
                $results['duas'] = $any(\App\Models\Dua::query(), ['title', 'translation_en', 'transliteration']);
            }
            if (\Illuminate\Support\Facades\Schema::hasTable('quran_surahs')) {
                $results['surahs'] = \App\Models\QuranSurah::where(fn ($w) => $w->where('name_en', 'like', $like)->orWhere('name_meaning', 'like', $like)->orWhere('name_ar', 'like', $like))
                    ->orderBy('number')->take(self::PER_SECTION)->get();
                $results['naats'] = $any(\App\Models\Naat::query(), ['title', 'title_ur', 'poet', 'reciter']);
            }
        }

        return view('search.index', ['q' => $q, 'results' => $results]);
    }
}
