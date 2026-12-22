<?php

namespace App\Content;

/**
 * The /fun section (12-22-2026): party games, small tools and reading lists people search for.
 * type: tool = own partial in fun/tools/{partial}; party = random card + full list; pair = two-option card; list = reading page.
 * Adding a page = one entry here (+ text in FunLists); menu, hub, sitemap and search pick it up.
 */
class FunPages
{
    public const GROUPS = [
        'make' => ['Make and share', 'Cards, wallpapers and text you can send right away.'],
        'party' => ['Party games', 'One phone is enough. Good for friends, family nights and long drives.'],
        'tools' => ['Quick fun tools', 'Small things that take ten seconds.'],
        'read' => ['Read, laugh and share', 'Riddles, jokes, facts and lines to copy.'],
    ];

    public const PAGES = [
        'new-year-card-maker' => [
            'group' => 'make', 'type' => 'tool', 'partial' => 'card', 'emoji' => '🎆', 'name' => 'New Year Card Maker', 'sub' => 'Add a name, download the picture',
            'h1' => 'Happy New Year 2027 Card Maker',
            'title' => 'Happy New Year 2027 Card Maker: Free Images with Name | BuntyFun',
            'description' => 'Make a free Happy New Year 2027 image with your name. Pick a design, write a wish in English or Urdu, then download or share on WhatsApp.',
            'intro' => 'Most New Year pictures in family groups are the same five forwards. Put a real name on yours instead. Choose a design, type who it is for, and download a clear picture for WhatsApp, Instagram or your phone screen. Everything is drawn on your own device: your names and messages are never uploaded.',
            'config' => ['occasion' => 'new-year', 'mode' => 'card'],
            'tips' => ['Use "Status" size for WhatsApp status and Instagram stories, and "Square" for chats and posts.', 'Short wishes look best. If the text gets small, cut a sentence.', 'Making one for each person takes a few seconds: change only the name and download again.'],
            'faq' => [['Is the New Year card maker free?', 'Yes. There is no sign-up and no limit on how many cards you make.'], ['Can I write in Urdu?', 'Yes. Type or paste Urdu in the message box and the card uses a Nastaliq font.'], ['Are my names saved on the site?', 'No. The picture is drawn in your browser and nothing you type is sent to us.']],
            'links' => [['New Year wishes to copy', '/new-year-wishes'], ['New Year countdown', '/fun/new-year-countdown'], ['Wallpaper maker', '/fun/wallpaper-maker']],
        ],
        'greeting-card-maker' => [
            'group' => 'make', 'type' => 'tool', 'partial' => 'card', 'emoji' => '💌', 'name' => 'Greeting Card Maker', 'sub' => 'Birthday, Eid, thank you and more',
            'h1' => 'Greeting Card Maker',
            'title' => 'Free Greeting Card Maker with Name: Birthday, Eid & More | BuntyFun',
            'description' => 'Create a birthday, Eid, Jumma, anniversary or thank you card with a name on it. Free, no sign-up, download as a picture or share on WhatsApp.',
            'intro' => 'Pick an occasion and the card fills itself with a matching design and a first line. Change the words, add the name of the person and who it is from, then save it as a picture. It works on a phone, and nothing you type leaves your device.',
            'config' => ['occasion' => 'birthday', 'mode' => 'card'],
            'tips' => ['Add one detail only you would know. It matters more than a long message.', 'For elders, a simple design with a short dua usually lands better than a joke.', 'Landscape size fits emails and Facebook posts.'],
            'faq' => [['Which occasions are included?', 'Birthday, New Year, Eid, Ramadan, Jumma, anniversary, thank you, good morning and get well soon.'], ['What picture size do I get?', 'Square 1080×1080, status 1080×1920 or landscape 1920×1080, saved as PNG.']],
            'links' => [['Birthday wishes', '/birthday-wishes'], ['Eid Mubarak messages', '/eid-mubarak-messages'], ['Thank you messages', '/thank-you-messages']],
        ],
        'wallpaper-maker' => [
            'group' => 'make', 'type' => 'tool', 'partial' => 'card', 'emoji' => '🖼️', 'name' => 'Wallpaper Maker', 'sub' => 'Aesthetic phone and PC wallpapers',
            'h1' => 'Aesthetic Wallpaper Maker',
            'title' => 'Free Phone Wallpaper Maker: Aesthetic Name & Quote | BuntyFun',
            'description' => 'Make an aesthetic wallpaper for your phone or laptop. Choose colours and a pattern, add your name or a quote, and download it free in full size.',
            'intro' => 'Make a wallpaper nobody else has. Pick a design, press Shuffle for a new pattern, and add your name, a word or a short quote, or leave it empty for a clean background. Phone and desktop sizes are ready to set as they download.',
            'config' => ['occasion' => 'plain', 'mode' => 'wallpaper'],
            'tips' => ['Keep the text short: lock screens show a clock near the top and buttons near the bottom.', 'Dark designs use a little less battery on OLED phones.', 'Shuffle redraws the pattern in the same colours, so try it a few times.'],
            'faq' => [['What size are the wallpapers?', 'Phone wallpapers are 1080×1920 pixels and desktop wallpapers are 1920×1080 pixels.'], ['Can I use them anywhere?', 'Yes, the picture you make is yours to use.']],
            'links' => [['Free photo wallpapers', '/wallpapers'], ['Phone wallpapers', '/wallpapers/c/mobile'], ['Fancy text generator', '/fun/fancy-text-generator']],
        ],
        'fancy-text-generator' => [
            'group' => 'make', 'type' => 'tool', 'partial' => 'fancy', 'emoji' => '✒️', 'name' => 'Fancy Text Generator', 'sub' => 'Stylish names, copy and paste',
            'h1' => 'Fancy Text Generator',
            'title' => 'Fancy Text Generator: Stylish Name, Copy & Paste | BuntyFun',
            'description' => 'Turn your name into stylish text for Instagram bio, WhatsApp, TikTok, Free Fire and PUBG. Over 20 styles, one tap to copy.',
            'intro' => 'Type a name or a line and get it in more than twenty styles. Tap any row to copy it, then paste it into an Instagram bio, a WhatsApp status, a game nickname or a channel name. These are real text characters, not pictures, so they paste almost anywhere.',
            'tips' => ['Games often limit nickname length, and some symbols count as two characters.', 'Screen readers struggle with fancy letters, so keep important information in normal text.', 'If a style shows empty boxes, that phone does not have the character. Pick another row.'],
            'faq' => [['Does it work for Urdu names?', 'The letter styles only exist for English letters and numbers. The decorated styles with symbols work with Urdu too.'], ['Why does a game reject my stylish name?', 'Some games block certain symbols. Try the bold, small caps or wide style, which are accepted more often.']],
            'links' => [['Instagram captions', '/fun/instagram-captions'], ['AI nickname generator', '/ai-fun/nickname-generator'], ['AI bio generator', '/ai-fun/bio-generator']],
        ],
        'truth-or-dare' => [
            'group' => 'party', 'type' => 'party', 'emoji' => '🎭', 'name' => 'Truth or Dare', 'sub' => 'Questions and dares, no app',
            'h1' => 'Truth or Dare Questions',
            'title' => 'Truth or Dare Questions for Friends, Family & Couples | BuntyFun',
            'description' => 'Play truth or dare online: clean questions and funny dares for friends, kids and couples. Tap for a random card, no app or sign-up.',
            'intro' => 'Pass one phone around, choose Truth or Dare, and tap for a card. Every question here is clean, so you can play with cousins, classmates or parents in the room. A card will not repeat until you have seen the whole set.',
            'decks' => ['Truth' => FunLists::TRUTH, 'Dare' => FunLists::DARE],
            'tips' => ['Agree on one skip per player before you start.', 'Stop a dare if it is unsafe or makes somebody unhappy. The game is meant to be fun for everyone.', 'No bottle to spin? Use our wheel to pick the next player.'],
            'faq' => [['How do you play truth or dare?', 'Players take turns. On your turn you pick truth and answer a question honestly, or pick dare and do a small challenge.'], ['How many people do you need?', 'Two is enough, but four to eight players works best.']],
            'links' => [['Spin the wheel', '/fun/spin-the-wheel'], ['Never have I ever', '/fun/never-have-i-ever'], ['Would you rather', '/fun/would-you-rather']],
        ],
        'would-you-rather' => [
            'group' => 'party', 'type' => 'pair', 'emoji' => '🤔', 'name' => 'Would You Rather', 'sub' => 'Funny, hard and for kids',
            'h1' => 'Would You Rather Questions',
            'title' => 'Would You Rather Questions: Funny, Hard & for Kids | BuntyFun',
            'description' => 'Would you rather questions for kids, friends, couples and work. Tap your answer, get the next one, or send a question on WhatsApp.',
            'intro' => 'Two options, no escape. Read the question aloud, let everyone answer, then ask why. That is where the fun is. Tap an answer for the next question, or send one to a friend and see what they pick.',
            'decks' => ['Would you rather' => FunLists::WOULD_YOU_RATHER], 'lead' => 'Would you rather',
            'tips' => ['Make everyone explain their choice in one sentence.', '"Both" and "neither" are not allowed.', 'For a class or meeting, let people move to the left or right side of the room to answer.'],
            'faq' => [['Are these questions safe for kids?', 'Yes. The "For kids" set is written for children, and nothing on the page is adult.']],
            'links' => [['This or that', '/fun/this-or-that'], ['Truth or dare', '/fun/truth-or-dare'], ['All quizzes', '/quizzes']],
        ],
        'never-have-i-ever' => [
            'group' => 'party', 'type' => 'party', 'emoji' => '🖐️', 'name' => 'Never Have I Ever', 'sub' => 'Clean questions for groups',
            'h1' => 'Never Have I Ever Questions',
            'title' => 'Never Have I Ever Questions: Clean & Funny | BuntyFun',
            'description' => 'Clean, funny never have I ever questions for friends, family and trips. Tap for a random line and count on your fingers.',
            'intro' => 'Everyone holds up ten fingers. Read a line. If you have done it, put one finger down. The last player with a finger up wins, and has probably had the quietest life.',
            'decks' => ['Never have I ever' => FunLists::NEVER_HAVE_I_EVER], 'lead' => 'Never have I ever',
            'tips' => ['Ask for the story when somebody puts a finger down.', 'With small children, start with five fingers for a shorter game.'],
            'faq' => [['How do you win never have I ever?', 'Each player starts with ten fingers up and lowers one for everything they have done. The last player with a finger up wins.']],
            'links' => [['Truth or dare', '/fun/truth-or-dare'], ['Would you rather', '/fun/would-you-rather'], ['Games for the family', '/games']],
        ],
        'this-or-that' => [
            'group' => 'party', 'type' => 'pair', 'emoji' => '⚖️', 'name' => 'This or That', 'sub' => 'Fast picks, no thinking',
            'h1' => 'This or That Questions',
            'title' => 'This or That Questions: Food, Life & Fun | BuntyFun',
            'description' => 'Quick this or that questions about food, everyday life and fun. A fast icebreaker for friends, couples, classes and teams.',
            'intro' => 'The fastest icebreaker there is. Two words, one choice, no explaining. Go through a set with a friend and count how many answers you share.',
            'decks' => ['This or that' => FunLists::THIS_OR_THAT],
            'tips' => ['Answer in under two seconds. The first answer is the honest one.', 'Post a set as a story poll and let people vote.'],
            'faq' => [['What is the difference between this or that and would you rather?', 'This or that compares two simple things, like tea or coffee. Would you rather gives two situations that need more thought.']],
            'links' => [['Would you rather', '/fun/would-you-rather'], ['Love calculator', '/fun/love-calculator'], ['Best friend quiz', '/quizzes/how-well-do-you-know-your-best-friend']],
        ],
        'love-calculator' => [
            'group' => 'tools', 'type' => 'tool', 'partial' => 'love', 'emoji' => '💘', 'name' => 'Love Calculator', 'sub' => 'Two names, one score, FLAMES',
            'h1' => 'Love Calculator by Name',
            'title' => 'Love Calculator by Name with FLAMES Game | BuntyFun',
            'description' => 'Type two names for a love score and a FLAMES result. Free, instant and just for fun. Share the result with your friends.',
            'intro' => 'Type two names and get a score out of 100, plus the old school FLAMES game that people used to play on the last page of a notebook. The same two names always give the same score, so nobody can keep trying for a better one.',
            'tips' => ['Full names and nicknames give different results, so agree on one first.', 'A low score means nothing. It is maths on letters, not on people.'],
            'faq' => [['Is the love calculator accurate?', 'No. It is a game that turns the letters of two names into a number. It cannot know anything about a real relationship.'], ['What does FLAMES stand for?', 'Friends, Love, Affection, Marriage, Enemies and Siblings. You cross out the letters both names share and count what is left.'], ['Do you save the names?', 'No. The score is worked out on your own device.']],
            'links' => [['Love messages', '/fun/love-messages'], ['Would you rather for couples', '/fun/would-you-rather'], ['Pickup line generator', '/ai-fun/pickup-line-generator']],
        ],
        'spin-the-wheel' => [
            'group' => 'tools', 'type' => 'tool', 'partial' => 'wheel', 'emoji' => '🎡', 'name' => 'Spin the Wheel', 'sub' => 'Random name and yes/no picker',
            'h1' => 'Spin the Wheel: Random Name Picker',
            'title' => 'Spin the Wheel: Random Name & Yes or No Picker | BuntyFun',
            'description' => 'Free spin the wheel tool. Add names or choices, spin, and get a fair random winner. Ready wheels for yes or no, numbers and dinner.',
            'intro' => 'Put names or choices in the box, one per line, and spin. Use it to pick a winner, choose who goes first, settle what to eat, or call on students. Your last list stays on your device for next time.',
            'tips' => ['Tick "Remove the winner" to draw several names without repeats.', 'To give somebody two chances, write the name twice.', 'Up to 60 entries fit on the wheel.'],
            'faq' => [['Is the wheel fair?', 'Yes. The winner is picked with your browser\'s secure random number generator before the wheel starts to turn, and every line has the same chance.']],
            'links' => [['Truth or dare', '/fun/truth-or-dare'], ['Snakes and Ladders', '/games/snakes-and-ladders'], ['Ludo', '/games/ludo']],
        ],
        'age-calculator' => [
            'group' => 'tools', 'type' => 'tool', 'partial' => 'age', 'emoji' => '🎂', 'name' => 'Age Calculator', 'sub' => 'Years, months, days and next birthday',
            'h1' => 'Age Calculator by Date of Birth',
            'title' => 'Age Calculator by Date of Birth + Birthday Countdown | BuntyFun',
            'description' => 'Find your exact age in years, months and days, the weekday you were born, how many days you have lived and the days to your next birthday.',
            'intro' => 'Enter a date of birth to see the exact age in years, months and days, the weekday of birth and how long until the next birthday. You can also check an age on any other date, which helps with school and job forms.',
            'tips' => ['Someone born on 29 February has a birthday on 28 February here in years without a leap day.', 'Your 10,000th day falls a little after you turn 27. It is a fun date to celebrate.'],
            'faq' => [['How is the age worked out?', 'Full years are counted first, then full months, then the days left over, using the real length of each month.'], ['Is my date of birth stored?', 'No. The calculation happens in your browser.']],
            'links' => [['Birthday wishes', '/birthday-wishes'], ['Birthday card maker', '/fun/greeting-card-maker'], ['Islamic calendar', '/islamic-calendar']],
        ],
        'new-year-countdown' => [
            'group' => 'tools', 'type' => 'tool', 'partial' => 'countdown', 'emoji' => '⏳', 'name' => 'New Year Countdown', 'sub' => 'Live clock and fireworks',
            'h1' => 'New Year Countdown',
            'title' => 'New Year Countdown 2027: Live Clock & Fireworks | BuntyFun',
            'description' => 'Live countdown to New Year 2027 in your own time or in Karachi, Dubai, London, New York and more, with fireworks at midnight.',
            'intro' => 'A live clock to midnight on 31 December. It uses your own time zone, or you can switch to another city and celebrate with family abroad. Open it full screen on a TV or laptop: the last ten seconds count down big and the fireworks start by themselves.',
            'tips' => ['Set your device clock to automatic. The countdown can only be as exact as the device it runs on.', 'Tap Full screen before the last minute so nothing gets in the way.', 'Press "Test fireworks" to check it on your TV first.'],
            'faq' => [['Which country gets the New Year first?', 'The Line Islands of Kiribati are first, 14 hours ahead of UTC. In Pakistan that is 3 pm on 31 December.'], ['Which places get it last?', 'Among places where people live, American Samoa and Niue are last, 11 hours behind UTC.']],
            'links' => [['Make a New Year card', '/fun/new-year-card-maker'], ['New Year wishes', '/new-year-wishes'], ['Truth or dare', '/fun/truth-or-dare']],
        ],
        'riddles' => [
            'group' => 'read', 'type' => 'list', 'data' => FunLists::RIDDLES, 'reveal' => 'Show answer', 'emoji' => '🧩', 'name' => 'Riddles', 'sub' => 'With answers, easy to hard',
            'h1' => 'Riddles with Answers',
            'title' => 'Riddles with Answers for Kids & Adults, Easy to Hard | BuntyFun',
            'description' => 'Riddles with answers for kids and adults: easy, what am I, hard and maths riddles. Tap to show the answer or send one on WhatsApp.',
            'intro' => 'Answers stay hidden until you tap, so you can really try each one. Start with the easy set for children, or jump to the hard ones if you think you have heard them all.',
            'tips' => ['Read each riddle twice. The trick is usually in one ordinary word.', 'Send only the question on WhatsApp and make your friends wait for the answer.'],
            'faq' => [['Which riddles are good for small children?', 'The easy set works from about age 5. Read them aloud and let the child ask questions.']],
            'links' => [['Daily Brain Challenge', '/games/daily-brain-challenge'], ['Emoji guess game', '/games/emoji-guess'], ['General knowledge quiz', '/quizzes/general-knowledge-quiz']],
        ],
        'jokes' => [
            'group' => 'read', 'type' => 'list', 'data' => FunLists::JOKES, 'reveal' => 'Show punchline', 'emoji' => '😂', 'name' => 'Jokes', 'sub' => 'Dad, kids and knock knock',
            'h1' => 'Funny Jokes That Are Clean',
            'title' => 'Funny Clean Jokes: Dad Jokes, Kids & Knock Knock | BuntyFun',
            'description' => 'Clean funny jokes for everyone: dad jokes, jokes for kids, knock knock jokes and office jokes. Tap for the punchline and share.',
            'intro' => 'Short jokes you can tell at dinner, in class or in the family group without checking who is there first. Tap for the punchline, or read it aloud and wait a second longer than feels comfortable.',
            'tips' => ['Pause before the punchline. Timing is most of the joke.', 'Knock knock jokes need two people, so ask your partner in crime first.'],
            'faq' => [['Are these jokes safe for children?', 'Yes. Everything on this page is clean.']],
            'links' => [['Urdu jokes', '/urdu-jokes'], ['AI joke generator', '/ai-fun/joke-generator'], ['Tongue twisters', '/fun/tongue-twisters']],
        ],
        'tongue-twisters' => [
            'group' => 'read', 'type' => 'list', 'data' => FunLists::TONGUE_TWISTERS, 'speak' => true, 'emoji' => '👅', 'name' => 'Tongue Twisters', 'sub' => 'Easy, classic and very hard',
            'h1' => 'Tongue Twisters in English',
            'title' => 'Tongue Twisters in English: Easy, Funny & Hard | BuntyFun',
            'description' => 'English tongue twisters for kids and adults, from easy to very hard, plus lines to practise clear pronunciation. Tap to listen.',
            'intro' => 'Say each line slowly once, then three times fast. Tongue twisters are a good party challenge, and teachers use them to practise sounds such as R, TH and V. Tap Listen to hear a line first.',
            'tips' => ['Speed comes last. Get it right slowly, then go faster.', 'Record yourself: the mistakes are the funniest part.', 'If one sound trips you, repeat only those two words ten times.'],
            'faq' => [['Do tongue twisters improve pronunciation?', 'They are useful practice because they repeat similar sounds close together. Slow, clear repetition helps more than speed.']],
            'links' => [['English vocabulary quiz', '/quizzes/english-vocabulary-quiz'], ['Typing test', '/games/typing-test'], ['Riddles', '/fun/riddles']],
        ],
        'fun-facts' => [
            'group' => 'read', 'type' => 'list', 'data' => FunLists::FACTS, 'emoji' => '💡', 'name' => 'Fun Facts', 'sub' => 'Animals, space, Pakistan and more',
            'h1' => 'Fun Facts',
            'title' => 'Fun Facts About Animals, Space, the Body & Pakistan | BuntyFun',
            'description' => 'Short, surprising fun facts about animals, space, the human body, the world and Pakistan. Copy one or share it on WhatsApp.',
            'intro' => 'Small facts that are easy to remember and hard to believe at first. We left out popular ones that are not true, such as goldfish having a three-second memory.',
            'tips' => ['Turn a fact into a question: "Which planet is the hottest?" works better than telling the answer.', 'Found a mistake? Tell us on the contact page and we will check it.'],
            'faq' => [['Are these facts checked?', 'We only list facts that are well established. If you think one is wrong, write to us and we will look at it again.']],
            'links' => [['Solar system quiz', '/quizzes/solar-system-quiz'], ['Pakistan general knowledge quiz', '/quizzes/pakistan-general-knowledge-quiz'], ['Animal quiz', '/quizzes/animal-quiz']],
        ],
        'instagram-captions' => [
            'group' => 'read', 'type' => 'list', 'data' => FunLists::CAPTIONS, 'emoji' => '📸', 'name' => 'Instagram Captions', 'sub' => 'Selfie, friends, travel, attitude',
            'h1' => 'Instagram Captions to Copy',
            'title' => 'Instagram Captions: Selfie, Friends, Travel, Attitude | BuntyFun',
            'description' => 'Short Instagram captions for selfies, friends, travel, attitude posts and photo dumps. Original lines you can copy with one tap.',
            'intro' => 'Original captions for the moment when the photo is ready and the words are not. Tap Copy, then change a word or two so it sounds like you.',
            'tips' => ['The first line is all people see before "more", so put the best part there.', 'One or two emojis are enough.', 'Need something for one exact photo? Our AI caption tool writes from your description.'],
            'faq' => [['Can I use these captions for free?', 'Yes. Copy and change them as you like.']],
            'links' => [['AI caption generator', '/ai-fun/caption-generator'], ['Fancy text generator', '/fun/fancy-text-generator'], ['Life quotes', '/quotes/topic/life']],
        ],
        'love-messages' => [
            'group' => 'read', 'type' => 'list', 'data' => FunLists::LOVE, 'emoji' => '❤️', 'name' => 'Love Messages', 'sub' => 'For husband, wife and long distance',
            'h1' => 'Love Messages for Husband and Wife',
            'title' => 'Love Messages for Wife, Husband & Long Distance | BuntyFun',
            'description' => 'Original love messages for your wife, husband or long-distance partner, short lines for status and honest sorry messages. Copy or WhatsApp.',
            'intro' => 'These are written to sound like something a real person would send on an ordinary day. Choose one, add a detail from your own week, and send it before you overthink it.',
            'tips' => ['A specific thank you beats a grand declaration.', 'Send it at an unexpected time, not only on anniversaries.'],
            'faq' => [['What is a good short love message?', 'Something simple and true, such as "You feel like home" or "Still you. Always you."']],
            'links' => [['Anniversary wishes', '/anniversary-wishes'], ['Love quotes', '/quotes/topic/love'], ['Urdu love quotes', '/urdu-love-quotes']],
        ],
        'jumma-mubarak-messages' => [
            'group' => 'read', 'type' => 'list', 'data' => FunLists::JUMMA, 'emoji' => '🕌', 'name' => 'Jumma Mubarak Messages', 'sub' => 'Friday wishes in English and Urdu',
            'h1' => 'Jumma Mubarak Messages',
            'title' => 'Jumma Mubarak Messages, Wishes & Duas in English, Urdu | BuntyFun',
            'description' => 'Jumma Mubarak messages for family and friends, short status lines and wishes with a dua in English and Urdu. Copy or send on WhatsApp.',
            'intro' => 'Friday messages for the people you think of on Jumma: parents, siblings, friends and the family group. The prayers here are personal wishes in simple words, not quotations from hadith.',
            'tips' => ['Mention what you are praying for. "May Allah ease your exam" means more than a forwarded picture.', 'Send it in the morning, before people leave for the prayer.'],
            'faq' => [['What does Jumma Mubarak mean?', 'It means "blessed Friday". Muslims say it to each other on Friday, the day of the weekly congregational prayer.']],
            'links' => [['Masnoon duas', '/duas'], ['Quran with audio', '/quran'], ['Make a Jumma card', '/fun/greeting-card-maker']],
        ],
    ];

    public static function url(string $slug): string
    {
        return route('fun.show', $slug);
    }

    /** Eight tiles for the home page. New Year pages lead only while people look for them (Nov to 7 Jan). */
    public static function home(?\Carbon\CarbonInterface $now = null): array
    {
        $now ??= now();
        $newYear = $now->month >= 11 || ($now->month === 1 && $now->day <= 7);
        $order = array_merge($newYear ? ['new-year-card-maker', 'new-year-countdown'] : ['greeting-card-maker', 'wallpaper-maker'],
            ['truth-or-dare', 'would-you-rather', 'riddles', 'love-calculator', 'fancy-text-generator', 'spin-the-wheel']);

        return array_replace(array_flip($order), array_intersect_key(self::PAGES, array_flip($order)));
    }

    /** @return array<int, array{0: string, 1: string}> links for menus: the most searched first. */
    public static function menu(): array
    {
        $top = ['new-year-card-maker', 'truth-or-dare', 'would-you-rather', 'riddles', 'jokes', 'love-calculator', 'fancy-text-generator', 'spin-the-wheel', 'wallpaper-maker', 'jumma-mubarak-messages'];

        return array_map(fn ($s) => [self::url($s), self::PAGES[$s]['name']], $top);
    }

    /** Pages whose name, title, or list text contains the search words. */
    public static function search(string $q, int $max): \Illuminate\Support\Collection
    {
        $q = mb_strtolower($q);

        return collect(self::PAGES)
            ->map(function ($p, $slug) use ($q) {
                $rank = str_contains(mb_strtolower($p['name'].' '.$p['title'].' '.str_replace('-', ' ', $slug)), $q) ? 1
                    : (str_contains(mb_strtolower($p['description'].' '.json_encode([$p['data'] ?? [], $p['decks'] ?? []], JSON_UNESCAPED_UNICODE)), $q) ? 2 : 0);

                return ['slug' => $slug, 'name' => $p['name'], 'sub' => $p['sub'], 'rank' => $rank];
            })
            ->where('rank', '>', 0)->sortBy('rank')->take($max)->values();
    }
}
