<?php

/*
 * Pre-generated Urdu recordings (App\Support\UrduVoice). A voice plays on the site only after native Urdu
 * listeners approved it in the blind review (docs/URDU-VOICE.md): an Urdu voice is never shown just because
 * it can read Urdu script. Comma list in .env, e.g. URDU_VOICES_APPROVED=female,male. Empty = none approved,
 * so Urdu falls back to a real Urdu device voice (ur-PK first) or is not read at all.
 */
return [
    'approved' => array_values(array_intersect(['female', 'male'], array_map('trim', explode(',', (string) env('URDU_VOICES_APPROVED', ''))))),

    // Shown next to the female/male menu. Says what the voice is; "Pakistani" only if the review says so.
    'credit' => env('URDU_VOICE_CREDIT', 'AI voice (AI4Bharat Indic Parler-TTS), approved by native Urdu listeners'),
];
