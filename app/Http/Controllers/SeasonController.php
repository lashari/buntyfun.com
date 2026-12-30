<?php

namespace App\Http\Controllers;

use App\Content\PictureSets;
use App\Content\Ramadan;
use App\Models\Dua;
use Carbon\CarbonImmutable;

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
            self::todayFaq($city, $c['name']),
            self::jafriaFaq($city, $c['name']),
            ["What is the sehri time in {$c['name']} on the first day of Ramadan 2027?", "On {$first['date']->format('l j F Y')} sehri ends at {$first['sehri']} in {$c['name']}, when Fajr begins."],
            ["What is the first iftar time in {$c['name']}?", "Iftar on {$first['date']->format('j F')} is at {$first['iftar']}. By {$last['date']->format('j F')} it moves to {$last['iftar']}."],
            ["How long is the fast in {$c['name']} in Ramadan 2027?", 'About '.Ramadan::length($compare['first']).' on the first day and '.Ramadan::length($compare['last']).' on day 30, from the end of sehri to iftar.'],
        ])]);
    }

    public function sehriDua()
    {
        // The iftar dua, its translations and its grading come from the checked Duas section.
        return view('ramadan.dua', ['iftar' => Dua::where('slug', 'breaking-fast')->where('status', 'published')->first(), 'meta' => self::faq([
            ['Which dua do I read to keep a fast (roza rakhne ki dua)?', 'Many people say “Wa bi-sawmi ghadin nawaytu min shahri Ramadan”. We did not find it reported in hadith, so it is not required. Deciding in your heart to fast is the intention.'],
            ['Which dua do I read to open a fast (roza kholne ki dua)?', 'Break the fast, then say “Dhahabaz-zama\'u wabtallatil-\'uruqu wa thabatal-ajru in sha\' Allah” (Sunan Abi Dawud 2357).'],
            ['Is there a special dua for sehri?', 'No fixed words for the intention are reported from the Prophet ﷺ in the well-known hadith collections. The intention is made in the heart. The popular sentence is a way of saying it aloud.'],
            ['When should I say the iftar dua?', 'Break your fast first, with a date or water, and then say it. Its words describe the thirst as already gone.'],
        ])]);
    }

    public function zakat()
    {
        $start = CarbonImmutable::parse(Ramadan::START);
        $cz50 = $start->subDays(30);

        return view('ramadan.zakat', ['start' => $start, 'cz50' => $cz50, 'meta' => self::faq([
            ['How much is zakat?', 'Zakat on money, gold, silver and trade goods is 2.5%, which is one fortieth, once your wealth has reached the nisab and a lunar year has passed.'],
            ['What is the nisab in tola?', 'It is 7.5 tola of gold (87.48 g) or 52.5 tola of silver (612.36 g). Many scholars in Pakistan use the silver value for savings and mixed wealth.'],
            ['How much is the zakat on 1 tola of gold?', 'It is 2.5% of its value: 0.29 grams of gold, or its price in rupees divided by 40. If gold is the only thing you own that zakat is due on, zakat starts at 7.5 tola. If you also have cash, silver or goods to sell, many scholars in Pakistan add them together and use the silver nisab.'],
            ['Is zakat due on jewellery that I wear?', 'Hanafi scholars count gold and silver jewellery that is worn. Other schools often do not. Ask a scholar you trust.'],
            ['When does the bank deduct zakat in 2027?', 'On the first day of Ramadan, which is expected on '.$start->format('l j F Y').'. Banks take 2.5% from savings and profit and loss sharing accounts whose balance on that day is at or above the nisab the government announces. For Ramadan '.config('zakat.bank_nisab_year').' it was Rs '.number_format(config('zakat.bank_nisab')).'.'],
            ['How do I stop the bank from deducting zakat?', 'Give your bank a signed Zakat Declaration Form CZ-50, the original or a copy attested by a notary. Banks ask for it at least 30 days before the deduction date, so for Ramadan 2027 aim for '.$cz50->format('j F Y').' or earlier, and check the date with your branch. You still pay your zakat yourself.'],
            ['Is what I type here saved?', 'No. The sum is done on your own device.'],
        ])]);
    }

    /** @return array{0: string, 1: string} */
    private static function todayFaq(string $city, string $name): array
    {
        $today = CarbonImmutable::now('Asia/Karachi');
        [$s, $i] = Ramadan::timesOn($city, $today);

        return ["What is the sehri and iftar time today in $name?", "On {$today->format('l j F Y')} sehri ends at ".Ramadan::clock($s).' and iftar is at '.Ramadan::clock($i)." in $name."];
    }

    /** @return array{0: string, 1: string} */
    private static function jafriaFaq(string $city, string $name): array
    {
        $today = CarbonImmutable::now('Asia/Karachi');
        [$s, $i] = Ramadan::jafria($city, Ramadan::timesOn($city, $today));

        return ["What is the Fiqa Jafria sehri and iftar time today in $name?", "On {$today->format('l j F Y')} Fiqa Jafria sehri ends at ".Ramadan::clock($s).' and iftar is at '.Ramadan::clock($i)." in $name."];
    }

    private static function ramadanFaq(): array
    {
        return [
            self::todayFaq('karachi', 'Karachi'),
            self::todayFaq('lahore', 'Lahore'),
            self::jafriaFaq('karachi', 'Karachi'),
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
