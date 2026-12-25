<?php

namespace App\Content;

/**
 * Ready lists for /fun/tier-list-maker: slug => [name, title on the picture, ['emoji' => 'item|item']].
 * Shared links store item positions, so ADD new items at the END of a list and never reorder or delete (12-25-2026).
 */
class TierLists
{
    public const ALL = [
        'pakistani-food' => ['Pakistani food', 'My Pakistani food tier list', [
            ['🍚', 'Chicken biryani|Beef pulao|Daal chawal'], ['🍲', 'Nihari|Haleem|Chicken karahi|Paye|Korma|Saag|Kadhi pakora|Qeema|Aloo gosht|Halwa puri'],
            ['🍢', 'Seekh kebab|Chicken tikka|Chapli kebab|Sajji|Bihari kebab'], ['🫓', 'Aloo paratha|Tandoori naan|Bun kebab|Paratha roll'],
            ['🥟', 'Samosa|Pakora|Gol gappay|Dahi bhallay|Chana chaat|Fruit chaat'], ['🥤', 'Lassi|Sugarcane juice'], ['☕', 'Doodh patti chai|Kashmiri chai'],
        ]],
        'sweets' => ['Sweets and desserts', 'My sweets tier list', [
            ['🍮', 'Gulab jamun|Ras malai|Kheer|Firni|Shahi tukray|Sheer khurma|Zarda|Custard trifle'], ['🥮', 'Jalebi|Barfi|Ladoo|Sohan halwa|Gajar ka halwa|Cham cham|Patisa|Rasgulla|Petha'],
            ['🍨', 'Kulfi|Falooda|Rabri|Ice cream'], ['🍰', 'Brownie|Chocolate cake|Cheesecake|Doughnut|Cookies'],
        ]],
        'fast-food' => ['Fast food', 'My fast food tier list', [
            ['🍔', 'Beef burger|Chicken burger|Zinger burger|Club sandwich'], ['🍕', 'Pizza|Loaded nachos|Garlic bread'], ['🍟', 'French fries|Loaded fries|Curly fries|Onion rings'],
            ['🍗', 'Fried chicken|Chicken nuggets|Hot wings|Broast'], ['🌯', 'Shawarma|Burrito|Tacos|Hot dog'], ['🍜', 'Instant noodles|Chow mein|Pasta'], ['🥤', 'Milkshake|Iced coffee|Cola|Sundae'],
        ]],
        'pakistani-dramas' => ['Pakistani dramas', 'My Pakistani drama tier list', [
            ['📺', 'Humsafar|Zindagi Gulzar Hai|Meray Paas Tum Ho|Tere Bin|Parizaad|Udaari|Dastaan|Sadqay Tumhare|Diyar-e-Dil|Pyarey Afzal|Yaqeen Ka Safar|Suno Chanda|Ehd-e-Wafa|Khuda Aur Mohabbat|Kabhi Main Kabhi Tum|Ishq Murshid|Chupke Chupke|Sang-e-Mah|Kaisi Teri Khudgarzi|Alif|Ranjha Ranjha Kardi|Hum Tum|Sinf-e-Aahan|Mann Mayal|Baaghi|Meem Se Mohabbat|Bulbulay|Jama Taqseem|Case No. 9'],
            ['📼', 'Dhoop Kinare|Tanhaiyaan|Ankahi|Andhera Ujala|Dhuwan|Alpha Bravo Charlie|Ainak Wala Jin'],
        ]],
        'pakistan-cricketers' => ['Pakistan cricketers', 'My Pakistan cricket tier list', [
            ['🏏', 'Javed Miandad|Inzamam-ul-Haq|Saeed Anwar|Younis Khan|Misbah-ul-Haq|Hanif Mohammad|Zaheer Abbas|Mohammad Yousuf|Babar Azam|Fakhar Zaman|Saim Ayub'],
            ['🔥', 'Wasim Akram|Waqar Younis|Shoaib Akhtar|Abdul Qadir|Saqlain Mushtaq|Saeed Ajmal|Umar Gul|Shaheen Afridi|Naseem Shah|Haris Rauf'],
            ['⭐', 'Imran Khan|Shahid Afridi|Abdul Razzaq|Shoaib Malik|Shadab Khan'], ['🧤', 'Sarfaraz Ahmed|Mohammad Rizwan'],
        ]],
        'world-cricketers' => ['World cricketers', 'My world cricket tier list', [
            ['🇮🇳', 'Sachin Tendulkar|Virat Kohli|Rohit Sharma|MS Dhoni|Jasprit Bumrah'], ['🇵🇰', 'Wasim Akram|Imran Khan|Babar Azam|Shoaib Akhtar'], ['🇦🇺', 'Don Bradman|Shane Warne|Ricky Ponting|Glenn McGrath|Adam Gilchrist|Steve Smith|Pat Cummins'],
            ['🌴', 'Viv Richards|Brian Lara|Chris Gayle'], ['🇿🇦', 'Jacques Kallis|AB de Villiers|Dale Steyn'], ['🇱🇰', 'Muttiah Muralitharan|Kumar Sangakkara'],
            ['🏴󠁧󠁢󠁥󠁮󠁧󠁿', 'Joe Root|Ben Stokes|James Anderson'], ['🇳🇿', 'Kane Williamson'], ['🇧🇩', 'Shakib Al Hasan'], ['🇦🇫', 'Rashid Khan'],
        ]],
        'school-subjects' => ['School subjects', 'My school subjects tier list', [
            ['📐', 'Maths|Physics|Computer'], ['🧪', 'Chemistry|Biology'], ['📚', 'English|Urdu|Islamiat|Pakistan Studies|History|Geography|Economics'], ['🎨', 'Art|Games period|Free period|Break time|Home time'],
        ]],
        'blank' => ['Blank: my own list', 'My tier list', []],
    ];

    /** @return array<string, array{n: string, t: string, i: array<int, array{0: string, 1: string}>}> */
    public static function forPage(): array
    {
        return array_map(fn ($l) => ['n' => $l[0], 't' => $l[1],
            'i' => array_merge(...array_map(fn ($g) => array_map(fn ($x) => [$x, $g[0]], explode('|', $g[1])), $l[2]) ?: [[]])], self::ALL);
    }
}
