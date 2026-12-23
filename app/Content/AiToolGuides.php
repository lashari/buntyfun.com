<?php

namespace App\Content;

/** What each AI Fun Studio tool expects and returns; keys are ai_tools.slug. Tools with a full page of their own are in AiToolPages. */
class AiToolGuides
{
    public const ALL = [
        'roast-generator' => [
            'input' => 'A first name plus one or two harmless habits, e.g. "Ahmed, always late, loves biryani".',
            'examples' => ['Sara, never replies on time', 'my friend who checks the fridge every 5 minutes'],
            'output' => 'A two-to-three sentence friendly roast. The tool is instructed to keep it affectionate, with no slurs and nothing targeting religion, ethnicity or other protected traits.',
            'uses' => ['Birthday banter between close friends', 'A playful caption for a group photo'],
            'note' => 'Only roast people who will laugh with you. Do not use it for real people you do not know.',
        ],
        'nickname-generator' => [
            'input' => 'A name, a trait or a hobby, e.g. "Zainab, loves painting".',
            'examples' => ['Bilal, football', 'my sister who sings all the time', 'gamer'],
            'output' => 'Five short, clean nickname ideas, one per line.',
            'uses' => ['Gaming usernames', 'Pet names for friends', 'Team names'],
        ],
        'caption-generator' => [
            'input' => 'Describe the photo or moment, e.g. "sunset at the beach with friends".',
            'examples' => ['first day at a new job', 'chai on a rainy evening', 'graduation selfie'],
            'output' => 'A short, witty caption you can paste under a photo.',
            'uses' => ['Instagram and Facebook posts', 'WhatsApp status', 'Photo albums'],
        ],
        'story-generator' => [
            'input' => 'A few words or a character, e.g. "a goat who wants to be a pilot".',
            'examples' => ['a robot that is scared of the dark', 'the last samosa at a wedding', 'a cat elected mayor'],
            'output' => 'A family-friendly micro-story of under 100 words.',
            'uses' => ['Bedtime stories', 'Writing prompts', 'A laugh with friends'],
        ],
        'challenge-generator' => [
            'input' => 'A setting or mood, e.g. "at home", "with friends", "5 minutes".',
            'examples' => ['rainy day indoors', 'office lunch break', 'road trip'],
            'output' => 'One fun, safe challenge you can try today.',
            'uses' => ['Party games', 'Beating boredom', 'Friendly family competitions'],
            'note' => 'Challenges are meant to be safe; skip anything that does not feel right for you.',
        ],
        'bio-generator' => [
            'input' => 'A few facts about you, e.g. "teacher, loves travel and chai, Lahore".',
            'examples' => ['student, coder, cricket fan', 'baker, mother of two, Karachi'],
            'output' => 'A short, punchy bio for Instagram, TikTok, X or LinkedIn (edit the tone for work profiles).',
            'uses' => ['Refreshing a social profile', 'A short "about me" line'],
            'note' => 'Only include details you are happy to make public.',
        ],
    ];

    /**
     * Tips for a better result, common questions and the site's own hand-written pages on the same theme
     * (12-10-2026: AI Fun pages had ~70 unique words; this is what a visitor actually needs before typing).
     */
    public const MORE = [
        'roast-generator' => [
            'tips' => [
                'Give one or two harmless, well-known habits ("always late", "steals fries"). Habits make funnier roasts than looks.',
                'Use a first name or a nickname only. Never type a full name, workplace or anything private.',
                'If the result feels too sharp for your friend, press Generate again; each version is different.',
            ],
            'faq' => [
                ['What will the tool refuse to write?', 'It is told to stay affectionate and to avoid appearance, religion, ethnicity, disability and other sensitive traits. Requests aimed at hurting someone are blocked.'],
                ['Is it okay to post a roast publicly?', 'Only if the person would laugh at it too. A roast that works in a private chat between friends can feel unkind on a public post.'],
                ['Can I roast myself?', 'Yes. Type your own habits ("me, 40 open browser tabs") for a self-roast to use as a caption or a bio line.'],
            ],
            'related' => [['Funny birthday wishes', '/birthday-wishes'], ['Friendship messages', '/friendship-messages'], ['Caption generator', '/ai-fun/caption-generator']],
        ],
        'nickname-generator' => [
            'tips' => [
                'Mix a name with a trait or hobby ("Ayesha, chess") for nicknames that feel personal.',
                'Add the use ("for a gaming tag", "for a cricket team") to get the right length and style.',
                'Check a gaming or social username is free on that platform before you settle on it.',
            ],
            'faq' => [
                ['How many ideas do I get?', 'Five short nicknames, one per line. Generate again for five more.'],
                ['Can I use these as usernames?', 'Yes, they are yours to use. Some may already be taken on a given site, and very short ones usually are.'],
                ['Are the nicknames kind?', 'The tool is asked for friendly, clean nicknames. If one could be read as teasing, skip it, especially for children.'],
            ],
            'related' => [['Islamic baby names with meanings', '/islamic-names'], ['Bio generator', '/ai-fun/bio-generator'], ['Free browser games', '/games']],
        ],
        'caption-generator' => [
            'tips' => [
                'Describe what is in the photo and the mood: "rainy rooftop, chai, quiet evening" beats "nice pic".',
                'Say where it will go (Instagram, WhatsApp status, LinkedIn) so the tone and length fit.',
                'Add a short hashtag or emoji yourself afterwards; the caption stays cleaner without a pile of tags.',
            ],
            'faq' => [
                ['Does the tool see my photo?', 'No. It only reads the words you type. Describe the picture in a few words.'],
                ['Can I get a caption in Urdu or Roman Urdu?', 'Yes. Write your description in that language or add "in Roman Urdu".'],
                ['Is a quote a better caption?', 'Sometimes. For a thoughtful photo, a short line from a real author can work better; browse our quotes by topic.'],
            ],
            'related' => [['Quotes by topic', '/quotes'], ['Motivational quotes', '/motivational-quotes'], ['HD wallpapers', '/wallpapers']],
        ],
        'story-generator' => [
            'tips' => [
                'Give a character and a problem ("a shy lion who cannot roar"). A problem gives the story a shape.',
                'Add the reader\'s age ("for a 6-year-old") for simpler words and a gentle ending.',
                'Ask for a lesson ("about sharing") if you want a moral at the end.',
            ],
            'faq' => [
                ['How long are the stories?', 'Micro-stories of under 100 words, about one minute to read aloud.'],
                ['Are they suitable for children?', 'The tool is told to keep stories family-friendly. Read it first if it is for a young child, as with any AI text.'],
                ['Can I use a story in class or on my blog?', 'Yes, but say it was written with AI help, and edit it so it is in your own voice.'],
            ],
            'related' => [['Games for kids', '/games?for=kids'], ['Naats for children', '/naats/c/kids'], ['Daily brain challenge', '/daily']],
        ],
        'challenge-generator' => [
            'tips' => [
                'Say where you are and with whom ("at home with cousins", "office, 10 minutes").',
                'Add "no equipment" or "quiet" if you cannot make noise or mess.',
                'Turn it into a contest: take turns, keep score, the loser makes chai.',
            ],
            'faq' => [
                ['Are the challenges safe?', 'They are meant to be: no food dares, heights, fire or anything risky. Skip any challenge that does not feel right.'],
                ['Can kids do them?', 'Most are fine for families. Add "for kids" to your input and an adult should still read it first.'],
                ['What if we finish quickly?', 'Press Generate again, or move on to one of our free games or quizzes.'],
            ],
            'related' => [['Free browser games', '/games'], ['Quizzes with explained answers', '/quizzes'], ['Daily riddle', '/daily']],
        ],
        'bio-generator' => [
            'tips' => [
                'List three things: what you do, what you love and one fun fact. Bios with a detail people remember get more follows.',
                'Say the platform. LinkedIn wants clear and professional; Instagram can be playful.',
                'Keep the city general and leave out phone numbers, school names and anything private.',
            ],
            'faq' => [
                ['How long is the bio?', 'One or two short lines, sized for Instagram, TikTok or X. Trim further for tight limits.'],
                ['Can I get a professional bio?', 'Yes. Add "for LinkedIn" or "professional" and it writes in a more formal tone.'],
                ['Can I add emoji?', 'Add "with emoji" to your input, or put your own in afterwards.'],
            ],
            'related' => [['Nickname generator', '/ai-fun/nickname-generator'], ['Caption generator', '/ai-fun/caption-generator'], ['Quotes by topic', '/quotes']],
        ],
    ];

    public static function for(string $slug): ?array
    {
        return isset(self::ALL[$slug]) ? self::ALL[$slug] + (self::MORE[$slug] ?? []) : null;
    }
}
