<?php

namespace App\Content;

/**
 * Text behind the /fun pages (12-22-2026). Static on purpose: no table, no import, no admin step.
 * Rules: family-safe, original or traditional wording, facts only when they are well established,
 * no invented hadith, Quran references, statistics or "x% of people chose" numbers.
 */
class FunLists
{
    /** Party decks: group key => [label, items]. */
    public const TRUTH = [
        'friends' => ['Friends', [
            'What is the last thing you searched for on your phone?', 'Which friend here would you trust with your phone unlocked for an hour?',
            'What is the worst gift you ever pretended to like?', 'What is a message you typed but never sent?',
            'Who in this room gives the best advice, and who gives the worst?', 'What is the longest you have gone without a shower?',
            'What is one thing you were wrong about for years?', 'Which app would you be embarrassed to show your screen time for?',
            'What excuse do you use most often to cancel plans?', 'What is the silliest thing you have cried about?',
            'Which song do you secretly love but would never play in front of people?', 'What is a rule you break all the time?',
            'What was your most embarrassing moment at school or work?', 'If you could swap lives with someone here for a day, who would it be?',
            'What is the most childish thing you still do?', 'What is the biggest lie you told and got away with?',
        ]],
        'family' => ['Kids & family', [
            'What is your favourite thing about the person on your left?', 'Have you ever blamed someone else for something you broke?',
            'What food do you pretend to be full for?', 'What are you a little bit scared of?', 'What is the funniest dream you remember?',
            'Who in the family is the loudest snorer?', 'What is the best present you ever got?', 'If you were invisible for a day, what would you do first?',
            'What was the last thing that made you laugh out loud?', 'Which chore do you always try to escape?',
            'What is something you are proud of this year?', 'Which cartoon character are you most like?',
        ]],
        'couples' => ['Couples', [
            'What was your very first impression of me?', 'Which small habit of mine do you secretly like?', 'When did you first know this was serious?',
            'What is one thing you wish we did more often?', 'Which photo of us is your favourite, and why?', 'What did you tell your best friend about me at the start?',
            'What is one thing I do that always makes you smile?', 'Where would you take me if money did not matter?',
            'What is the sweetest thing I have ever done for you?', 'What is something you were nervous to tell me?',
        ]],
    ];

    public const DARE = [
        'friends' => ['Friends', [
            'Let the group choose your profile picture for the next hour.', 'Speak only in questions until your next turn.',
            'Do your best impression of someone in the room until we guess who it is.', 'Send "I know what you did" to the third person in your chats.',
            'Talk in slow motion for one minute.', 'Sing the chorus of the last song you listened to.', 'Let someone draw a moustache on you with a washable pen.',
            'Show the last photo in your gallery and tell its story.', 'Do 15 squats while saying the alphabet backwards.',
            'Eat a spoonful of something the group mixes from the kitchen (food only).', 'Read your last sent message out loud like a news reporter.',
            'Balance a book on your head and walk across the room twice.', 'Give a one-minute speech on why socks are important.',
            'Keep a straight face for a minute while everyone tries to make you laugh.',
        ]],
        'family' => ['Kids & family', [
            'Hop on one foot and say your full name five times.', 'Walk like a penguin to the door and back.', 'Act like a cat until your next turn.',
            'Say something nice about every person in the room.', 'Do your best robot dance for 30 seconds.', 'Try to lick your elbow.',
            'Make three different animal sounds and let everyone guess.', 'Pretend you are a statue until someone makes you laugh.',
            'Draw a picture with your eyes closed.', 'Tell a story using the words banana, rocket and grandma.',
            'Swap one piece of clothing with someone (jackets and hats count).', 'Speak like a pirate for two turns.',
        ]],
        'couples' => ['Couples', [
            'Give your partner three compliments without repeating a word.', 'Recreate your first photo together.', 'Write a two-line poem about your partner right now.',
            'Dance together to the next song that plays.', 'Let your partner style your hair.', 'Say "I love you" in three languages.',
            'Tell the story of how you met in 20 seconds.', 'Imitate how your partner acts when they are hungry.',
            'Plan a date for this week before the timer hits one minute.', 'Hold eye contact for 60 seconds without laughing.',
        ]],
    ];

    /** [option A, option B] */
    public const WOULD_YOU_RATHER = [
        'funny' => ['Funny', [
            ['always have to sing instead of speak', 'always have to dance instead of walk'], ['have spaghetti for hair', 'sweat maple syrup'],
            ['have a nose that glows when you lie', 'have ears that wiggle when you are happy'], ['sneeze confetti', 'cry glitter'],
            ['have a pet dinosaur the size of a cat', 'a pet cat the size of a dinosaur'], ['only be able to whisper', 'only be able to shout'],
            ['wear a clown wig every Monday', 'wear flippers every Friday'], ['fight one horse-sized duck', 'fight one hundred duck-sized horses'],
            ['have your thoughts appear above your head', 'have everyone hear your stomach rumble'], ['laugh at every sad moment', 'cry at every joke'],
            ['have fingers as long as your legs', 'legs as long as your fingers'], ['be followed by a duck forever', 'be followed by a tiny cloud forever'],
        ]],
        'kids' => ['For kids', [
            ['be able to fly', 'be able to talk to animals'], ['live in a treehouse', 'live in a castle'], ['eat ice cream for breakfast', 'eat pancakes for dinner'],
            ['have a robot friend', 'have a dragon friend'], ['be super fast', 'be super strong'], ['visit the moon', 'visit the bottom of the sea'],
            ['have three eyes', 'have three arms'], ['never brush your teeth again', 'never brush your hair again'],
            ['be the size of an ant', 'be the size of a giraffe'], ['have snow every day', 'have summer every day'],
            ['draw things that come alive', 'read books that come alive'], ['swim like a dolphin', 'climb like a monkey'],
        ]],
        'hard' => ['Hard choices', [
            ['know how your life story ends', 'know nothing and be surprised'], ['go back and fix one mistake', 'see one day of your future'],
            ['have more time', 'have more money'], ['lose all your old photos', 'never take a new photo again'],
            ['be the funniest person in the room', 'be the smartest person in the room'], ['never use the internet again', 'never travel again'],
            ['be famous but always busy', 'be unknown but always free'], ['forget every bad memory', 'remember every good one perfectly'],
            ['always say what you think', 'never be able to speak your mind'], ['work a job you love for low pay', 'work a job you dislike for high pay'],
            ['live 100 years in the past', 'live 100 years in the future'], ['be able to read minds', 'be able to pause time'],
        ]],
        'couples' => ['Couples', [
            ['have a big wedding', 'elope and travel for a month'], ['cook together every night', 'eat out every weekend'],
            ['get breakfast in bed', 'get a surprise day trip'], ['live by the beach', 'live in the mountains'],
            ['share one phone for a week', 'share one plate for a week'], ['relive your first date', 'skip ahead to your 25th anniversary'],
            ['get a handwritten letter', 'get a playlist made for you'], ['only watch films I choose', 'only eat food I cook'],
            ['dance in public with me', 'sing karaoke in public with me'], ['always be ten minutes early together', 'always be ten minutes late together'],
        ]],
        'work' => ['Office & class', [
            ['have a four-day week', 'have every day end at 2 pm'], ['give up coffee', 'give up your lunch break'],
            ['reply to every email in rhyme', 'attend every meeting standing on one leg'], ['work from home forever', 'work from a new city every month'],
            ['have a boss who talks too much', 'have a boss who never replies'], ['present to 500 strangers', 'present to 5 experts'],
            ['only type with one finger', 'only use a mouse with your other hand'], ['have free lunch every day', 'have free transport every day'],
        ]],
    ];

    public const NEVER_HAVE_I_EVER = [
        'friends' => ['Friends', [
            'pretended to be on a call to avoid someone', 'fallen asleep during a film I chose', 'sent a message to the wrong person',
            'laughed so hard that a drink came out of my nose', 'eaten food that fell on the floor', 'said "on my way" while still in bed',
            'waved back at someone who was not waving at me', 'walked into a glass door', 'forgotten a friend\'s birthday and blamed the internet',
            'liked a very old photo by accident', 'given someone wrong directions', 'worn the same outfit three days in a row',
            'taken more than 50 selfies to post one', 'said "I have read the terms" without reading them', 'pushed a door that said pull',
            'talked to myself in the mirror like I was in an interview',
        ]],
        'family' => ['Kids & family', [
            'hidden vegetables in a napkin', 'eaten dessert before dinner', 'built a pillow fort', 'pretended to be asleep', 'told a joke nobody understood',
            'put my shoes on the wrong feet', 'talked to a pet like a person', 'sung in the shower', 'drawn on a wall', 'lost a tooth in my food',
            'tried to stay awake all night', 'blamed the dog or cat',
        ]],
        'travel' => ['Travel & school', [
            'missed a bus or a flight', 'got lost while using a map app', 'packed far too many clothes', 'fallen asleep in class',
            'written homework on the way to school', 'eaten a whole packet of snacks before the trip started', 'slept through my stop', 'forgotten my passport or ID',
            'made a friend on a journey', 'copied a style I saw on holiday', 'raised my hand without knowing the answer', 'stayed up all night before an exam',
        ]],
    ];

    /** [A, B] */
    public const THIS_OR_THAT = [
        'food' => ['Food', [['Tea', 'Coffee'], ['Pizza', 'Burger'], ['Sweet', 'Salty'], ['Biryani', 'Pulao'], ['Mango', 'Strawberry'], ['Breakfast', 'Dinner'], ['Ice cream', 'Cake'], ['Street food', 'Restaurant'], ['Fries', 'Samosa'], ['Cook', 'Order in']]],
        'life' => ['Everyday life', [['Morning person', 'Night owl'], ['Call', 'Text'], ['Beach', 'Mountains'], ['Summer', 'Winter'], ['Books', 'Films'], ['City', 'Village'], ['Cats', 'Dogs'], ['Save', 'Spend'], ['Plan everything', 'Go with the flow'], ['Early', 'Late'], ['Window seat', 'Aisle seat'], ['Sneakers', 'Sandals']]],
        'fun' => ['Fun & games', [['Cricket', 'Football'], ['Chess', 'Ludo'], ['Android', 'iPhone'], ['Comedy', 'Horror'], ['Singing', 'Dancing'], ['Puzzle games', 'Racing games'], ['Selfie', 'Group photo'], ['Past', 'Future'], ['Invisible', 'Able to fly'], ['Big party', 'Small gathering']]],
    ];

    /** Reading lists: section => [heading, intro, items]. Item = string, or [front, answer]. */
    public const RIDDLES = [
        'easy' => ['Easy riddles for kids', 'Good first riddles for children from about 5.', [
            ['What has hands but cannot clap?', 'A clock'], ['What has a neck but no head?', 'A bottle'], ['What gets wetter the more it dries?', 'A towel'],
            ['What has teeth but cannot eat?', 'A comb'], ['What goes up but never comes down?', 'Your age'], ['What has one eye but cannot see?', 'A needle'],
            ['What has legs but cannot walk?', 'A table'], ['What can you catch but not throw?', 'A cold'], ['What has many keys but cannot open a door?', 'A piano'],
            ['What is full of holes but still holds water?', 'A sponge'], ['What has ears but cannot hear?', 'A cornfield'], ['What kind of room has no doors or windows?', 'A mushroom'],
        ]],
        'what-am-i' => ['What am I? riddles', 'Read the clues aloud and let everyone guess once.', [
            ['I am light as a feather, but even the strongest person cannot hold me for more than a few minutes. What am I?', 'Your breath'],
            ['I speak without a mouth and hear without ears. I come alive with the wind. What am I?', 'An echo'],
            ['I have cities but no houses, forests but no trees, and water but no fish. What am I?', 'A map'],
            ['I follow you all day and leave when it gets dark. What am I?', 'Your shadow'],
            ['I am always in front of you but you can never see me. What am I?', 'The future'],
            ['The more you take, the more you leave behind. What am I?', 'Footsteps'],
            ['I am tall when I am young and short when I am old. What am I?', 'A candle'],
            ['I have branches but no fruit, trunk or leaves. What am I?', 'A bank'],
            ['I can travel around the world while staying in one corner. What am I?', 'A stamp'],
            ['I belong to you, but other people use me more than you do. What am I?', 'Your name'],
        ]],
        'hard' => ['Hard riddles for adults', 'Take your time. Most of these hide the answer in the wording.', [
            ['A man pushes his car to a hotel and loses his fortune. What happened?', 'He is playing Monopoly'],
            ['What English word becomes shorter when you add two letters to it?', 'Short'],
            ['Two fathers and two sons go fishing. Each catches one fish, but they bring home only three. How?', 'They are a grandfather, a father and a son'],
            ['What occurs once in a minute, twice in a moment, but never in a thousand years?', 'The letter M'],
            ['A woman has seven daughters, and each daughter has one brother. How many children does she have?', 'Eight. All seven share the same brother'],
            ['You see a boat full of people, yet there is not a single person on board. How?', 'Everyone on board is married'],
            ['What can run but never walks, has a mouth but never talks, has a bed but never sleeps?', 'A river'],
            ['Forward I am heavy, backward I am not. What am I?', 'The word "ton"'],
            ['If you have me, you want to share me. If you share me, you no longer have me. What am I?', 'A secret'],
            ['A doctor gives you three pills and says to take one every half hour. How long do they last?', 'One hour: you take the first at once, then at 30 and 60 minutes'],
        ]],
        'maths' => ['Maths and logic riddles', 'No calculator needed, just careful reading.', [
            ['A bat and a ball cost 110 together. The bat costs 100 more than the ball. How much is the ball?', '5. The bat is then 105'],
            ['I am an odd number. Take away one letter and I become even. What number am I?', 'Seven'],
            ['How can you add eight 8s to make exactly 1,000?', '888 + 88 + 8 + 8 + 8'],
            ['When my brother was 4, I was half his age. Now he is 20. How old am I?', '18. The gap is always 2 years'],
            ['A lily patch doubles in size every day and covers the lake on day 48. When was it half covered?', 'Day 47'],
            ['If there are three apples and you take away two, how many do you have?', 'Two, the ones you took'],
            ['Some months have 30 days and some have 31. How many have 28?', 'All 12 of them'],
            ['What comes next: 1, 1, 2, 3, 5, 8?', '13. Each number is the sum of the two before it'],
        ]],
    ];

    public const JOKES = [
        'dad' => ['Dad jokes', 'Short, clean and guaranteed to make somebody groan.', [
            ['Why did the scarecrow win an award?', 'He was outstanding in his field.'], ['What do you call fake spaghetti?', 'An impasta.'],
            ['Why can\'t your nose be 12 inches long?', 'Because then it would be a foot.'], ['What do you call cheese that isn\'t yours?', 'Nacho cheese.'],
            ['Why did the coffee file a police report?', 'It got mugged.'], ['How do you organise a space party?', 'You planet.'],
            ['Why don\'t eggs tell jokes?', 'They would crack each other up.'], ['What did the ocean say to the beach?', 'Nothing, it just waved.'],
            ['Why did the bicycle fall over?', 'It was two-tired.'], ['What do you call a bear with no teeth?', 'A gummy bear.'],
            ['I used to be a banker.', 'Then I lost interest.'], ['What did one wall say to the other?', 'Meet you at the corner.'],
            ['Why are skeletons so calm?', 'Nothing gets under their skin.'], ['I\'m reading a book about anti-gravity.', 'It\'s impossible to put down.'],
        ]],
        'kids' => ['Jokes for kids', 'Easy to remember and safe for the classroom.', [
            ['What do you call a sleeping dinosaur?', 'A dino-snore.'], ['Why did the student eat his homework?', 'The teacher said it was a piece of cake.'],
            ['What do you get when you cross a snowman and a dog?', 'Frostbite.'], ['Why is six afraid of seven?', 'Because seven ate nine.'],
            ['What animal is always at a cricket match?', 'A bat.'], ['How do you make an octopus laugh?', 'With ten-tickles.'],
            ['Why did the banana go to the doctor?', 'It wasn\'t peeling well.'], ['What is a cat\'s favourite colour?', 'Purr-ple.'],
            ['Where do cows go for fun?', 'To the moo-vies.'], ['What do you call a fish without an eye?', 'A fsh.'],
            ['Why did the teddy bear say no to dessert?', 'It was already stuffed.'], ['What kind of tree fits in your hand?', 'A palm tree.'],
        ]],
        'knock' => ['Knock knock jokes', 'One person knocks, the other asks "Who\'s there?"', [
            ['Knock knock. Who\'s there? Lettuce. Lettuce who?', 'Lettuce in, it\'s cold out here!'], ['Knock knock. Who\'s there? Boo. Boo who?', 'Don\'t cry, it\'s only a joke.'],
            ['Knock knock. Who\'s there? Tank. Tank who?', 'You\'re welcome!'], ['Knock knock. Who\'s there? Olive. Olive who?', 'Olive you and I miss you.'],
            ['Knock knock. Who\'s there? Interrupting cow. Interrupting c...', 'MOO!'], ['Knock knock. Who\'s there? Nana. Nana who?', 'Nana your business.'],
            ['Knock knock. Who\'s there? Atch. Atch who?', 'Bless you!'], ['Knock knock. Who\'s there? Harry. Harry who?', 'Harry up and open the door!'],
            ['Knock knock. Who\'s there? Ice cream. Ice cream who?', 'Ice cream every time I see a spider!'], ['Knock knock. Who\'s there? Cows go. Cows go who?', 'No, cows go moo.'],
        ]],
        'work' => ['Office and tech jokes', 'For the team chat on a slow afternoon.', [
            ['Why do programmers prefer dark mode?', 'Because light attracts bugs.'], ['Why was the computer cold?', 'It left its Windows open.'],
            ['Why did the developer go broke?', 'He used up all his cache.'], ['Why did the computer show up late to work?', 'It had a hard drive.'],
            ['I told my boss three companies were after me and I needed a raise.', 'It was the gas, water and electricity companies.'],
            ['Why did the spreadsheet break up with the calculator?', 'It needed more space between the cells.'],
            ['There are 10 kinds of people in the world.', 'Those who understand binary and those who don\'t.'], ['What is a computer\'s favourite snack?', 'Microchips.'],
        ]],
    ];

    public const TONGUE_TWISTERS = [
        'easy' => ['Easy tongue twisters for kids', 'Say each one three times, a little faster every time.', [
            'She sells seashells by the seashore.', 'Red lorry, yellow lorry, red lorry, yellow lorry.', 'Fred fed Ted bread, and Ted fed Fred bread.',
            'Big black bug bit a big black bear.', 'Four fine fresh fish for you.', 'Toy boat, toy boat, toy boat.', 'Greek grapes, Greek grapes, Greek grapes.',
            'A big bug bit a bold bald bear and the bold bald bear bled badly.', 'Zebras zig and zebras zag.', 'Clean clams crammed in clean cans.',
        ]],
        'classic' => ['Classic tongue twisters', 'Traditional English rhymes that everyone gets wrong at speed.', [
            'Peter Piper picked a peck of pickled peppers. A peck of pickled peppers Peter Piper picked. If Peter Piper picked a peck of pickled peppers, where\'s the peck of pickled peppers Peter Piper picked?',
            'How much wood would a woodchuck chuck if a woodchuck could chuck wood?', 'Betty Botter bought some butter, but she said the butter\'s bitter. If I put it in my batter, it will make my batter bitter.',
            'I saw Susie sitting in a shoeshine shop.', 'Can you can a can as a canner can can a can?', 'Fuzzy Wuzzy was a bear. Fuzzy Wuzzy had no hair. Fuzzy Wuzzy wasn\'t very fuzzy, was he?',
            'I scream, you scream, we all scream for ice cream.', 'A proper copper coffee pot.',
        ]],
        'hard' => ['Hard tongue twisters', 'The sixth sheik is often called one of the hardest in English.', [
            'The sixth sick sheik\'s sixth sheep\'s sick.', 'Irish wristwatch, Swiss wristwatch.', 'Six sticky skeletons, six sticky skeletons.',
            'Which wristwatches are Swiss wristwatches?', 'Unique New York, you know you need unique New York.', 'Rural juror, rural juror, rural juror.',
            'Three free throws, three free throws.', 'He threw three free throws while the freed three fleas flew.', 'Specific Pacific, specific Pacific.', 'Truly rural, truly rural, truly rural.',
        ]],
        'practice' => ['Tongue twisters for clear speech', 'Each line trains one sound. Start slowly and keep every letter clear.', [
            'R: Round the rugged rocks the ragged rascal ran.', 'TH: The thirty-three thieves thought that they thrilled the throne throughout Thursday.',
            'L: Lucy likes light literature, and Larry likes long letters.', 'S: Sister Susie\'s sewing shirts for soldiers.', 'V and W: Very well, very well, very well, William.',
            'P: Pretty Polly placed a pile of paper plates.', 'CH and SH: Cheap ship trip, cheap ship trip.', 'F: Five frantic frogs fled from fifty fierce fishes.',
        ]],
    ];

    public const FACTS = [
        'animals' => ['Fun facts about animals', null, [
            'An octopus has three hearts and blue blood.', 'Wombats produce cube-shaped droppings.', 'A group of flamingos is called a flamboyance.',
            'Sharks appeared on Earth before trees did.', 'Sea otters often hold paws while they sleep so they do not drift apart.', 'A giraffe has seven neck bones, the same number as a human.',
            'Butterflies taste with their feet.', 'A hummingbird can fly backwards.', 'Cows have best friends and get stressed when they are separated.', 'The blue whale is the largest animal known to have ever lived.',
        ]],
        'space' => ['Fun facts about space', null, [
            'A day on Venus is longer than a year on Venus.', 'Sunlight takes a little over eight minutes to reach Earth.', 'Venus is the hottest planet, even though Mercury is closer to the Sun.',
            'Footprints on the Moon can last for millions of years because there is no wind or rain.', 'Saturn is less dense than water.', 'A year on Mercury is only 88 Earth days.',
            'Jupiter\'s Great Red Spot is a storm wider than Earth.', 'Sunsets on Mars look blue.',
        ]],
        'body' => ['Fun facts about the human body', null, [
            'Babies are born with more bones than adults, because some bones join together later. Adults have 206.', 'The smallest bone in your body is the stapes, inside your ear.',
            'Your stomach renews its lining every few days.', 'You cannot breathe and swallow at the same time.', 'Fingernails grow faster than toenails.',
            'Your skin is your largest organ.', 'Your body has enough iron to make a small nail.', 'Most people are slightly taller in the morning than in the evening.',
        ]],
        'world' => ['Fun facts about the world', null, [
            'Bananas are berries, but strawberries are not.', 'The Eiffel Tower grows by several centimetres in hot weather.', 'Canada has the longest coastline of any country.',
            'Teaching at Oxford began before the Aztec city of Tenochtitlan was founded.', 'Cleopatra lived closer in time to the Moon landing than to the building of the Great Pyramid.',
            'Russia covers 11 time zones.', 'Scotland\'s national animal is the unicorn.', 'The dot over the letters i and j is called a tittle.', 'Antarctica is the largest desert on Earth.', 'Honey stored well can last for years without spoiling.',
        ]],
        'pakistan' => ['Fun facts about Pakistan', null, [
            'K2, on the Pakistan–China border, is the second-highest mountain in the world at 8,611 metres.', 'Five of the world\'s fourteen peaks above 8,000 metres are in or on the border of Pakistan.',
            'Pakistan\'s national animal is the markhor, a wild goat with spiral horns.', 'Sialkot is world famous for making footballs, including match balls used at World Cups.',
            'Attabad Lake in Hunza did not exist before 2010. A landslide blocked the river and created it.', 'Mohenjo-daro in Sindh was a planned city with covered drains about 4,500 years ago.',
            'The Khewra Salt Mine in Punjab is one of the largest salt mines in the world.', 'The Karakoram Highway crosses into China at Khunjerab Pass, about 4,700 metres above sea level.',
        ]],
    ];

    public const CAPTIONS = [
        'selfie' => ['Instagram captions for selfies', null, [
            'Just me, being me.', 'Good light, better mood.', 'Proof that I left the house.', 'Main character for the next 24 hours.', 'Smiling because I ate well.', 'No filter, just sleep.',
            'Current status: thriving-ish.', 'Low effort, high confidence.', 'Took 47 tries. Worth it.', 'Soft smile, strong mind.',
        ]],
        'friends' => ['Captions with friends', null, [
            'The group chat, live and in person.', 'Same people, new stories.', 'We came, we laughed, we ordered dessert.', 'Friends who eat together stay together.', 'My favourite notifications, all in one photo.',
            'Not a phase, a friendship.', 'Older. Not wiser.', 'If you can read this, we were too loud.', 'Everyone needs one friend like us.', 'Plans that finally left the chat.',
        ]],
        'travel' => ['Travel captions', null, [
            'Lost, but the view is great.', 'Collecting places, not things.', 'Out of office, into the hills.', 'My phone has no signal and I have no complaints.', 'Somewhere between a map and a mistake.',
            'Roads first, plans later.', 'Took the long way on purpose.', 'Window seat, open mind.', 'New place, same hunger.', 'Sky did most of the work here.',
        ]],
        'attitude' => ['Attitude captions for boys and girls', null, [
            'Quiet moves, loud results.', 'I don\'t chase. I build.', 'Busy becoming, not explaining.', 'Kind, not weak.', 'My standards are not for sale.', 'Calm is my superpower.',
            'Still learning, still winning.', 'Less talk, more work.', 'Know your worth, then add tax.', 'You can copy the style, not the story.',
        ]],
        'short' => ['Short and one-word captions', null, ['Unbothered.', 'Golden.', 'Grateful.', 'Elsewhere.', 'Again, please.', 'Slow days.', 'Pause.', 'Bloom.', 'Homebody.', 'Finally.', 'Worth it.', 'Breathe.']],
        'photo-dump' => ['Photo dump captions', null, [
            'Evidence from this month.', 'Camera roll, unedited.', 'In no order, with no regrets.', 'Small moments, big folder.', 'Things that made me stop and look.', 'A month in ten frames.', 'Mostly food, some people.', 'Left these here so I remember.',
        ]],
    ];

    public const LOVE = [
        'wife' => ['Love messages for your wife', 'Simple lines that sound like you, not like a card shop.', [
            'You make ordinary days feel like something worth remembering. I love you.', 'Coming home to you is still the best part of my day.', 'You carry so much and still find time to smile at me. I see it, and I love you for it.',
            'If I had to choose again, I would find you sooner.', 'Our home is not the walls. It is your voice in the next room.', 'Thank you for being patient with me on the days I am not easy.', 'You are my favourite person to do nothing with.',
        ]],
        'husband' => ['Love messages for your husband', 'For the middle of a working day, or no reason at all.', [
            'You work so hard for us. I notice, even when I forget to say it.', 'Life feels lighter with you beside me.', 'You are my calm on loud days.', 'I still look for you first in every room.',
            'Thank you for making me laugh when I am trying to be angry.', 'You fixed more than the door handle this week. You fixed my whole mood.', 'My best decision still leaves his socks on the floor. I love you anyway.',
        ]],
        'long-distance' => ['Long distance love messages', 'For different cities and different time zones.', [
            'Different sky, same person on my mind.', 'I saved you the last story of my day. Call me when you wake up.', 'The distance is only a number. You are not.', 'One day this will be a story we tell from the same sofa.',
            'I miss you in small ways: the extra cup, the empty seat, the joke nobody else gets.', 'Every day apart is one day closer to the airport.',
        ]],
        'short' => ['Short love messages', 'Good for a status, a note in a lunch box or a quick text.', [
            'Still you. Always you.', 'You feel like home.', 'My heart knows your name.', 'I love you more than sleep, and I love sleep.', 'Eat something. I love you.', 'You + me = my favourite plan.', 'Thinking of you, as usual.', 'Forever sounds about right.',
        ]],
        'sorry' => ['Sorry messages for someone you love', 'Say what you did, then say what you will do.', [
            'I was wrong, and you deserved better from me. I am sorry.', 'I spoke in anger and hurt you. I am sorry, and I will listen before I answer next time.', 'I do not want to win the argument. I want us to be okay.',
            'I am sorry for going quiet. You did nothing wrong. Can we talk tonight?', 'I cannot undo yesterday, but I can do better today. I am sorry.',
        ]],
    ];

    public const JUMMA = [
        'family' => ['Jumma Mubarak messages for family', 'For parents, siblings and the family group.', [
            'Jumma Mubarak, Ammi and Abbu. May Allah keep you healthy and keep your duas over us always.', 'Jumma Mubarak to my whole family. May Allah bless our home with peace, patience and barakah.',
            'Jumma Mubarak! Please remember me in your duas today, as I remember you in mine.', 'May this Friday bring ease to every heart in our family. Jumma Mubarak.',
            'Jumma Mubarak from far away. The distance is long, but duas travel faster than any flight.', 'May Allah forgive us, guide our children and have mercy on our elders. Jumma Mubarak.',
        ]],
        'friends' => ['Jumma Mubarak messages for friends', 'Warm and short, for one friend or a group.', [
            'Jumma Mubarak, my friend. May Allah open a door for you that you have been praying for.', 'Wishing you a calm and blessed Friday. Jumma Mubarak!', 'Jumma Mubarak! May your worries be small and your blessings be many.',
            'A new Friday, a new chance to begin again. Jumma Mubarak.', 'Jumma Mubarak! May Allah accept your prayers and make your week easy.', 'May this blessed day bring peace to your heart and light to your home. Jumma Mubarak.',
        ]],
        'short' => ['Short Jumma Mubarak status lines', 'One line for WhatsApp status or a story.', [
            'Jumma Mubarak. Peace, prayers and gratitude.', 'It is Friday. Slow down and make dua.', 'Alhamdulillah for another Friday.', 'Jumma Mubarak to you and your family.', 'May Allah accept our duas today. Ameen.', 'Clean heart, quiet mind, blessed Friday.',
        ]],
        'dua' => ['Jumma wishes with a dua', 'Personal prayers in simple English.', [
            'O Allah, forgive our mistakes, heal those who are ill and bring ease to those in difficulty. Jumma Mubarak.', 'May Allah grant you halal rizq, good health and a heart that is content. Ameen. Jumma Mubarak.',
            'May Allah have mercy on those who are no longer with us and grant them Jannah. Ameen.', 'May Allah guide us, protect our families and keep us firm in our prayers. Ameen.',
        ]],
        'urdu' => ['Jumma Mubarak messages in Urdu', 'For elders and family groups.', [
            'جمعہ مبارک! اللہ آپ کو صحت، سکون اور خوشیاں عطا فرمائے۔ آمین', 'جمعہ مبارک! اپنی دعاؤں میں مجھے بھی یاد رکھیے گا۔', 'اللہ تعالیٰ ہم سب کی دعائیں قبول فرمائے۔ جمعہ مبارک!',
            'جمعہ مبارک! اللہ آپ کے گھر میں برکت اور دل میں سکون عطا فرمائے۔', 'یا اللہ! ہمارے والدین کو صحت اور لمبی عمر عطا فرما۔ آمین۔ جمعہ مبارک!',
        ]],
    ];

    public const SHAB_E_BARAT = [
        'forgiveness' => ['Shab e Barat messages asking for forgiveness', 'Send these to one person, not to a group.', [
            'If I hurt you this year, in words or in silence, please forgive me. Shab e Barat Mubarak.',
            'I have forgiven whatever there was between us. I hope you can forgive me too.',
            'Ammi, Abbu, forgive me for every time I answered back. Please keep me in your prayers tonight.',
            'Before I ask Allah to forgive me, I want to ask you. Please forgive my mistakes.',
            'We have not spoken for a while, and I am sorry for my part in it. May this night bring us closer.',
        ]],
        'family' => ['Shab e Barat wishes for family', 'For parents, siblings and the family group.', [
            'Shab e Barat Mubarak to my whole family. May Allah forgive us and keep our home together.',
            'May Allah give our parents health, long life and peace of heart. Ameen.',
            'Tonight I am praying for each of you by name. Shab e Barat Mubarak.',
            'I am far from home tonight, but my prayers are with all of you.',
            'May Allah guide our children and make them a comfort to our eyes. Ameen.',
        ]],
        'friends' => ['Shab e Barat wishes for friends', 'Warm and simple.', [
            'Shab e Barat Mubarak, my friend. May your heart be light and your prayers be heard.',
            'Remember me in your prayers tonight. You are already in mine.',
            'May Allah open the door you have been praying for. Shab e Barat Mubarak.',
            'A calm night, a clean heart and a fresh start. That is my wish for you.',
            'Thank you for being a friend who tells me the truth. May Allah bless you tonight.',
        ]],
        'departed' => ['Prayers for those who have passed away', 'For anyone who is missing someone tonight.', [
            'May Allah forgive those who are no longer with us and fill their graves with light. Ameen.',
            'I know you are missing your father tonight. I am praying for him too.',
            'O Allah, have mercy on our grandparents and everyone we have lost. Ameen.',
            'Some chairs in our home are empty, but nobody is missing from our prayers.',
        ]],
        'short' => ['Short Shab e Barat status lines', 'One line for WhatsApp status or a story.', [
            'Shab e Barat Mubarak. Forgive, and ask to be forgiven.',
            'A quiet night and a long list of prayers.',
            'O Allah, forgive us all. Ameen.',
            'Phone down, hands up. Shab e Barat Mubarak.',
            'Remember me in your prayers tonight.',
            'Ramadan is close. May Allah let us reach it.',
        ]],
        'urdu' => ['Shab e Barat messages in Urdu', 'For elders and family groups.', [
            'اگر کبھی میری کسی بات سے دل دکھا ہو تو معاف کر دیجیے۔ شبِ برات مبارک',
            'یا اللہ! ہماری، ہمارے والدین اور سب پیاروں کی مغفرت فرما۔ آمین',
            'آج کی رات دعاؤں میں ہمیں بھی یاد رکھیے۔',
            'رمضان قریب ہے، اللہ ہمیں خیریت سے رمضان تک پہنچائے۔',
            'یا اللہ! ہمارے والدین کو صحت اور لمبی عمر عطا فرما۔ آمین',
            'یا اللہ! تمام بیماروں کو شفا عطا فرما۔ آمین',
        ]],
    ];

    /** Shab e Meraj 2027 (night of 5 January). Own words; nothing here is presented as hadith. */
    public const SHAB_E_MERAJ = [
        'family' => ['For family', null, [
            'Shab e Meraj Mubarak. May Allah keep our family close to Him and close to each other.',
            'Ammi, Abbu, tonight my first dua is for you. May Allah give you health, ease and a long life.',
            'May this blessed night bring peace to our home and patience to our hearts. Shab e Meraj Mubarak.',
            'To my brothers and sisters: we argue all year, but tonight every one of you is in my duas.',
            'Far from home tonight, but not far from your prayers, I hope. Shab e Meraj Mubarak to everyone.',
        ]],
        'friends' => ['For friends', null, [
            'Shab e Meraj Mubarak, my friend. May Allah open the door you have been knocking on for so long.',
            'If you are awake tonight, keep a small dua for me. I will do the same for you.',
            'May the worry you never talk about become easy after tonight. Ameen.',
            'Shab e Meraj Mubarak. May Allah give you more than you asked for and better than you planned.',
            'You asked me to pray for your exam, your job and your peace of mind. All three are on my list tonight.',
        ]],
        'status' => ['Short lines for status', null, [
            'Shab e Meraj Mubarak 🌙', 'A night to remember where prayer came from.', 'Tonight: less phone, more dua.',
            'After the hardest year came the greatest journey.', 'Every sajdah is a step closer.', 'Remember me in your duas tonight.',
        ]],
        'prayer' => ['A reminder about prayer', 'The five daily prayers are linked to this night, so many families use it to start again.', [
            'The five daily prayers are the gift of this night. Let us begin again with the next one.',
            'Missed many prayers? So did many of us. Fajr is a few hours away, and it is a good place to start.',
            'Shab e Meraj comes once a year. Its gift comes five times a day.',
            'Teach a child one thing tonight: we can talk to Allah five times every day.',
        ]],
        'urdu' => ['Shab e Meraj messages in Urdu', null, [
            'شبِ معراج مبارک! اللہ تعالیٰ ہماری دعائیں قبول فرمائے۔ آمین',
            'اس مبارک رات اپنی دعاؤں میں ہمیں بھی یاد رکھیے۔',
            'پانچ وقت کی نماز اس رات کا تحفہ ہے۔ آئیے، اگلی نماز سے نئی شروعات کریں۔',
            'امی ابو! آج کی رات میری پہلی دعا آپ کے لیے ہے۔ اللہ آپ کو صحت اور لمبی عمر دے۔',
            'اللہ کرے یہ رات آپ کے گھر میں سکون، رحمت اور برکت لے کر آئے۔ شبِ معراج مبارک',
            'یا اللہ! ہمیں نماز کا پابند بنا اور ہمارے دلوں کو سکون عطا فرما۔ آمین',
        ]],
    ];

    /** Urdu riddles [question, answer]. The Khusrau set is traditional and only attributed to him. */
    public const PAHELIYAN = [
        'bachon-ke-liye' => ['بچوں کے لیے آسان پہیلیاں (for kids)', 'Easy ones for children from about age 5.', [
            ['میرے پاس سوئیاں ہیں مگر میں سلائی نہیں کرتی۔ بتاؤ میں کون ہوں؟', 'گھڑی (clock)'],
            ['وہ کون سی چیز ہے جسے توڑے بغیر کھایا نہیں جا سکتا؟', 'انڈا (egg)'],
            ['دانت بہت ہیں مگر کاٹتی نہیں، روز صبح بالوں میں چلتی ہوں۔', 'کنگھی (comb)'],
            ['ہرا گھر، لال کمرہ، اندر کالے کالے مہمان۔', 'تربوز (watermelon)'],
            ['دوسروں کو خشک کرتا ہوں اور خود گیلا ہو جاتا ہوں۔', 'تولیہ (towel)'],
            ['ایک ٹانگ پر کھڑی رہتی ہوں، بارش میں کھل جاتی ہوں۔', 'چھتری (umbrella)'],
            ['رات کو نکلتا ہوں، کبھی پورا، کبھی آدھا اور کبھی غائب۔', 'چاند (moon)'],
            ['نہ پر ہیں نہ ٹانگیں، پھر بھی آسمان پر اڑتی ہوں۔ ڈور کٹ جائے تو کھو جاتی ہوں۔', 'پتنگ (kite)'],
            ['گلا ہے مگر سر نہیں، بازو ہیں مگر ہاتھ نہیں۔', 'قمیص (shirt)'],
            ['بولتی نہیں، پھر بھی بہت کچھ سکھاتی ہوں۔ مجھے کھولو تو کہانیاں نکلتی ہیں۔', 'کتاب (book)'],
            ['اپنا گھر پیٹھ پر اٹھائے پھرتا ہوں اور کبھی جلدی نہیں کرتا۔', 'کچھوا (tortoise)'],
        ]],
        'mushkil' => ['بڑوں کے لیے مشکل پہیلیاں (for adults)', 'Think twice before you open the answer.', [
            ['اس میں سے جتنا نکالو، یہ اتنا ہی بڑا ہوتا جاتا ہے۔', 'گڑھا (hole)'],
            ['وہ کیا ہے جو آپ کا ہے مگر دوسرے اسے آپ سے زیادہ استعمال کرتے ہیں؟', 'آپ کا نام (your name)'],
            ['وہ کیا ہے جس کا نام لیتے ہی وہ ٹوٹ جاتی ہے؟', 'خاموشی (silence)'],
            ['ہمیشہ آنے والا ہوتا ہے مگر کبھی آتا نہیں۔', 'آنے والا کل (tomorrow)'],
            ['روشنی میں ساتھ چلتا ہے، اندھیرے میں ساتھ چھوڑ دیتا ہے۔', 'سایہ (shadow)'],
            ['شہر ہیں مگر گھر نہیں، دریا ہیں مگر پانی نہیں، سڑکیں ہیں مگر گاڑیاں نہیں۔', 'نقشہ (map)'],
            ['وہ کون سی دولت ہے جو بانٹنے سے بڑھتی ہے؟', 'علم (knowledge)'],
            ['ہر سال اوپر جاتی ہے، نیچے کبھی نہیں آتی۔', 'عمر (age)'],
            ['پر نہیں مگر اڑ جاتا ہے، ایک بار چلا جائے تو واپس نہیں آتا۔', 'وقت (time)'],
            ['پانی سے بنتی ہوں اور پانی ہی میں گم ہو جاتی ہوں۔', 'برف (ice)'],
            ['دو باپ اور دو بیٹے تھے۔ تین سیب تھے، پھر بھی سب کو ایک ایک پورا سیب ملا۔ کیسے؟', 'وہ تین لوگ تھے: دادا، باپ اور بیٹا (grandfather, father and son)'],
        ]],
        'mazahiya' => ['مزاحیہ پہیلیاں (funny)', 'Trick questions. The answer is sillier than you think.', [
            ['ہاتھی کو فریج میں کیسے رکھیں گے؟', 'فریج کھولیں، ہاتھی رکھیں، فریج بند کر دیں۔'],
            ['اب زرافے کو فریج میں کیسے رکھیں گے؟', 'پہلے ہاتھی کو باہر نکالیں، پھر زرافہ رکھیں۔'],
            ['لوگ کس مہینے میں سب سے کم سوتے ہیں؟', 'فروری میں، کیونکہ اس میں دن ہی سب سے کم ہوتے ہیں۔'],
            ['وہ کون سا سوال ہے جس کا جواب کبھی سچ میں ”ہاں“ نہیں ہو سکتا؟', '”کیا آپ سو رہے ہیں؟“'],
            ['درخت پر دس چڑیاں بیٹھی تھیں۔ شکاری نے ایک کو گولی ماری۔ درخت پر کتنی رہ گئیں؟', 'ایک بھی نہیں۔ آواز سن کر سب اڑ گئیں۔'],
            ['ایک آدمی بارش میں بغیر چھتری کے چلا مگر اس کا ایک بال بھی گیلا نہ ہوا۔ کیوں؟', 'کیونکہ وہ گنجا تھا۔'],
            ['نیلے سمندر میں لال پتھر پھینکیں تو کیا ہو گا؟', 'پتھر گیلا ہو جائے گا۔'],
            ['آدھا سیب بالکل کس چیز جیسا دکھتا ہے؟', 'دوسرے آدھے سیب جیسا۔'],
            ['چائے میں چینی کس ہاتھ سے ہلانی چاہیے؟', 'کسی ہاتھ سے نہیں، چمچ سے۔'],
        ]],
        'hisab' => ['حساب کی پہیلیاں (maths)', 'Good for class. Most need careful reading, not a calculator.', [
            ['ایک کسان کے پاس 17 بھیڑیں تھیں۔ 9 کے سوا سب بھاگ گئیں۔ کتنی بچیں؟', '9 بھیڑیں'],
            ['ایک کلو روئی بھاری ہے یا ایک کلو لوہا؟', 'دونوں برابر ہیں، دونوں ایک ایک کلو ہیں۔'],
            ['علی کے پانچ بھائی ہیں اور ہر بھائی کی ایک ہی بہن ہے۔ کل کتنے بہن بھائی ہیں؟', '7 (علی، پانچ بھائی اور ایک بہن)'],
            ['3 بلیاں 3 منٹ میں 3 چوہے پکڑتی ہیں۔ 100 بلیاں 100 چوہے کتنی دیر میں پکڑیں گی؟', '3 منٹ میں'],
            ['سال کے کتنے مہینوں میں 28 دن ہوتے ہیں؟', 'سب 12 مہینوں میں۔ کم از کم 28 دن ہر مہینے میں ہوتے ہیں۔'],
            ['میز پر 6 سیب ہیں۔ آپ نے 4 اٹھا لیے۔ اب آپ کے پاس کتنے سیب ہیں؟', '4، وہی جو آپ نے اٹھائے۔'],
            ['ایک گھونگھا 10 فٹ گہرے کنویں میں ہے۔ دن میں 3 فٹ چڑھتا ہے اور رات کو 2 فٹ پھسل جاتا ہے۔ کس دن باہر نکلے گا؟', 'آٹھویں دن۔ سات دن بعد وہ 7 فٹ پر ہوگا، پھر 3 فٹ چڑھ کر باہر نکل آئے گا۔'],
        ]],
        'ameer-khusrau' => ['امیر خسرو کی پہیلیاں (classic)', 'Traditional riddles that people credit to Amir Khusrau (1253–1325). The wording changes from one book to another.', [
            ['ایک تھال موتی سے بھرا، سب کے سر پر اوندھا دھرا۔ چاروں اور وہ تھالی پھرے، موتی اس سے ایک نہ گرے۔', 'آسمان (the sky and its stars)'],
            ['بالا تھا جب سب کو بھایا، بڑا ہوا کچھ کام نہ آیا۔ خسرو کہہ دیا اس کا ناؤں، بوجھو نہیں تو چھوڑو گاؤں۔', 'دِیا (oil lamp)۔ لفظ ”دیا“ پہیلی ہی میں موجود ہے۔'],
            ['بیسوں کا سر کاٹ لیا، نہ مارا نہ خون کیا۔', 'ناخن (nails, all twenty of them)'],
            ['ایک گنی نے یہ گن کینا، ہریل پنجرے میں دے دینا۔ دیکھو جادوگر کا کمال، ڈالے ہرا نکالے لال۔', 'پان (betel leaf)'],
        ]],
    ];
}
