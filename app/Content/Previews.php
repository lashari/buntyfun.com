<?php

namespace App\Content;

use Illuminate\Support\Str;

/**
 * Link preview picture (og:image) per page, for pages that do not set their own. Files: public/images/og/{name}.jpg, 1200x630.
 * Drawn by ~/Desktop/BuntyFun/picture-maker/3d/og.mjs. A key ending in * matches every page below it.
 */
class Previews
{
    public const PAGES = [
        '/' => 'home', 'games' => 'games', 'games/*' => 'games', 'fun' => 'fun', 'pictures' => 'pictures',
        'fun/birthday-cake-with-name' => 'cake', 'fun/urdu-word-game' => 'urdu-word',
        'fun/jumma-mubarak-messages' => 'jumma', 'fun/shab-e-barat-messages' => 'shab-e-barat', 'fun/shab-e-meraj' => 'shab-e-meraj',
        'fun/name-dp-maker' => 'name-dp', 'fun/urdu-paheliyan' => 'paheliyan', 'fun/*' => 'fun',
        'zakat-calculator' => 'zakat', 'birthday-wishes' => 'birthday', 'birthday-wishes/*' => 'birthday',
        'good-morning-messages' => 'good-morning', 'islamic-names' => 'names', 'islamic-names/*' => 'names',
        'wallpapers' => 'wallpapers', 'quotes' => 'quotes', 'quotes/*' => 'quotes', 'quizzes' => 'quizzes', 'quizzes/*' => 'quizzes',
        'duas' => 'duas', 'duas/*' => 'duas',
    ];

    public static function url(string $path): ?string
    {
        foreach (self::PAGES as $page => $name) {
            if (Str::is($page, $path)) {
                return asset("images/og/$name.jpg");
            }
        }

        return null;
    }
}
