<?php

namespace App\Content;

/** What each AI Fun Studio tool expects and returns; keys are ai_tools.slug. */
class AiToolGuides
{
    public const ALL = [
        'joke-generator' => [
            'input' => 'A topic, such as "Monday mornings", "cricket", "my cat" or "exams".',
            'examples' => ['load-shedding', 'online meetings', 'my little brother'],
            'output' => 'One short, clean joke about your topic, suitable for family chats.',
            'uses' => ['Breaking the ice in a group chat', 'A light opener for a presentation', 'Something to send a friend who is having a long day'],
        ],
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
        'birthday-message-generator' => [
            'input' => 'Who it is for and one detail, e.g. "my dad, loves gardening, turning 60".',
            'examples' => ['best friend from university', 'my colleague Hina who always brings cake', 'my 10-year-old son who loves dinosaurs'],
            'output' => 'A personalised birthday message built around the detail you gave.',
            'uses' => ['When none of our ready-made wishes fits', 'A first draft you then edit in your own words'],
            'note' => 'Browse our hand-picked birthday wishes too; they are grouped by relationship with tips.',
        ],
        'pickup-line-generator' => [
            'input' => 'A theme, e.g. "maths", "coffee", "space" or "cricket".',
            'examples' => ['chemistry', 'books', 'biryani'],
            'output' => 'One cheesy, clean pickup line on your theme, meant to make someone laugh.',
            'uses' => ['A joke for a friend', 'Fun for a themed party or card'],
            'note' => 'These are jokes, not dating advice. Keep it respectful.',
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
        'greeting-generator' => [
            'input' => 'The occasion and the person, e.g. "Eid, my neighbours" or "new baby, cousin".',
            'examples' => ['Jummah Mubarak to family group', 'congratulations on a new job', 'get well soon to my teacher'],
            'output' => 'A warm greeting message for the occasion.',
            'uses' => ['Eid, Ramadan and festival greetings', 'Congratulations and get-well messages'],
        ],
    ];

    /**
     * Tips for a better result, common questions and the site's own hand-written pages on the same theme
     * (12-10-2026: AI Fun pages had ~70 unique words; this is what a visitor actually needs before typing).
     */
    public const MORE = [
        'joke-generator' => [
            'tips' => [
                'Name one clear subject, such as "traffic in Lahore", rather than a whole sentence. The joke stays sharper.',
                'Say who will read it ("for my office group", "for kids") so the humour suits that crowd.',
                'Press Generate two or three times and keep the best one. Every press writes a new joke.',
            ],
            'faq' => [
                ['Are the jokes safe to share with family?', 'The tool is told to write clean jokes with no swearing and nothing about religion, race or other groups. It is still an AI, so read the joke before you forward it.'],
                ['Can it write jokes in Urdu?', 'Type your topic in Urdu, or add "in Urdu", and it usually answers in Urdu. Wordplay works best in the language you type in.'],
                ['Why did I get a similar joke twice?', 'A one-word topic gives the model little to work with. Add a detail such as a place, a person or a situation to get something fresh.'],
            ],
            'related' => [['Daily riddle and brain teaser', '/daily'], ['Free quizzes with answers', '/quizzes'], ['Friendship messages', '/friendship-messages']],
        ],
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
        'birthday-message-generator' => [
            'tips' => [
                'Include one true detail: a shared memory, a hobby or the age they are turning. That is what makes a message feel written for them.',
                'Say the relationship (mother, colleague, best friend) so the tone is right: warm for family, lighter for friends.',
                'Treat the result as a first draft. Change a word or two so it sounds like you.',
            ],
            'faq' => [
                ['Can it write a birthday message in Urdu?', 'Yes. Type the details in Urdu or add "in Urdu". We also have hand-written Urdu birthday wishes ready to copy.'],
                ['How long is the message?', 'Usually two to four sentences, short enough for a card, WhatsApp or a social post.'],
                ['Should I add a dua?', 'Many families like one. Add "with a dua" to your details, or end the message with your own.'],
            ],
            'related' => [['Birthday wishes by relationship', '/birthday-wishes'], ['Urdu birthday wishes', '/birthday-wishes/urdu'], ['Anniversary wishes', '/anniversary-wishes']],
        ],
        'pickup-line-generator' => [
            'tips' => [
                'Pick a theme the other person loves (books, cricket, coding) so the line becomes an inside joke.',
                'The cheesier the better: these work as a laugh, not as a serious approach.',
                'Use them on cards, themed parties or between friends who know it is a joke.',
            ],
            'faq' => [
                ['Are the lines clean?', 'Yes, the tool is told to keep them light and respectful with nothing explicit.'],
                ['Will these work on a date?', 'They are meant to make people laugh. Real conversation and respect matter far more than any line.'],
                ['Can I make one for a science class?', 'Yes. Themes like chemistry, physics or maths give classic nerdy puns that students enjoy.'],
            ],
            'related' => [['Joke generator', '/ai-fun/joke-generator'], ['Anniversary wishes', '/anniversary-wishes'], ['Free quizzes', '/quizzes']],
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
        'greeting-generator' => [
            'tips' => [
                'Name the occasion and the person ("Eid, my teacher") so the greeting fits both.',
                'Say the style you want (formal for a boss, warm for family, short for a group chat).',
                'For religious occasions, add the dua or phrase your family uses, such as "Eid Mubarak, Taqabbal Allahu minna wa minkum".',
            ],
            'faq' => [
                ['Which occasions does it handle?', 'Any: Eid, Ramadan, Jummah, weddings, a new baby, a new job, exams, get well soon, new year and more.'],
                ['Can it write in Urdu?', 'Yes. Write your request in Urdu or add "in Urdu".'],
                ['Is there a ready-made list instead?', 'Yes. Our message pages have hand-picked greetings for Eid, good morning, thank you, get well and more.'],
            ],
            'related' => [['Eid Mubarak messages', '/eid-mubarak-messages'], ['New Year wishes 2027', '/new-year-wishes'], ['Get well soon messages', '/get-well-soon-messages']],
        ],
    ];

    /**
     * Hand-written ready-made results (12-10-2026): the tools Google shows most had no finished text on the page,
     * so a visitor who cannot or will not generate still gets something to copy.
     */
    public const SAMPLES = [
        'pickup-line-generator' => [
            'Are you a cup of chai? Because you make every rainy day better.',
            'Are you made of copper and tellurium? Because you are Cu-Te.',
            'If you were a vegetable, you would be a cute-cumber.',
            'Are you a library book? Because I keep checking you out.',
            'Is your name Wi-Fi? Because I am feeling a strong connection.',
            'You must be a plate of biryani, because nobody can say no to you.',
            'Are you a cricket ball? Because you just bowled me over.',
            'If you were a triangle, you would be acute one.',
            'Are you a parking ticket? Because you have "fine" written all over you.',
            'You must be the square root of -1, because you cannot be real.',
        ],
        'joke-generator' => [
            'Why did the student eat his homework? Because the teacher said it was a piece of cake.',
            'I told my phone I needed a break. Now it only opens the calculator.',
            'Why did the cricket ball go to school? It wanted to be a little more bowl-d.',
            'My alarm clock and I have a deal: it rings, I ignore it, we both pretend it worked.',
            'Why are fish so smart? They live in schools.',
            'Load-shedding taught me one thing: the fridge light was my best friend.',
            'Why did the computer go to the doctor? It had a virus and too many tabs open.',
            'I tried to start a diet, but the samosas started a protest.',
            'What do you call a sleeping bull? A bulldozer.',
            'Why did the math book look sad? It had too many problems.',
        ],
        'greeting-generator' => [
            'Eid Mubarak! May Allah accept your fasts and prayers and fill your home with peace and happiness.',
            'Jummah Mubarak to everyone in the family. May this blessed day bring you ease and many answered duas.',
            'Congratulations on your new job! You worked hard for this, and it shows. Wishing you a great first week.',
            'Get well soon. We miss your smile and your stories. Rest, recover and come back stronger.',
            'Congratulations on your baby! May your little one grow up healthy, happy and surrounded by love.',
            'Happy New Year! Thank you for being part of my last year. Here is to more laughter in the next one.',
            'Ramadan Mubarak! May this month bring you closeness to Allah, patience and a heart full of gratitude.',
            'Best of luck in your exams. You have prepared well; stay calm, read every question twice and trust yourself.',
            'Congratulations on your wedding! May your life together be full of kindness, barakah and good laughs.',
            'Thank you for everything you did for us. Your help meant more than words can say.',
        ],
        'birthday-message-generator' => [
            'Happy birthday, Abbu! Thank you for every early morning, every school run and every "I am proud of you".',
            'Happy birthday to my best friend: the one who knows all my secrets and still picks up my calls.',
            'Happy birthday, Ammi! Your duas are the reason good things keep finding me.',
            'Wishing you a birthday as sweet as the cake you always bring to the office. Happy birthday!',
            'Happy birthday, little dinosaur expert! May your year be roar-some and full of adventures.',
            'Another year older, still not wiser about bedtime. Happy birthday, troublemaker!',
            'Happy birthday to my brother, my first teammate and still my favourite opponent.',
            'Happy birthday! May this year bring you good health, open doors and a reason to smile every day.',
            'Happy 60th! Sixty years of wisdom, kindness and the best stories. Here is to many more.',
            'Happy birthday to the friend who turns every ordinary day into a memory. Stay just as you are.',
        ],
    ];

    public static function for(string $slug): ?array
    {
        return isset(self::ALL[$slug]) ? self::ALL[$slug] + (self::MORE[$slug] ?? []) + ['samples' => self::SAMPLES[$slug] ?? []] : null;
    }
}
