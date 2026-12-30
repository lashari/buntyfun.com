<?php

namespace App\Content;

/**
 * Search titles and descriptions for the AI Fun tools (12-30-2026).
 * Each one names what is different here (Urdu or Roman Urdu, clean, WhatsApp-ready, free with no sign-up)
 * and stays under ~60 characters (title) and ~155 characters (description), so Google shows all of it.
 * A tool missing here keeps the old generic text.
 */
class AiToolSeo
{
    public const PAGES = [
        'joke-generator' => [
            'title' => 'Clean Joke Generator: Free Jokes in English or Urdu',
            'description' => 'Type a topic and get a clean, family-safe joke in seconds, in English, Urdu or Roman Urdu. Copy it or share it on WhatsApp. Free, no sign-up.',
        ],
        'pickup-line-generator' => [
            'title' => 'Pickup Line Generator: Cute, Funny & Clean Lines',
            'description' => 'Get a cute, funny or cheesy pickup line for any name or interest, never rude. Works in English and Roman Urdu. Copy and send. Free, no sign-up.',
        ],
        'birthday-message-generator' => [
            'title' => 'Birthday Message Generator: English & Urdu, Free',
            'description' => 'Write a personal birthday message for Ammi, Abbu, a friend or a colleague. Add a detail and pick English or Urdu. Ready for WhatsApp or a card.',
        ],
        'greeting-generator' => [
            'title' => 'Greeting Message Generator: Eid, Jummah & More',
            'description' => 'A warm greeting for Eid, Ramadan, Jummah, a new job or any day, in English or Urdu. Type who it is for and copy it in seconds. Free, no sign-up.',
        ],
        'story-generator' => [
            'title' => 'Funny Story Generator for Kids and Friends, Free',
            'description' => 'Turn a few words into a short, silly story that is safe for kids, in English or Urdu. Read it aloud at bedtime or share it. Free, no sign-up.',
        ],
        'roast-generator' => [
            'title' => 'Friendly Roast Generator: Funny, Never Mean',
            'description' => 'A light, good-natured roast for a friend or sibling that makes them laugh, not cry. English or Roman Urdu. Copy it in one tap. Free, no sign-up.',
        ],
        'caption-generator' => [
            'title' => 'Instagram Caption Generator: Funny & Short, Free',
            'description' => 'A short, witty caption for your photo, trip or Eid outfit, in English or Roman Urdu. Type what is in the picture and copy the line. Free.',
        ],
        'nickname-generator' => [
            'title' => 'Nickname Generator: Cute Names From Any Name',
            'description' => 'Fun, cute nicknames from a name, a hobby or a trait, for friends, siblings or your little one. English or Urdu ideas. Free, no sign-up.',
        ],
        'bio-generator' => [
            'title' => 'Instagram Bio Generator: Short Bios in Seconds',
            'description' => 'A short, punchy bio for Instagram, TikTok or WhatsApp About, in English or Roman Urdu. Say who you are and what you like, then copy it.',
        ],
        'challenge-generator' => [
            'title' => 'Random Challenge Generator: Safe Fun Dares',
            'description' => 'A fun, safe challenge for today, a party or a family game night. Type who is playing and get one in seconds. Free, no sign-up.',
        ],
    ];

    public static function title(string $slug, string $fallback): string
    {
        return self::PAGES[$slug]['title'] ?? $fallback;
    }

    public static function description(string $slug, string $fallback): string
    {
        return self::PAGES[$slug]['description'] ?? $fallback;
    }
}
