<?php

namespace App\Http\Controllers;

use App\Content\KidsStories;
use App\Content\KidsStoriesData;

/** Kids stories hub + story pages. The language comes from the route name (kids-stories.ur.*). */
class KidsStoryController extends Controller
{
    private function lang(): string
    {
        return request()->routeIs('kids-stories.ur.*') ? 'ur' : 'en';
    }

    public function index()
    {
        $lang = $this->lang();
        $stories = KidsStories::live($lang);
        abort_unless($stories, 404);

        return view('kids-stories.index', ['lang' => $lang, 'stories' => $stories]);
    }

    public function show(string $story)
    {
        $lang = $this->lang();
        abort_unless(isset(KidsStoriesData::STORIES[$story]) && KidsStories::isLive($story, $lang), 404);

        return view('kids-stories.show', ['lang' => $lang, 'slug' => $story, 's' => KidsStoriesData::STORIES[$story][$lang] + ['parts' => KidsStories::parts($story, $lang)],
            'more' => KidsStories::more($story, $lang)]);
    }
}
