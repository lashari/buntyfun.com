<?php

namespace App\Content;

/** Small good deeds for /fun/ramadan-bingo. A card takes 24 of a list, so each list needs well over 24. Keep every line under 40 characters. */
class RamadanDeeds
{
    public const SETS = [
        'family' => ['Family', [
            'Eat sehri together', 'Set the iftar table', 'Share food with a neighbour', 'Call a relative you miss', 'Read one page of Quran', 'Pray together as a family',
            'Say sorry first', 'Give to charity', 'Make dua for someone who is ill', 'Leave your phone alone for an hour', 'Wash the iftar dishes', 'Thank the person who cooked',
            'Learn one of the 99 Names', 'Smile at everyone today', 'Help clean the house', 'Give water to birds or animals', 'Send dates to a friend', 'Tell a story of a prophet',
            'Go to taraweeh together', 'Invite a guest for iftar', 'Pray on time all day', 'No grumbling all day', 'Write down 3 blessings', 'Carry a bag for someone',
            'Learn a short dua by heart', 'Listen to Quran for 10 minutes', 'Give away clothes you do not need', 'Visit or call an elder', 'Waste no food today', 'Say a kind word to each person',
            'Plan your Eid gifts early', 'Forgive someone',
        ]],
        'kids' => ['Kids', [
            'Help set the iftar table', 'Wake up for sehri', 'Say salam to everyone at home', 'Share a toy', 'Put a coin in the charity box', 'Learn a short surah',
            'Draw a crescent moon', 'Say Bismillah before eating', 'Help your mother or father', 'Tidy your room', 'Give water to a bird', 'Say thank you 5 times',
            'Learn the iftar dua', 'Make a Ramadan card', 'Pray with your family', 'Try a half-day fast', 'Tell the truth all day', 'Be kind to your brother or sister',
            'Hand out the dates', 'Say tasbih 33 times', 'Read a story about a prophet', 'Look for the moon', 'Call Grandma or Grandpa', 'Pick up litter',
            'Finish your plate', 'No shouting today', 'Make dua for a friend', 'Learn one of the 99 Names', 'Fill the water glasses', 'Say sorry if you hurt someone',
            'Make a paper lantern', 'Give someone a hug',
        ]],
        'adults' => ['Friends and work', [
            'Read one juz', 'Pray Fajr on time', 'Pray taraweeh', 'Give charity in secret', 'Pay for an iftar', 'Reply with patience',
            'No gossip today', 'Work out your zakat', 'Pray tahajjud once', 'Drink enough water at night', 'Sleep early', 'Call an old friend',
            'Send food to a guard or driver', 'Skip social media until iftar', 'Learn the meaning of a surah', 'Pray two extra rakats', 'Feed a fasting person', 'Pay back a loan',
            'Make dua for your parents', 'Ask Allah to forgive you', 'Cook for someone else', 'Finish a task you kept putting off', 'Forgive an old argument', 'Help a colleague',
            'Listen to a short lecture', 'Eat a simple iftar', 'Visit someone who is ill', 'Write your duas for the last ten nights', 'Give up one bad habit', 'Thank someone at home',
            'Walk to the mosque', 'Donate blood or books',
        ]],
    ];
}
