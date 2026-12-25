<?php

namespace App\Http\Controllers;

use App\Content\PictureSets;
use App\Content\Ramadan;
use App\Models\Dua;

/** Picture pages, the Ramadan calendar and the zakat calculator (12-22-2026). Text and data live in App\Content. */
class SeasonController extends Controller
{
    public function pictures()
    {
        return view('pictures.index');
    }

    public function pictureSet(string $set)
    {
        $s = PictureSets::SETS[$set] ?? abort(404);
        $items = collect(PictureSets::items($set))->groupBy(fn ($i) => $i[1]);

        return view('pictures.show', ['set' => $set, 's' => $s, 'groups' => $items]);
    }

    public function ramadan()
    {
        return view('ramadan.index', ['meta' => self::faq(self::ramadanFaq())]);
    }

    public function ramadanCity(string $city)
    {
        $c = Ramadan::CITIES[$city] ?? abort(404);
        $days = Ramadan::days($city);
        $first = $days[0];
        $last = end($days);

        $compare = Ramadan::compare($city);

        return view('ramadan.city', ['city' => $city, 'c' => $c, 'days' => $days, 'compare' => $compare, 'meta' => self::faq([
            ["What is the sehri time in {$c['name']} on the first day of Ramadan 2027?", "On {$first['date']->format('l j F Y')} sehri ends at {$first['sehri']} in {$c['name']}, when Fajr begins."],
            ["What is the first iftar time in {$c['name']}?", "Iftar on {$first['date']->format('j F')} is at {$first['iftar']}. By {$last['date']->format('j F')} it moves to {$last['iftar']}."],
            ["How long is the fast in {$c['name']} in Ramadan 2027?", 'About '.Ramadan::length($compare['first']).' on the first day and '.Ramadan::length($compare['last']).' on day 30, from the end of sehri to iftar.'],
        ])]);
    }

    public function sehriDua()
    {
        // The iftar dua, its translations and its grading come from the checked Duas section.
        return view('ramadan.dua', ['iftar' => Dua::where('slug', 'breaking-fast')->where('status', 'published')->first(), 'meta' => self::faq([
            ['Is there a special dua for sehri?', 'No fixed words for the intention are reported from the Prophet ﷺ in the well-known hadith collections. The intention is made in the heart. The popular sentence is a way of saying it aloud.'],
            ['When should I say the iftar dua?', 'Break your fast first, with a date or water, and then say it. Its words describe the thirst as already gone.'],
        ])]);
    }

    public function zakat()
    {
        return view('ramadan.zakat', ['meta' => self::faq([
            ['How much is zakat?', 'Zakat on money, gold, silver and trade goods is 2.5%, which is one fortieth, once your wealth has reached the nisab and a lunar year has passed.'],
            ['What is the nisab in tola?', 'It is 7.5 tola of gold (87.48 g) or 52.5 tola of silver (612.36 g). Many scholars in Pakistan use the silver value for savings and mixed wealth.'],
            ['Is zakat due on jewellery that I wear?', 'Hanafi scholars count gold and silver jewellery that is worn. Other schools often do not. Ask a scholar you trust.'],
            ['Is what I type here saved?', 'No. The sum is done on your own device.'],
        ])]);
    }

    private static function ramadanFaq(): array
    {
        return [
            ['When will Ramadan 2027 start in Pakistan?', 'It is expected on Monday 8 or Tuesday 9 February 2027. The Ruet-e-Hilal Committee announces the date after the moon is sighted.'],
            ['When is Eid ul-Fitr 2027 in Pakistan?', 'It is expected around Wednesday 10 March 2027, depending on the moon.'],
            ['How are the sehri and iftar times worked out?', 'Sehri ends when Fajr begins, calculated with the sun 18 degrees below the horizon, the method of the University of Islamic Sciences, Karachi. Iftar is at sunset. Your mosque may add a minute or more to be careful.'],
        ];
    }

    /** The layout prints FAQ text and FAQPage schema from a content_meta-like object. */
    private static function faq(array $rows): object
    {
        return (object) ['seo_title' => null, 'seo_description' => null, 'og_image' => null, 'noindex' => false,
            'faq' => array_map(fn ($f) => ['q' => $f[0], 'a' => $f[1]], $rows)];
    }
}
