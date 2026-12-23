<?php

namespace App\Content;

/** Quote topics (/quotes/topic/{key}). QuoteSlate tags map onto these; intro text is BuntyFun's own. */
class QuoteTopics
{
    public const MIN_FOR_INDEX = 10;

    public const ALL = [
        'motivation' => ['Motivational Quotes', 'Short lines to get you moving when work, study or training feels hard. Read one before an exam or a long day, or send one to a friend who needs a push.'],
        'inspiration' => ['Inspirational Quotes', 'Words from writers, thinkers and leaders about dreaming big and starting anyway. Good for captions, notebooks and morning messages.'],
        'wisdom' => ['Wisdom Quotes', 'Old and new sayings about living well, thinking clearly and learning from mistakes, from philosophers such as Confucius, Laozi and Marcus Aurelius to modern writers.'],
        'life' => ['Life Quotes', 'Quotes about everyday life: time, choices, family, change and finding meaning in ordinary days.'],
        'happiness' => ['Happiness Quotes', 'What makes people happy, according to the people who thought about it most. Many of these say happiness comes from gratitude and giving, not from having more.'],
        'love' => ['Love Quotes', 'Quotes about love in all its forms: between family, friends and partners, and kindness to strangers.'],
        'friendship' => ['Friendship Quotes', 'Lines about true friends, loyalty and the people who stay. Perfect to send to a best friend or write in a card.'],
        'success' => ['Success Quotes', 'What successful people said about hard work, failure, discipline and not giving up.'],
        'resilience' => ['Resilience Quotes', 'For tough times: quotes about getting back up, staying strong and growing through difficulty.'],
        'hope' => ['Hope Quotes', 'Quotes about hope, patience and better days ahead.'],
        'change' => ['Change Quotes', 'On starting again, adapting and making change happen in your own life.'],
        'courage' => ['Courage Quotes', 'Brave words about facing fear, speaking up and doing the right thing.'],
        'leadership' => ['Leadership Quotes', 'Quotes on leading people, teams and yourself: responsibility, vision and setting an example.'],
        'knowledge' => ['Knowledge and Learning Quotes', 'On books, reading, teaching and curiosity, from Francis Bacon and Thomas Jefferson to Emerson. Good for students, teachers and school noticeboards.'],
        'justice' => ['Justice Quotes', 'Quotes about fairness, truth and standing up for others.'],
        'mindfulness' => ['Mindfulness Quotes', 'Calm words about the present moment, patience and a quiet mind.'],
        'growth' => ['Personal Growth Quotes', 'On becoming a better version of yourself, one small step at a time.'],
        'purpose' => ['Purpose Quotes', 'On finding your reason, your work and what matters most.'],
        'integrity' => ['Integrity Quotes', 'Quotes about honesty, conscience and character: telling the truth, and doing the right thing when nobody is looking.'],
        'kindness' => ['Kindness and Empathy Quotes', 'On empathy, forgiveness, mercy and saying thank you, from Shakespeare, Dickens, George Eliot and others who wrote about treating people well.'],
        'patience' => ['Patience Quotes', 'On patience, perseverance and waiting for the right time.'],
        'creativity' => ['Creativity Quotes', 'On imagination, new ideas and the work of making things, in the words of poets, critics and novelists.'],
        'fear' => ['Quotes About Fear and Anger', 'Wise words on handling fear, anger and strong emotions.'],
    ];

    /** How to use the quotes on a topic page, in our own words. */
    public const MORE = [
        'motivation' => ['Pick one line, not ten. Write it where you will see it at the hard moment: inside your notebook, on the phone lock screen, or on the wall above your desk.', 'For a student before an exam, choose a line about steady work instead of winning. It gives them something to do tonight, and it does not add pressure.'],
        'inspiration' => ['These work well at the start of something: a new term, a new job, the first page of a diary. Read the line, then write one sentence of your own under it.', 'If you are speaking at a school assembly, say the quote slowly, tell one small story that proves it, and stop there.'],
        'wisdom' => ['Old sayings are short because people had to remember them. Many of the oldest ones here reached us through translation, so do not worry if you find another version with different words.', 'For an essay, one line of wisdom near the end is usually enough. Explain in your own words why you agree, or why you do not.'],
        'life' => ['Good for a birthday card, a farewell or a quiet evening message. Think about the person first: a line about time means one thing to a grandfather and another to a student.', 'If someone is going through a sad time, send a short line with your own words next to it. A quote alone can feel cold.'],
        'happiness' => ['Use these for morning messages, captions under family photos and thank-you notes.', 'Look closely and you will see that most of the writers agree: happiness is described as a habit, or something you share, much more than something you buy.'],
        'love' => ['Love here also means parents, children and friends, so read the whole line before you send it to someone.', 'For a wedding card or an anniversary, add the couple\'s names and one memory. That turns a famous line into your own.'],
        'friendship' => ['Send one to an old friend you have not talked to for a while. It is an easy way to say hello again.', 'For a card, a short and slightly funny line is often better than a deep one. Friends know when you are being too serious.'],
        'success' => ['Many of these are really about failing and trying again, so they suit result days, good or bad.', 'In a job interview or a CV, use a quote only if you can tell a true story from your own work that matches it.'],
        'resilience' => ['Choose gently. For someone who has just had bad news, "I am here" is better than any quote. These lines help more in the weeks after.', 'They also suit athletes, students repeating an exam, and anyone starting over.'],
        'hope' => ['Hope quotes go well with prayers, get-well messages and the last days of a hard year.', 'Keep it short. One clear line with a name at the start feels personal: "Sara, this made me think of you."'],
        'change' => ['Useful for a goodbye party, a move to a new city, or the first of January.', 'If you want to change a habit, put the quote next to a very small action for today.'],
        'fear' => ['Read these before a speech, a driving test or a difficult talk. Most of them say the same thing: feel afraid, and take the step anyway.', 'The lines about anger are good to read when you are calm. That is when they stay in the mind.'],
        'purpose' => ['Good for final-year students and for people thinking about a new career.', 'Try this: pick two quotes that disagree with each other, and write down which one sounds more like you.'],
        'courage' => ['Use one in a speech about someone brave in your own family or city. A known face makes the line stronger.', 'Courage here is often quiet: telling the truth, saying sorry, or asking for help.'],
        'leadership' => ['For a team meeting, one line on the first slide is enough. Then say what it means for this week\'s work.', 'Teachers and class monitors can use them too. Most are about setting an example, not about giving orders.'],
        'mindfulness' => ['Read one line slowly, breathe, and read it again. That is the whole exercise.', 'They suit the end of the day better than the morning rush.'],
        'growth' => ['Choose one for the month and write it at the top of your planner. Look at it again on the last day and see what changed.', 'They are also good for a teacher\'s note at the end of a report card.'],
        'justice' => ['Good for debates and essays. Say who said it, where and when, because in a debate somebody will ask.', 'For a Pakistani example, see the lines on justice and equal citizens on our Quaid-e-Azam quotes page.'],
        'patience' => ['Send one to a friend who is waiting: for a result, a visa, a job or a baby.', 'Patience in these lines is active. Most of the writers mean working and waiting together.'],
        'knowledge' => ['For a classroom wall or a library corner, choose one about books and one about curiosity, and change them every month.', 'In an essay, write the name of the book with the quote. Most lines at the top of this page show where they come from, so you can copy that too.'],
        'integrity' => ['Good for a school assembly on honesty, a character certificate or the first page of an office handbook.', 'Do not send one of these to somebody you are angry with. A line about truth sounds like an accusation when it arrives in the middle of an argument.'],
        'creativity' => ['Stuck on a drawing, a story or a project? Read two or three, close the page, and make something bad on purpose for ten minutes. Starting is the hard part.', 'They also suit art class displays, portfolios and the back page of a school magazine.'],
        'kindness' => ['Add one to a thank-you note for a teacher, a nurse or a neighbour, and say exactly what they did for you.', 'If you want to say sorry, use your own words first. The quote can come after them.'],
    ];

    /** QuoteSlate tag → our topic. */
    public const MAP = [
        'empathy' => 'kindness', 'gratitude' => 'kindness', 'forgiveness' => 'kindness', 'humility' => 'wisdom', 'harmony' => 'mindfulness',
        'self-reflection' => 'wisdom', 'perseverance' => 'patience', 'anger' => 'fear', 'general' => 'wisdom',
    ];

    public static function topicFor(array $tags): string
    {
        foreach ($tags as $t) {
            $t = self::MAP[$t] ?? $t;
            if (isset(self::ALL[$t])) {
                return $t;
            }
        }

        return 'wisdom';
    }

    public static function label(string $topic): string
    {
        return self::ALL[$topic][0] ?? ucfirst($topic).' Quotes';
    }
}
