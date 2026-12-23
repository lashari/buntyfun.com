<?php

namespace App\Content;

/**
 * Full page copy for the AI tools Google showed and then dropped (12-23-2026). Each page has its own structure
 * for its own subject, instead of the shared "How it works / Ideas / Good for / Tips" frame of AiToolGuides.
 *
 * block = h (heading) + any of: p (paragraphs), lines (text with a copy button), table (head + rows), list.
 */
class AiToolPages
{
    public const ALL = [
        'joke-generator' => [
            'lead' => 'Type a subject and get one short, clean joke about it. If you would rather pick than generate, there are jokes below for school, the office, home and the family group.',
            'chips' => ['load-shedding', 'online meetings', 'my cat, for kids', 'cricket, one-liner'],
            'blocks' => [
                ['h' => 'Short puns and one-liners', 'lines' => [
                    'I used to be a baker, but I could not make enough dough.',
                    'The calendar is worried. Its days are numbered.',
                    'I am reading a book about glue. I cannot put it down.',
                    'My broken pencil and I have a lot in common: there is no point.',
                    'I would tell you a joke about an unfinished bridge, but you would never get over it.',
                ]],
                ['h' => 'Clean jokes for school and kids', 'lines' => [
                    'Teacher: Why is your homework in your father\'s handwriting? Student: I borrowed his pen.',
                    'What did one wall say to the other? "Meet you at the corner."',
                    'Why did the student take a ladder to class? To get to high school.',
                    'What do you call a sleeping bull? A bulldozer.',
                    'Which letter holds the most water? The C.',
                ]],
                ['h' => 'Office and online meeting jokes', 'lines' => [
                    'This meeting could have been an email. That email could have been nothing.',
                    'My favourite exercise at work is jumping to conclusions.',
                    'I said "you are on mute" so many times today that my family now says it back to me at dinner.',
                    'I have a five-year plan. It is the same plan I had five years ago.',
                ]],
                ['h' => 'Jokes about life in Pakistan', 'p' => ['Everyday things that everyone in the group chat will recognise.'], 'lines' => [
                    '"I am five minutes away" is not a time. It means I am looking for my shoes.',
                    'The wedding card said 8 pm sharp. We arrived at 10 and helped set up the chairs.',
                    'Load-shedding is the only thing in my house that is always on schedule.',
                    'I told Ammi I was not hungry. She heard, "Please bring two more rotis."',
                    'The shopkeeper said "last price" four times. Each one was lower.',
                ]],
                ['h' => 'What to type for a funnier result', 'p' => ['A joke needs something to be surprised by. One word gives the AI a subject; a situation gives it a joke.'],
                    'table' => ['head' => ['Instead of', 'Type', 'Why it helps'], 'rows' => [
                        ['cat', 'my cat wakes me at 4 am for food', 'There is a character and a problem'],
                        ['exam', 'exam tomorrow, I only bought the highlighters', 'The funny part is already in it'],
                        ['work', 'Monday meeting, for my office group', 'The AI knows who will read it'],
                        ['cricket', 'cricket, one-liner, in Roman Urdu', 'It sets the length and the language'],
                    ]]],
                ['h' => 'Telling it well', 'p' => ['Stop at the punchline. Explaining it, or laughing before it, is what usually kills a joke. In a chat, send the question first, wait for a reply, then send the answer.']],
            ],
            'faq' => [
                ['Are the jokes safe for a family group?', 'The tool is told to write clean jokes and not to target real people. It is still an AI, so read the joke before you forward it.'],
                ['Will I get the same joke as someone else?', 'It can happen with short, common topics. Add a person, a place or a situation to get something different.'],
            ],
            'related' => [['Pickup lines, sorted by theme', '/ai-fun/pickup-line-generator'], ['Daily riddle', '/daily'], ['Quizzes with explained answers', '/quizzes']],
        ],
        'birthday-message-generator' => [
            'lead' => 'Say who the birthday is for and one thing about them. You get a short message to send as it is or change. Below are messages by length, for late wishes and for big birthdays.',
            'chips' => ['my dad, loves gardening, turning 60', 'colleague who always brings cake', 'my son, 10, loves dinosaurs', 'best friend, in Urdu'],
            'blocks' => [
                ['h' => 'A simple way to write your own', 'p' => ['Most good birthday messages have three parts: the wish, one true detail, and something for the year ahead. The detail does most of the work, because nobody else could have written it.'],
                    'table' => ['head' => ['Part', 'Example'], 'rows' => [
                        ['The wish', 'Happy birthday, Sana!'],
                        ['One true detail', 'I still laugh about the day we got lost on the way to your own party.'],
                        ['The year ahead', 'I hope this year is just as fun, with better directions.'],
                    ]]],
                ['h' => 'One line, for a card or a status', 'lines' => [
                    'Happy birthday! The world got better the day you arrived.',
                    'One more year of you: lucky us.',
                    'Older, wiser, and still the first to finish the cake. Happy birthday!',
                    'Happy birthday to someone who makes ordinary days feel like holidays.',
                ]],
                ['h' => 'Two or three lines, for WhatsApp', 'lines' => [
                    'Happy birthday, Abbu. I notice now how much you did without ever mentioning it. I hope today you sit down, eat well and let us do the work.',
                    'Happy birthday, Ammi. Every good habit I have started in your kitchen. May Allah keep you healthy and happy, ameen.',
                    'Happy birthday to my sister. You know all my secrets and have only used them against me twice. I love you, have a wonderful day.',
                    'Happy birthday! We do not talk every week any more, but you are still one of the first people I think of when something good happens.',
                ]],
                ['h' => 'For a colleague or a boss', 'p' => ['Keep it warm and short. Leave out age, and leave out jokes you would not make in a meeting.'], 'lines' => [
                    'Happy birthday! It is a pleasure working with you. I hope you get a proper break today.',
                    'Wishing you a very happy birthday and a good year ahead. Thank you for always making time to help.',
                ]],
                ['h' => 'If you are late', 'p' => ['Say so once, without a long excuse, and then make it about them.'], 'lines' => [
                    'I missed the day but not the thought. Happy belated birthday! I hope it was a lovely one.',
                    'Happy belated birthday! Think of this as making the celebration one day longer.',
                ]],
                ['h' => 'Big birthdays', 'table' => ['head' => ['Age', 'What to mention'], 'rows' => [
                    ['18', 'Something they are about to start: college, a job, driving'],
                    ['30', 'What they have built so far, not a joke about being old'],
                    ['40 and 50', 'The people who rely on them, and time for themselves'],
                    ['60 and over', 'A story only the family knows, and a wish for good health'],
                ]]],
            ],
            'faq' => [
                ['How long is the message it writes?', 'Two or three sentences. For a longer one, generate twice with a different detail and join the parts you like.'],
                ['Can it write in Urdu?', 'Yes, add "in Urdu". We also have a page of ready Urdu birthday wishes.'],
            ],
            'related' => [['Birthday wishes for each relationship', '/birthday-wishes'], ['Birthday wishes in Urdu', '/birthday-wishes/urdu'], ['Anniversary wishes', '/anniversary-wishes']],
        ],
        'pickup-line-generator' => [
            'lead' => 'Give it a theme and it writes one cheesy, clean pickup line. The lines below are sorted by subject, with the science ones explained in case you are asked.',
            'chips' => ['chemistry', 'biryani', 'library', 'space'],
            'blocks' => [
                ['h' => 'Science pickup lines, and why they work', 'p' => ['These only land if you can explain them, so here is the joke behind each one.'],
                    'table' => ['head' => ['Line', 'The joke'], 'rows' => [
                        ['Are you made of copper and tellurium? Because you are CuTe.', 'Cu is copper and Te is tellurium'],
                        ['You must be the square root of -1, because you cannot be real.', 'The square root of -1 is an imaginary number'],
                        ['Are you a 90-degree angle? Because you are looking right.', '90 degrees is a right angle'],
                        ['Are you a carbon sample? Because I want to date you.', 'Carbon dating measures the age of old remains'],
                        ['We must be opposite charges, because I am drawn to you.', 'Opposite electric charges attract'],
                    ]]],
                ['h' => 'Food and chai', 'lines' => [
                    'You must be a plate of biryani, because nobody can say no to you.',
                    'Are you chai? Because my day does not start properly without you.',
                    'If you were a samosa, I would not share you with anyone.',
                    'You are the extra cheese I never have to ask for.',
                ]],
                ['h' => 'Books and study', 'lines' => [
                    'Are you a library book? Because I keep checking you out.',
                    'You must be the last page, because I cannot stop thinking about you.',
                    'If you were a textbook, I would finally read past chapter one.',
                    'I am not good at exams, but I would never fail to notice you.',
                ]],
                ['h' => 'Cricket', 'lines' => [
                    'I came in to bat with confidence. Then you smiled, and I was clean bowled.',
                    'You must be a final over, because my heart is racing.',
                    'I do not need the third umpire. I am sure about you.',
                ]],
                ['h' => 'Phones and computers', 'lines' => [
                    'Is your name Wi-Fi? Because I am feeling a strong connection.',
                    'You must be a software update, because you turned up and I stopped everything.',
                    'Are you a charger? Because I am at two percent without you.',
                ]],
                ['h' => 'When to use one, and when not to', 'list' => [
                    'Good: a friend who enjoys bad jokes, your husband or wife, an anniversary card, a themed party.',
                    'Not good: strangers, people at work, or anyone who has not replied to your last message.',
                    'If the other person does not laugh, drop it and talk normally. Repeating the line does not help.',
                ]],
                ['h' => 'Three replies if someone sends you one', 'lines' => [
                    'Did you write that yourself, or should I thank the internet?',
                    'Seven out of ten. The delivery needs work.',
                    'That was terrible. Do you have another one?',
                ]],
            ],
            'faq' => [
                ['Are the lines clean?', 'The tool is told to keep them playful and PG-rated. Read the line before you send it, as with any AI text.'],
                ['Which themes give the best lines?', 'Subjects with words that have two meanings: maths, chemistry, cooking, sport and music.'],
            ],
            'related' => [['Jokes for school, office and family', '/ai-fun/joke-generator'], ['Anniversary wishes', '/anniversary-wishes'], ['Friendship messages', '/friendship-messages']],
        ],
        'greeting-generator' => [
            'lead' => 'Type the occasion and the person, and get a greeting of one or two sentences. Below: what to say for each occasion, how to answer a greeting, and how formal to be.',
            'chips' => ['Eid, our neighbours', 'new baby, my cousin', 'Jummah, family group', 'new job, a friend'],
            'blocks' => [
                ['h' => 'Eid, Ramadan and Jummah greetings', 'lines' => [
                    'Eid Mubarak to you and your family. May your home be full of guests, good food and barakah.',
                    'Ramadan Mubarak! May Allah make your fasts easy and accept your prayers. Please remember us in your duas.',
                    'Jummah Mubarak. May your duas today be answered and your week ahead be easy.',
                    'Eid Mubarak from far away. I will miss the breakfast table this year, so please eat my share.',
                ]],
                ['h' => 'How to reply to a greeting', 'table' => ['head' => ['They say', 'You can reply'], 'rows' => [
                    ['Eid Mubarak', 'Khair Mubarak, and Eid Mubarak to you and your family'],
                    ['Taqabbal Allahu minna wa minkum (May Allah accept it from us and from you)', 'The same words back, or simply "Ameen, and from you too"'],
                    ['Ramadan Mubarak', 'Ramadan Mubarak to you too. Remember us in your duas'],
                    ['Congratulations', 'Thank you so much. It means a lot coming from you'],
                ]]],
                ['h' => 'Congratulations: wedding, baby, job, results', 'lines' => [
                    'Congratulations on your wedding! May your home be a calm and happy one.',
                    'Congratulations on your baby girl! May she grow up healthy, brave and very loved.',
                    'You got the job! All those applications were worth it. Enjoy your first day.',
                    'Congratulations on your result. You earned every mark of it, so celebrate properly tonight.',
                ]],
                ['h' => 'Get well, good luck and welcome home', 'lines' => [
                    'Get well soon. Rest first; everything else can wait, and we will handle it until you are back.',
                    'Good luck for tomorrow. You have done the work, so sleep early and trust it.',
                    'Welcome home! The city was too quiet without you. When are we having chai?',
                ]],
                ['h' => 'Formal or friendly?', 'p' => ['The same occasion needs different words for a manager and a cousin.'],
                    'table' => ['head' => ['For', 'Eid greeting'], 'rows' => [
                        ['A manager or client', 'Eid Mubarak to you and your family. Wishing you a peaceful and happy Eid.'],
                        ['A teacher', 'Eid Mubarak, Sir. Thank you for your patience with us this year.'],
                        ['A cousin', 'Eid Mubarak! I am coming at two, and I expect Eidi.'],
                    ]]],
                ['h' => 'Before you send it to everyone', 'p' => ['A greeting with a name in it is read; a forwarded one is usually skipped. If you have twenty people to greet, write to the five closest by name and send the rest one general message.', 'For a death in the family, please write your own few words rather than use a generator. Our condolence page can help you start.']],
            ],
            'faq' => [
                ['Which occasions can I type?', 'Any. If it is an unusual one, explain it in a few words, for example "neighbour back from Umrah".'],
                ['Can I get it in Urdu?', 'Yes, add "in Urdu" or type your request in Urdu.'],
            ],
            'related' => [['Eid Mubarak messages', '/eid-mubarak-messages'], ['Ramadan Mubarak messages', '/ramadan-mubarak-messages'], ['Get well soon messages', '/get-well-soon-messages'], ['Condolence messages', '/condolence-messages']],
        ],
    ];

    public static function for(string $slug): ?array
    {
        return self::ALL[$slug] ?? null;
    }
}
