<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/**
 * Pre-generated Urdu voice recordings (Indic Parler-TTS by AI4Bharat, Apache-2.0), female + male.
 * Files live on the public disk at tts/<voice>/<sha1>.m4a, where sha1 is of the whitespace-normalised text —
 * the same key the generator (dev-tools/urdu-tts/batch.py) uses. Edited text simply has no file until re-voiced.
 */
class UrduVoice
{
    public const VOICES = ['female' => 'Female', 'male' => 'Male'];

    public static function key(string $text): string
    {
        // \x0B, not \v: in PCRE \v is "any vertical space" and, without /u, matches byte 0x85 inside Urdu letters
        // (م = D9 85), which corrupted the key. Same set as Python's [ \t\n\r\f\v] in dev-tools/urdu-tts.
        return sha1(trim(preg_replace('/[ \t\n\r\f\x0B]+/u', ' ', $text)));
    }

    /** Voices native Urdu listeners approved (config/urdu_voice.php); unreviewed recordings never play. */
    public static function approved(): array
    {
        return array_values(array_intersect(array_keys(self::VOICES), (array) config('urdu_voice.approved', [])));
    }

    /** ['female' => url, 'male' => url] for the approved voices that exist, or null. */
    public static function src(string $text): ?array
    {
        if (trim($text) === '') {
            return null;
        }
        $disk = Storage::disk('public');
        $k = self::key($text);
        $out = [];
        foreach (self::approved() as $v) {
            if ($disk->exists("tts/{$v}/{$k}.m4a")) {
                $out[$v] = $disk->url("tts/{$v}/{$k}.m4a");
            }
        }

        return $out ?: null;
    }
}
