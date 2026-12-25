<?php

namespace App\Content;

/**
 * Coloring pages (/fun/coloring-pages, /fun/ramadan-coloring-pages, /fun/urdu-alphabet-coloring).
 * Own drawings: tools/coloring/draw.py writes public/images/coloring/{slug}.svg.
 */
class ColoringPages
{
    /** set => [heading, slug => name] */
    public const SETS = [
        'ramadan' => ['Ramadan and Eid', [
            'lantern' => 'Ramadan lantern', 'mosque' => 'Mosque at night', 'moon-and-stars' => 'Moon and stars', 'iftar-table' => 'Iftar table',
            'prayer-rug' => 'Prayer rug', 'mehndi-hand' => 'Mehndi hand', 'eid-gifts' => 'Eid gifts and balloons', 'eid-sheep' => 'Eid sheep',
        ]],
        'pakistan' => ['Pakistan', [
            'truck-art' => 'Truck art truck', 'rickshaw' => 'Rickshaw', 'peacock' => 'Peacock', 'mangoes' => 'Basket of mangoes', 'kites' => 'Kites over the city', 'minar-e-pakistan' => 'Minar-e-Pakistan',
        ]],
        'fun' => ['Animals and space', [
            'cat' => 'Cat', 'butterfly' => 'Butterfly', 'fish' => 'Fish', 'owl' => 'Owl', 'turtle' => 'Turtle', 'rocket' => 'Rocket',
        ]],
        'patterns' => ['Patterns for older children', ['flower-mandala' => 'Flower mandala', 'star-tiles' => 'Star tiles']],
    ];

    /** letter, a word with it, the word in English letters, its meaning. The order sets the file number, so add only at the end. */
    public const LETTERS = [
        ['آ', 'آم', 'aam', 'mango'], ['ا', 'انار', 'anaar', 'pomegranate'], ['ب', 'بلی', 'billi', 'cat'], ['پ', 'پنکھا', 'pankha', 'fan'], ['ت', 'تتلی', 'titli', 'butterfly'],
        ['ٹ', 'ٹماٹر', 'tamatar', 'tomato'], ['ث', 'ثمر', 'samar', 'fruit'], ['ج', 'جہاز', 'jahaaz', 'ship'], ['چ', 'چاند', 'chaand', 'moon'], ['ح', 'حلوہ', 'halwa', 'halwa'],
        ['خ', 'خرگوش', 'khargosh', 'rabbit'], ['د', 'درخت', 'darakht', 'tree'], ['ڈ', 'ڈبہ', 'dabba', 'box'], ['ذ', 'ذخیرہ', 'zakheera', 'store'], ['ر', 'ریل', 'rail', 'train'],
        ['ڑ', 'پہاڑ', 'pahaar', 'mountain'], ['ز', 'زرافہ', 'zarafa', 'giraffe'], ['ژ', 'ژالہ', 'zhaala', 'hail'], ['س', 'سیب', 'saib', 'apple'], ['ش', 'شیر', 'sher', 'lion'],
        ['ص', 'صابن', 'saabun', 'soap'], ['ض', 'ضعیف', 'zaeef', 'old, weak'], ['ط', 'طوطا', 'tota', 'parrot'], ['ظ', 'ظروف', 'zuroof', 'dishes'], ['ع', 'عینک', 'ainak', 'glasses'],
        ['غ', 'غبارہ', 'ghubara', 'balloon'], ['ف', 'فوارہ', 'fawwara', 'fountain'], ['ق', 'قلم', 'qalam', 'pen'], ['ک', 'کتاب', 'kitaab', 'book'], ['گ', 'گلاب', 'gulaab', 'rose'],
        ['ل', 'لومڑی', 'lomri', 'fox'], ['م', 'مور', 'mor', 'peacock'], ['ن', 'ناریل', 'naariyal', 'coconut'], ['و', 'ورق', 'waraq', 'page'], ['ہ', 'ہاتھی', 'haathi', 'elephant'],
        ['ھ', 'گھر', 'ghar', 'house'], ['ی', 'یکہ', 'yakka', 'horse cart'], ['ے', 'چائے', 'chaaye', 'tea'],
    ];

    /** @return array<string, array{0: string, 1: array<string, string>}> the sets a page shows, first one open */
    public static function for(array $sets): array
    {
        return collect($sets)->mapWithKeys(fn ($s) => [$s => $s === 'letters'
            ? ['Urdu letters', collect(self::LETTERS)->mapWithKeys(fn ($l, $i) => [sprintf('urdu-letter-%02d', $i + 1) => "{$l[0]} {$l[1]}"])->all()]
            : self::SETS[$s]])->all();
    }
}
