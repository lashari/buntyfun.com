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
        'daily' => ['Daily word games', 'New puzzles every day in Urdu and English. Keep your streak and share your score.'],
        'make' => ['Make and share', 'Cards, wallpapers and text you can send right away.'],
        'party' => ['Party games', 'One phone is enough. Good for friends, family nights and long drives.'],
        'tools' => ['Quick fun tools', 'Small things that take ten seconds.'],
        'read' => ['Read, laugh and share', 'Riddles, jokes, facts and lines to copy.'],
    ];

    public const PAGES = [
        // Daily word games (12-22-2026): puzzles in DailyGames, one shared helper in fun/tools/_daily.
        'rare-answer-game' => [
            'group' => 'daily', 'type' => 'tool', 'partial' => 'rare', 'emoji' => '💎', 'name' => 'Rare Answer Game', 'sub' => 'The rarer your answer, the more points',
            'h1' => 'Rare Answer Game: Daily Trivia Where Rare Wins',
            'title' => 'Rare Answer Game: Free Daily Trivia + Unlimited | BuntyFun',
            'description' => 'Five questions a day. Give one correct answer to each: the rarer it is, the more points you get. Unlimited practice rounds, free, no sign-up.',
            'intro' => 'Everyone can name a country in Africa. Can you name one that nobody else thinks of? Five questions, one answer each, and the rarest correct answer scores highest.',
            'tips' => ['Your first idea is usually everyone\'s first idea. Wait two seconds for the second one.', 'A safe answer beats no answer. If the clock is low, lock in what you have.', 'Small spelling mistakes are fine, and so are common other names, such as Burma for Myanmar.', 'If an answer is refused you can try again until the time is up.'],
            'faq' => [['Is this a game like Krillion?', 'It is the same kind of game: trivia where uncommon answers score more. BuntyFun made its own version, with its own questions and points, and is not connected with Krillion.'], ['Can I play more than once a day?', 'Yes. The daily game is the same for everyone and counts for your streak. Practice rounds are unlimited and free.'], ['How do you know which answer is rare?', 'We look at how often each answer\'s English Wikipedia page is opened on a typical day. Fewer visits means more points.'], ['Which topics are in the game?', 'Countries and capitals, Pakistan, cricket, the Islamic world, food, animals, science, history, music and sport.'], ['Can I turn off the clock?', 'Yes. Tick "Play without the 30-second clock" before you start.']],
            'links' => [['Word groups', '/fun/word-groups'], ['Flag challenge', '/games/flag-challenge'], ['Capital challenge', '/games/capital-challenge'], ['Daily trivia', '/games/daily-trivia']],
        ],
        'urdu-word-game' => [
            'group' => 'daily', 'type' => 'tool', 'partial' => 'urdu-word', 'urdu' => true, 'emoji' => '🟩', 'name' => 'Urdu Word Game', 'sub' => 'اردو لفظ: guess today\'s word',
            'h1' => 'Daily Urdu Word Game',
            'title' => 'Urdu Word Game: Guess the Daily Urdu Word Online | BuntyFun',
            'description' => 'Guess the 4-letter Urdu word in 7 tries. A new word every day with its English meaning, a streak, and a result to share on WhatsApp. Free.',
            'intro' => 'One Urdu word a day, the same for everyone. Type any four letters and the colours show how close you are.',
            'tips' => ['Start with a word that has ا or ی. They appear in a large share of Urdu words.', 'ہ and ھ are different letters here, and so are ی and ے.', 'Stuck after three tries? Open the hint to see the English meaning.', 'A letter can appear twice, as in نانا.'],
            'faq' => [['When does the new Urdu word come?', 'At midnight in your own time zone. Everyone gets the same word on the same date.'], ['Do I need an Urdu keyboard?', 'No. The Urdu letters are on the page. If your keyboard types Urdu, that works too.'], ['Can I use it to learn Urdu?', 'Yes. Every word ends with its pronunciation in English letters and its meaning, and practice rounds are unlimited.']],
            'links' => [['Complete the verse', '/fun/complete-the-verse'], ['Urdu sentence game', '/fun/urdu-sentence-game'], ['English daily word', '/games/daily-word']],
        ],
        'complete-the-verse' => [
            'group' => 'daily', 'type' => 'tool', 'partial' => 'blank', 'config' => ['set' => 'verses'], 'urdu' => true, 'emoji' => '📜', 'name' => 'Complete the Verse', 'sub' => 'Urdu poetry quiz: شعر مکمل کریں',
            'h1' => 'Complete the Verse: Urdu Poetry Game',
            'title' => 'Complete the Verse: Daily Urdu Poetry Quiz Game | BuntyFun',
            'description' => 'Three Urdu verses a day with one word missing. Pick what Ghalib, Mir, Dagh or Iqbal really wrote, then read the full ghazal. Free, no sign-up.',
            'intro' => 'Three verses by great Urdu poets, one missing word in each. Choose the word the poet really wrote.',
            'tips' => ['Say the verse aloud. The wrong word often breaks the rhythm.', 'Several choices can make sense. Only one is what the poet wrote.', 'After each answer you can open the full poem.'],
            'faq' => [['Which poets are in the game?', 'Ghalib, Mir, Iqbal, Dagh, Momin, Zauq, Dard, Hali, Akbar Allahabadi and Ameer Minai.'], ['Where do the verses come from?', 'From the public-domain poems in our Urdu poetry section, which are taken from Urdu Wikisource.']],
            'links' => [['Urdu poetry', '/urdu-poetry'], ['Urdu word game', '/fun/urdu-word-game'], ['Ghalib poems', '/urdu-poetry/ghalib']],
        ],
        'sentence-scramble' => [
            'group' => 'daily', 'type' => 'tool', 'partial' => 'sentence', 'config' => ['set' => 'en'], 'emoji' => '🔀', 'name' => 'Sentence Scramble', 'sub' => 'Put the words in order',
            'h1' => 'Sentence Scramble: Put the Words in Order',
            'title' => 'Sentence Scramble Game: Unscramble Sentences Online | BuntyFun',
            'description' => 'Unscramble three jumbled sentences a day. Tap the words in the right order, keep your streak and practise as much as you like. Free online game.',
            'intro' => 'The words are mixed up. Tap them in the right order to rebuild the sentence. The first word is given.',
            'tips' => ['Find the verb first, then ask who is doing it.', 'Words like "the" and "a" almost always sit before a noun.', 'The word with the full stop goes last.', 'After a wrong try, the green words at the start are correct and stay in place.'],
            'faq' => [['Is this good for learning English?', 'Yes. Rebuilding a sentence is common classroom practice for word order. Many of the sentences are well-known sayings.'], ['How many sentences are there?', 'Three new ones each day, and unlimited practice rounds.']],
            'links' => [['Urdu sentence game', '/fun/urdu-sentence-game'], ['Finish the proverb', '/fun/finish-the-proverb'], ['Word scramble', '/games/word-scramble']],
        ],
        'urdu-sentence-game' => [
            'group' => 'daily', 'type' => 'tool', 'partial' => 'sentence', 'config' => ['set' => 'ur'], 'urdu' => true, 'emoji' => '🧩', 'name' => 'Urdu Sentence Game', 'sub' => 'جملہ ترتیب دیں',
            'h1' => 'Urdu Sentence Game: جملہ ترتیب دیں',
            'title' => 'Urdu Sentence Game: Arrange Urdu Words & Proverbs | BuntyFun',
            'description' => 'Arrange mixed Urdu words into the right sentence. Three a day, mostly famous Urdu proverbs, each with pronunciation and English meaning.',
            'intro' => 'Put the Urdu words in the right order, from right to left. Most are well-known proverbs (محاورے اور کہاوتیں).',
            'tips' => ['In Urdu the verb usually comes at the end.', 'Small words such as کا، کی، میں and کو follow the word they belong to.', 'Read the meaning at the end and try using the proverb today.'],
            'faq' => [['Is the meaning shown in English?', 'Yes. After each sentence you see how to say it and what it means.'], ['Can children play it?', 'Yes. The everyday sentences are easy, and the proverbs are good practice for school.']],
            'links' => [['Urdu word game', '/fun/urdu-word-game'], ['Complete the verse', '/fun/complete-the-verse'], ['English sentence scramble', '/fun/sentence-scramble']],
        ],
        'finish-the-proverb' => [
            'group' => 'daily', 'type' => 'tool', 'partial' => 'blank', 'config' => ['set' => 'proverbs'], 'emoji' => '💬', 'name' => 'Finish the Proverb', 'sub' => 'Pick the missing word',
            'h1' => 'Finish the Proverb',
            'title' => 'Finish the Proverb Game: Complete English Sayings | BuntyFun',
            'description' => 'Can you finish the saying? Three English proverbs a day with one word missing, each with a simple meaning. A free family and classroom game.',
            'intro' => 'Three sayings a day, each with one word missing. Pick the right ending and see what it means.',
            'tips' => ['Many proverbs rhyme or repeat a sound. Let your ear help.', 'In a group, let everyone say an answer before you tap.', 'Ask grandparents for the Urdu version of the same idea.'],
            'faq' => [['How many proverbs are there?', 'Three each day and unlimited practice rounds.'], ['Are the meanings explained?', 'Yes, in one simple line after each answer.']],
            'links' => [['Sentence scramble', '/fun/sentence-scramble'], ['Urdu proverbs game', '/fun/urdu-sentence-game'], ['Riddles', '/fun/riddles']],
        ],
        'word-groups' => [
            'group' => 'daily', 'type' => 'tool', 'partial' => 'groups', 'emoji' => '🟪', 'name' => 'Word Groups', 'sub' => 'Find 4 groups of 4 words',
            'h1' => 'Word Groups: Find the Four Groups',
            'title' => 'Word Groups: Free Daily Word Grouping Puzzle Game | BuntyFun',
            'description' => 'Sort 16 words into four groups of four. A new word grouping puzzle every day, four mistakes allowed, unlimited practice rounds. Free, no sign-up.',
            'intro' => 'Sixteen words hide four groups of four. Pick four words that belong together. Some words seem to fit in two places.',
            'tips' => ['Look for the odd words first. They belong to the hardest group.', 'If five words fit one group, one of them belongs somewhere else.', '"One away" means three of your four words are right.'],
            'faq' => [['How many mistakes can I make?', 'The game ends at the fourth mistake and then shows all the groups.'], ['Can I play more than one puzzle a day?', 'Yes. Practice rounds are unlimited, and only the daily puzzle counts for your streak.']],
            'links' => [['Sentence scramble', '/fun/sentence-scramble'], ['Word search', '/games/word-search'], ['Daily word', '/games/daily-word']],
        ],
        'ramadan-planner' => [
            'group' => 'make', 'type' => 'tool', 'partial' => 'ramadan-planner', 'emoji' => '🗓️', 'name' => 'Ramadan Planner', 'sub' => 'Print it or tick it on your phone',
            'h1' => 'Ramadan Planner 2027',
            'title' => 'Ramadan Planner 2027: Free Printable PDF + Tracker | BuntyFun',
            'description' => 'Free Ramadan 2027 planner with sehri and iftar times for your city. Track fasts, prayers, Quran and charity on your phone, or print it as a PDF.',
            'intro' => 'One month, planned in a minute. Pick your city, then print the whole month on one page or tick each day on your phone.',
            'tips' => ['Put the month page on the fridge, where the whole family sees it.', 'To finish the Quran in 30 days, read about 4 pages after each of the five prayers.', 'Pick one habit that you want to keep after Eid, and write it in the goal line.', 'Missed a fast because of illness, travel or your period? Leave the box empty, so you know how many to make up later.'],
            'faq' => [['How do I save the planner as a PDF?', 'Press a print button, then choose "Save as PDF" as the printer. On a phone, open the preview and use Share or Save.'], ['Is the Ramadan planner free?', 'Yes. There is no sign-up, no email and no watermark over the page.'], ['When does Ramadan 2027 start?', 'In Pakistan it is expected on 8 or 9 February 2027, depending on the moon. You can choose either date in the planner.'], ['Can I use it outside Pakistan?', 'Yes. Choose "No times" and the planner prints without sehri and iftar times.']],
            'links' => [['Ramadan bingo', '/fun/ramadan-bingo'], ['Sehri and iftar times by city', '/ramadan-calendar'], ['Sehri and iftar dua', '/sehri-iftar-dua'], ['Ramadan countdown', '/fun/ramadan-countdown']],
        ],
        'ramadan-bingo' => [
            'group' => 'make', 'type' => 'tool', 'partial' => 'ramadan-bingo', 'emoji' => '🌙', 'name' => 'Ramadan Bingo', 'sub' => 'Good deed cards to play or print',
            'h1' => 'Ramadan Bingo: Good Deeds Game',
            'title' => 'Ramadan Bingo: Free Printable Cards for Kids & Family | BuntyFun',
            'description' => 'Free Ramadan bingo cards with good deeds for kids, families and friends. Play on your phone or print up to 30 different cards as a PDF.',
            'intro' => 'Each square is a small good deed. Do it, tick it, and finish five in a row for a bingo. Play on your phone or print a different card for every child.',
            'tips' => ['Give the card a week, not a day. One or two squares a day is enough.', 'Teachers: choose 30 cards and every child gets a different one.', 'Let the winner choose the next iftar dessert.', 'Read the squares together first, so small children know what each one means.'],
            'faq' => [['How do you play Ramadan bingo?', 'Do the good deed in a square, then tick it. Five ticked squares in a row, column or diagonal is a bingo. A full card is the big win.'], ['Are the bingo cards free to print?', 'Yes, for home, school and mosque classes. There is no sign-up.'], ['What age is it for?', 'The kids card suits about 5 to 11 years. The family card works for everyone at one table, and the third card is for friends and colleagues.'], ['Is it gambling?', 'No. There is no money, no stake and no luck in winning. It is a checklist of good deeds that looks like a game.']],
            'links' => [['Ramadan planner', '/fun/ramadan-planner'], ['Ramadan coloring pages', '/fun/ramadan-coloring-pages'], ['Ramadan quiz', '/quizzes/ramadan-quiz'], ['99 Names of Allah', '/99-names-of-allah'], ['Sehri and iftar times', '/ramadan-calendar']],
        ],
        'coloring-pages' => [
            'group' => 'make', 'type' => 'tool', 'partial' => 'coloring', 'kids' => true, 'config' => ['sets' => ['fun', 'pakistan', 'ramadan', 'patterns']],
            'emoji' => '🖍️', 'name' => 'Coloring Pages', 'sub' => 'Color on the phone or print',
            'h1' => 'Coloring Pages for Kids: Color Online or Print',
            'title' => 'Free Coloring Pages for Kids: Color Online or Print | BuntyFun',
            'description' => 'Free coloring pages for kids: truck art, rickshaw, peacock, cat, butterfly, rocket and more. Color on your phone or print on A4. No sign-up.',
            'intro' => 'Pick a picture, tap a color, then tap the part you want to fill. No app and no mess. If your child prefers real crayons, print the same picture on A4 paper.',
            'tips' => ['For small parts, zoom in with two fingers and then tap.', 'Tapped the wrong place? Press Undo, or choose the eraser and tap the part again.', 'For ages 3 to 5, start with the cat, fish or rocket. They have big, simple parts.', 'Print the truck and let every child in the family design a different one.'],
            'faq' => [['Are these coloring pages free?', 'Yes. Color online or print as many as you like for home or school. There is no sign-up.'], ['Can my child color without printing?', 'Yes. It works on a phone, tablet or computer. The colors stay in your browser, so your child can finish later.'], ['Which paper size should I use?', 'The pages are made for A4. For US Letter paper, choose "Fit to page" in the print window.'], ['Are there ads on this page?', 'No. We do not put ads on our pages for children.'], ['Can a teacher print a whole set?', 'Yes. Choose a set and press "Print the whole set". You get one picture on each page, with a line for the name.']],
            'links' => [['Ramadan coloring pages', '/fun/ramadan-coloring-pages'], ['Urdu alphabet coloring', '/fun/urdu-alphabet-coloring'], ['Kids stories', '/kids-stories'], ['Riddles', '/fun/riddles']],
        ],
        'ramadan-coloring-pages' => [
            'group' => 'make', 'type' => 'tool', 'partial' => 'coloring', 'kids' => true, 'config' => ['sets' => ['ramadan', 'patterns', 'pakistan']],
            'emoji' => '🏮', 'name' => 'Ramadan Coloring Pages', 'sub' => 'Lantern, mosque, moon and Eid',
            'h1' => 'Ramadan and Eid Coloring Pages',
            'title' => 'Ramadan Coloring Pages: Free Printable, Eid Too | BuntyFun',
            'description' => 'Free Ramadan and Eid coloring pages for kids: lantern, mosque, moon, iftar table, prayer rug, mehndi hand and Eid sheep. Color online or print.',
            'intro' => 'A quiet activity for the hour before iftar. Choose the lantern, mosque, iftar table or another picture, then color it on the phone or print it for the whole class.',
            'tips' => ['Print the whole set at the start of Ramadan and give one picture on some of the days.', 'Hang the finished lanterns on a string for Eid.', 'The prayer rug and mehndi hand have many small parts, so they suit older children.', 'Save a finished picture and send it to grandparents on Eid.'],
            'faq' => [['Are the Ramadan coloring pages free to print?', 'Yes, for home, school and mosque classes. There is no sign-up.'], ['How many pictures are in the set?', 'There are eight for Ramadan and Eid: lantern, mosque, moon and stars, iftar table, prayer rug, mehndi hand, Eid gifts and Eid sheep. You will also find patterns and pictures from Pakistan here.'], ['Can children color them on a phone?', 'Yes. Tap a color, then tap a part of the picture. The colors are kept in your browser.'], ['When does Ramadan 2027 start?', 'In Pakistan it is expected on 8 or 9 February 2027, depending on the moon.']],
            'links' => [['Ramadan bingo', '/fun/ramadan-bingo'], ['Ramadan planner', '/fun/ramadan-planner'], ['Eid card maker', '/fun/eid-card-maker'], ['All coloring pages', '/fun/coloring-pages']],
        ],
        'urdu-alphabet-coloring' => [
            'group' => 'make', 'type' => 'tool', 'partial' => 'coloring', 'kids' => true, 'urdu' => true, 'config' => ['sets' => ['letters']],
            'emoji' => '✏️', 'name' => 'Urdu Alphabet Coloring', 'sub' => 'Alif to ye, with a word each',
            'h1' => 'Urdu Alphabet Coloring Pages',
            'title' => 'Urdu Alphabet Coloring Pages: Alif Bay Pay, Free | BuntyFun',
            'description' => 'Free Urdu alphabet coloring pages from alif to ye. Every letter has a word to read and color. Color online on your phone or print all 38 pages.',
            'intro' => 'Alif, bay, pay in big letters to color. Every page has one letter and one word to read together. Color it on the phone or print the pages for home and school.',
            'tips' => ['Say the letter and the word aloud before you start to color.', 'Give the dots a different color. It helps children see the difference between ب، پ، ت and ث.', 'One letter a day is enough. The full set takes about five weeks.', 'After coloring, ask your child to trace the letter with a finger.'],
            'faq' => [['How many letters are there?', 'There are 38 pages, from آ to ے. Books count the Urdu letters in slightly different ways, because some count آ or ھ as separate letters and some do not.'], ['Can I print the whole Urdu alphabet?', 'Yes. Press "Print the whole set" for all 38 pages, one letter on each A4 page.'], ['Which writing style is used?', 'Nastaliq, the style of Urdu books and newspapers.'], ['Why does the word for ڑ not start with it?', 'No Urdu word starts with ڑ, so the page uses پہاڑ (mountain), which ends with it. The same goes for ھ and ے.']],
            'links' => [['Urdu word game', '/fun/urdu-word-game'], ['Urdu paheliyan', '/fun/urdu-paheliyan'], ['Urdu kids stories', '/ur/kids-stories'], ['All coloring pages', '/fun/coloring-pages'], ['Ramadan coloring pages', '/fun/ramadan-coloring-pages']],
        ],
        'tier-list-maker' => [
            'group' => 'make', 'type' => 'tool', 'partial' => 'tier-list', 'emoji' => '🏆', 'name' => 'Tier List Maker', 'sub' => 'Rank anything from S to D',
            'h1' => 'Tier List Maker',
            'title' => 'Tier List Maker: Free Online, Text or Pictures | BuntyFun',
            'description' => 'Make a tier list free, with no sign-up. Start with Pakistani food, fast food, dramas or cricketers, or use a blank template with your own text.',
            'intro' => 'Pick a ready list or start blank. Tap an item, choose its row, and the next one comes up by itself. Then save the picture or send your friends the link and see who disagrees.',
            'tips' => ['Keep S for two or three items. If everything is S, nothing is.', 'On a computer you can drag the items. Drop one on another to put it in front.', 'Playing with friends? Everyone ranks the same list, then compare the pictures.', 'Tap "Rename rows" for your own labels, such as "Every day" and "Never again".'],
            'faq' => [['What does S mean in a tier list?', 'S is the top row, above A. It comes from video game rankings and is often read as "super" or "special".'], ['Can I make a tier list with only text?', 'Yes. Choose "Blank", type your items with commas between them, and press Add.'], ['Can I use my own pictures?', 'Yes. They stay on your device and are not uploaded. They appear in the picture you save.'], ['Will my tier list be saved?', 'Yes, in this browser. Each list is kept until you press "Start again" or clear your browser data.'], ['Who decides the ranking?', 'You do. The ready lists come in no special order, and nothing you rank is sent to us.']],
            'links' => [['Would you rather', '/fun/would-you-rather'], ['Rare answer game', '/fun/rare-answer-game'], ['Cricket quiz', '/quizzes/cricket-quiz'], ['Truth or dare', '/fun/truth-or-dare']],
        ],
        'eid-card-maker' => [
            'group' => 'make', 'type' => 'tool', 'partial' => 'eid-card', 'urdu' => true, 'emoji' => '🌙', 'name' => 'Eid Card Maker', 'sub' => 'Your name and photo on the card',
            'h1' => 'Eid Card Maker with Name and Photo',
            'title' => 'Eid Card Maker with Name and Photo, Free Online 2027 | BuntyFun',
            'description' => 'Make a free Eid Mubarak card with your name and photo. Six designs, English or Urdu wishes, square or WhatsApp status size. No sign-up.',
            'intro' => 'Add a photo and it sits inside a golden moon. Write a name, choose a wish in English or Urdu, then save the card or share it. Your photo never leaves your phone.',
            'tips' => ['A family photo works best when the faces are close together. Use Zoom to fill the circle.', 'Put the name of the person you are sending it to. It feels very different from a forwarded picture.', 'Choose "WhatsApp status" for a full-screen card and "Square" for chats and posts.', 'Send Chand Raat cards only after the moon is announced.'],
            'faq' => [['Is the Eid card maker free?', 'Yes. There is no sign-up and no limit. A small buntyfun.com line is at the bottom of the card.'], ['Is my photo uploaded?', 'No. The card is put together on your own device and nothing is sent to us.'], ['Can I write in Urdu?', 'Yes. Choose an Urdu greeting, or type any name or message in Urdu.'], ['When is Eid in 2027?', 'In Pakistan, Eid ul-Fitr is expected around 10 March 2027 and Eid ul-Adha around 17 May 2027. Both depend on the moon.']],
            'links' => [['Eid Mubarak images', '/pictures/eid-mubarak-images'], ['Eid messages to copy', '/eid-mubarak-messages'], ['Name DP maker', '/fun/name-dp-maker'], ['Birthday cake with name', '/fun/birthday-cake-with-name']],
        ],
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
        'birthday-cake-with-name' => [
            'group' => 'make', 'type' => 'tool', 'partial' => 'cake', 'emoji' => '🎂', 'name' => 'Birthday Cake with Name', 'sub' => 'Write a name and add a photo',
            'h1' => 'Birthday Cake with Name and Photo',
            'title' => 'Birthday Cake with Name and Photo Maker, Free Online | BuntyFun',
            'description' => 'Write a name on a birthday cake and add a photo. Choose from six cakes, then download the picture or share it on WhatsApp. Free, no sign-up.',
            'intro' => 'Type a name and it appears on the cake. Add a photo if you like, pick a cake, and save the picture. Your photo stays on your own phone and is never uploaded.',
            'tips' => ['Short names look best in large letters. For a long name, use the nickname everyone knows.', 'You can write the name in Urdu too.', 'Send it at midnight with one line of your own.'],
            'faq' => [['Is my photo uploaded?', 'No. The picture is put together on your own device and nothing is sent to us.'], ['Can I write any name on the cake?', 'Yes, in English or Urdu, up to 18 letters.'], ['Is there a watermark?', 'Only a small buntyfun.com line at the bottom of the picture.']],
            'links' => [['Birthday images', '/pictures/happy-birthday-images'], ['Birthday wishes to copy', '/birthday-wishes'], ['Greeting card maker', '/fun/greeting-card-maker']],
        ],
        'name-dp-maker' => [
            'group' => 'make', 'type' => 'tool', 'partial' => 'name-dp', 'urdu' => true, 'emoji' => '🪪', 'name' => 'Name DP Maker', 'sub' => 'Stylish name picture, Urdu or English',
            'h1' => 'Name DP Maker: Stylish Urdu and English Names',
            'title' => 'Name DP Maker: Stylish Urdu & English Name Pictures | BuntyFun',
            'description' => 'Make a stylish name DP for WhatsApp, Instagram or Facebook. Write your name in Urdu or English, pick from 12 designs and download it free.',
            'intro' => 'Type your name, choose a design and save it as your DP. No Urdu keyboard? Type a common name in English and we offer the Urdu spelling. The small round picture shows how it will look on WhatsApp.',
            'tips' => ['A DP is tiny in the chat list. One name in large letters is easier to read than a full name.', 'Try the lettering buttons: the same Urdu name looks very different in Nastaliq and Kufi.', 'Check the Urdu spelling with the person before you send it. Some names have two correct spellings.'],
            'faq' => [['Is the name DP maker free?', 'Yes. There is no sign-up and no limit on how many pictures you make.'], ['Can I make a DP with an Urdu name?', 'Yes. Type it in Urdu, or type a common name in English letters and tap the Urdu spelling we suggest.'], ['Will WhatsApp cut off my name?', 'No. The name stays inside the round area that WhatsApp and Instagram show.'], ['Is my name saved on the site?', 'No. The picture is drawn on your own device and nothing you type is sent to us.']],
            'links' => [['Fancy text for your bio', '/fun/fancy-text-generator'], ['Islamic names with meanings', '/islamic-names'], ['Birthday cake with name', '/fun/birthday-cake-with-name'], ['Wallpaper maker', '/fun/wallpaper-maker']],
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
        'ramadan-countdown' => [
            'group' => 'tools', 'type' => 'tool', 'partial' => 'ramadan-countdown', 'urdu' => true, 'emoji' => '🌙', 'name' => 'Ramadan Countdown', 'sub' => 'Days left until Ramadan 2027',
            'h1' => 'Ramadan 2027 Countdown',
            'title' => 'Ramadan 2027 Countdown: How Many Days Left? | BuntyFun',
            'description' => 'Live countdown to Ramadan 2027 and then to Eid. Ramadan is expected on 8 or 9 February 2027 in Pakistan, depending on the moon.',
            'intro' => 'In Pakistan the first fast is expected on Monday 8 or Tuesday 9 February 2027. The final date depends on the moon and is announced the evening before.',
            'tips' => ['Make up any fasts left from last Ramadan while there is still time.', 'Move your bedtime and breakfast a little earlier in the last two weeks.', 'Write down three duas you want to make every day of the month.'],
            'faq' => [['When does Ramadan 2027 start in Pakistan?', 'It is expected on 8 or 9 February 2027. The Ruet-e-Hilal Committee announces the date after looking for the moon.'], ['When is Eid ul-Fitr 2027?', 'It is expected around Wednesday 10 March 2027, also depending on the moon.'], ['Why does the date change every year?', 'The Islamic year follows the moon and is about 11 days shorter than the solar year, so Ramadan comes earlier each year.']],
            'links' => [['Sehri and iftar times by city', '/ramadan-calendar'], ['Ramadan planner', '/fun/ramadan-planner'], ['Ramadan bingo', '/fun/ramadan-bingo'], ['Ramadan Mubarak images', '/pictures/ramadan-mubarak-images'], ['Sehri and iftar dua', '/sehri-iftar-dua']],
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
        'urdu-paheliyan' => [
            'group' => 'read', 'type' => 'list', 'data' => FunLists::PAHELIYAN, 'reveal' => 'جواب دیکھیں', 'urdu' => true, 'emoji' => '🤔', 'name' => 'Urdu Paheliyan', 'sub' => 'اردو پہیلیاں جواب کے ساتھ',
            'h1' => 'Urdu Paheliyan with Answers: اردو پہیلیاں',
            'title' => 'Urdu Paheliyan with Answers for Kids & Adults | BuntyFun',
            'description' => 'Urdu paheliyan with answers (jawab ke sath): easy riddles for kids, hard and funny ones for adults, maths and Amir Khusrau. Tap to see the answer.',
            'intro' => 'اردو پہیلیاں، جواب کے ساتھ۔ Read the paheli, guess, then tap to see the jawab. Most answers also show the English word, so children who are still learning Urdu can play too.',
            'tips' => ['WhatsApp sends only the question. Let the family group fight over the answer first.', 'For small children, read the paheli aloud twice and give one clue.', 'In class, let the student who solves one ask the next.'],
            'faq' => [['What is a paheli?', 'Paheli (پہیلی) is the Urdu word for riddle. Paheliyan (پہیلیاں) is the plural.'], ['Which paheliyan are good for kids?', 'The first set. The answers are things a child sees every day, such as a clock, a kite or an umbrella.'], ['Did Amir Khusrau really write these riddles?', 'They have been credited to him for centuries, but they were passed on by word of mouth, so nobody can be certain. That is why the wording differs between books.']],
            'links' => [['Riddles in English', '/fun/riddles'], ['Urdu word game', '/fun/urdu-word-game'], ['Urdu sentence game', '/fun/urdu-sentence-game'], ['Urdu jokes', '/urdu-jokes']],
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
            'pics' => 'jumma-mubarak-images',
            'group' => 'read', 'type' => 'list', 'data' => FunLists::JUMMA, 'emoji' => '🕌', 'name' => 'Jumma Mubarak Messages', 'sub' => 'Friday wishes in English and Urdu',
            'h1' => 'Jumma Mubarak Messages',
            'title' => 'Jumma Mubarak Messages, Wishes & Duas in English, Urdu | BuntyFun',
            'description' => 'Jumma Mubarak messages for family and friends, short status lines and wishes with a dua in English and Urdu. Copy or send on WhatsApp.',
            'intro' => 'Friday messages for the people you think of on Jumma: parents, siblings, friends and the family group. The prayers here are personal wishes in simple words, not quotations from hadith.',
            'tips' => ['Mention what you are praying for. "May Allah ease your exam" means more than a forwarded picture.', 'Send it in the morning, before people leave for the prayer.'],
            'faq' => [['What does Jumma Mubarak mean?', 'It means "blessed Friday". Muslims say it to each other on Friday, the day of the weekly congregational prayer.']],
            'links' => [['Masnoon duas', '/duas'], ['Quran with audio', '/quran'], ['Make a Jumma card', '/fun/greeting-card-maker']],
        ],
        'shab-e-meraj' => [
            'pics' => 'shab-e-meraj-images', 'top' => 'meraj', 'config' => ['at' => '2027-01-05T17:30:00+05:00', 'end' => '2027-01-06T07:00:00+05:00'],
            'group' => 'read', 'type' => 'list', 'data' => FunLists::SHAB_E_MERAJ, 'urdu' => true, 'emoji' => '🌌', 'name' => 'Shab e Meraj 2027', 'sub' => 'Date, countdown and messages',
            'h1' => 'Shab e Meraj 2027: Date in Pakistan and Messages',
            'title' => 'Shab e Meraj 2027 Date in Pakistan, Countdown & Wishes | BuntyFun',
            'description' => 'Shab e Meraj 2027 in Pakistan is on the night of Tuesday 5 January (27 Rajab 1448). See the countdown, then copy messages in English and Urdu.',
            'intro' => 'In Pakistan, Shab e Meraj 2027 is on the night between Tuesday 5 and Wednesday 6 January. The Central Ruet-e-Hilal Committee announced that Rajab 1448 began on Friday 11 December 2026, so 27 Rajab is 6 January, and an Islamic date starts at sunset the evening before.',
            'tips' => ['Send a personal dua, by name. It means more than a forwarded picture.', 'Scholars differ on the exact date of the Meraj and on special worship for this night. For questions of practice, ask a scholar you trust.', 'The messages here are our own simple words. They are not quotations from hadith.'],
            'faq' => [['When is Shab e Meraj 2027 in Pakistan?', 'On the night of Tuesday 5 January 2027, after sunset. 27 Rajab 1448 is Wednesday 6 January.'], ['Is the date the same in every country?', 'Not always. Each country follows its own moon sighting, so it can be a day earlier or later outside Pakistan.'], ['What does Shab e Meraj mean?', 'Shab means night and Meraj means ascension. It remembers the night journey of Prophet Muhammad ﷺ from Makkah to Jerusalem, mentioned in the first verse of Surah Al-Isra, and his ascension through the heavens, described in hadith.'], ['What comes after Shab e Meraj?', 'Shab e Barat is expected around the night of 23 January 2027, and Ramadan around 8 or 9 February. Both depend on the moon.']],
            'links' => [['Shab e Meraj images', '/pictures/shab-e-meraj-images'], ['Read Surah Al-Isra', '/quran/17-al-isra'], ['Shab e Barat messages', '/fun/shab-e-barat-messages'], ['Ramadan calendar 2027', '/ramadan-calendar']],
        ],
        'shab-e-barat-messages' => [
            'pics' => 'shab-e-barat-images',
            'group' => 'read', 'type' => 'list', 'data' => FunLists::SHAB_E_BARAT, 'urdu' => true, 'emoji' => '🕯️', 'name' => 'Shab e Barat Messages', 'sub' => 'Forgiveness, family and prayers',
            'h1' => 'Shab e Barat Messages',
            'title' => 'Shab e Barat Messages 2027: Forgiveness, Family, Urdu | BuntyFun',
            'description' => 'Shab e Barat messages to copy: asking for forgiveness, wishes for family and friends, prayers for those who passed away, short status lines and Urdu.',
            'intro' => 'In Pakistan, Shab e Barat 2027 is expected around the night of Saturday 23 January, depending on the moon. These are personal messages and prayers in simple words. They are not quotations from hadith, and how the night is observed differs between scholars and families.',
            'tips' => ['Name the thing you are sorry for if you can. It reads as an apology, not a forward.', 'If someone lost a parent this year, write to them alone instead of in the group.'],
            'faq' => [['When is Shab e Barat 2027 in Pakistan?', 'It is expected around the night of Saturday 23 January 2027. The exact night depends on when the moon of Shaban is seen, so check the local announcement.'], ['What can I write on Shab e Barat?', 'Most people ask for forgiveness and prayers. A short line such as "If I ever hurt you, please forgive me" is enough.']],
            'links' => [['Shab e Barat images', '/pictures/shab-e-barat-images'], ['Duas with sources', '/duas'], ['Ramadan calendar 2027', '/ramadan-calendar']],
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
            // Shab e Meraj 2027 takes one place until the night has passed.
            ['name-dp-maker', 'urdu-paheliyan', 'urdu-word-game', $now->format('Y-m-d') <= '2027-01-06' ? 'shab-e-meraj' : 'sentence-scramble', 'rare-answer-game', 'truth-or-dare']);

        return array_replace(array_flip($order), array_intersect_key(self::PAGES, array_flip($order)));
    }

    /** @return array<int, array{0: string, 1: string}> links for menus: the most searched first. */
    public static function menu(): array
    {
        $top = ['rare-answer-game', 'coloring-pages', 'tier-list-maker', 'urdu-word-game', 'complete-the-verse', 'sentence-scramble', 'word-groups', 'name-dp-maker', 'new-year-card-maker', 'urdu-paheliyan', 'truth-or-dare', 'would-you-rather', 'riddles', 'jokes', 'love-calculator', 'fancy-text-generator'];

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
