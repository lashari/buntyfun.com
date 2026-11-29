# Urdu voice: how BuntyFun reads Urdu aloud

Goal: a native Urdu listener should hear **natural Pakistani Urdu**, not English-accented or robotic Urdu.
A voice is chosen because it *sounds* Pakistani Urdu, never just because it can read Urdu script.

## Order the site uses (Urdu)

1. **Approved recording.** A pre-made female/male recording (`App\Support\UrduVoice`), but only for voices
   listed in `URDU_VOICES_APPROVED` (`config/urdu_voice.php`). That happens after the blind native-listener review
   below. Unreviewed recordings never play.
2. **Device voice tagged `ur-PK`**, labelled "Urdu (Pakistan)" (e.g. Microsoft Edge's Uzma / Asad natural voices,
   if Edge lists them, and Android Google TTS where present).
3. **Other real Urdu device voices** (`ur-IN` …), labelled with the region from their own language tag.
4. **Nothing.** The Listen button is hidden. On `/listen` the page says the Urdu lines are skipped
   "we do not read Urdu with an English or robotic voice".

Never used for Urdu: English voices, Hindi voices (`hi-*`), and the old built-in eSpeak NG voice.
Labels come from the voice's language tag only. A voice is called Pakistani only if it is tagged `-PK`,
or, for recordings, if native listeners judged it so.

**Arabic / Quran stay separate.** Quran verses play only real reciters (unaltered audio, no computer voice).
Arabic duas and names use only Arabic (`ar-*`) device voices or uploaded recordings, never an Urdu or
English voice. Mixed text is split by script, so each part gets its own language's voice.

## Why eSpeak was removed (11-26-2026)

The built-in eSpeak NG Urdu voice (rule-based formant synthesis) was what sounded English-accented.
Objective check: each clip was transcribed by AI4Bharat IndicConformer Urdu (MIT, a strong Urdu speech
recogniser), then compared with the text it was meant to say. Human read speech scores about 13–25 % word
errors on this recogniser (its published Kathbath/FLEURS results), so much higher numbers mean mispronunciation.

| Engine | Mean character error | Mean word error | Example: "محمد، فاطمہ، عائشہ، حسن" heard as |
|---|---|---|---|
| eSpeak NG (old built-in) | 42 % | 78 % | "محمل فمہ ااشہ کو کفیل" |
| Indic Parler-TTS female | 20 % | 39 % | "محمد فاطمہ عائشہ حسن حسین زینب عمر" ✅ |
| Indic Parler-TTS male | 21 % | 39 % | "محمد فاطمہ عائشہ حسام سینب عمر" (حسن حسین merged) |

The recogniser measures **intelligibility, not accent**. It cannot tell Pakistani from Indian Urdu.
Accent is decided only by native listeners (below).
After cutting the babble (`eval/trim.py`: the recogniser's letter timings are matched to the text and the clip is cut 0.25 s after the
last intended letter): **female 12.5 % CER, male 17.6 %**. 18 of 24 clips were cut, 4 left whole as "manual" (ending unclear).
Making each sentence separately (to stop babble after every ۔) did not help, so clips stay one per line, trimmed.
Every recording must pass this check before it is published (reject or regenerate above ~15 % CER).
Part of Parler's error is the extra babble at the end of clips (e.g. "…خوش رکھے **ریکرڈ**"); the words themselves are mostly right.
Test set and scripts: `~/dev-tools/urdu-tts/eval/` (`samples.json` = 12 lines: everyday speech, a question, a wish,
Islamic names, Pakistani names, a name meaning, Iqbal, Ghalib, an Urdu dua translation, Islamic phrases,
numbers/dates, ق غ خ ڑ ژ ٹھ sounds; `score.py`).

## Voice evaluation matrix

Scores: ✅ good · ⚠ partly / unverified · ❌ fails. "Pakistani accent" stays ⚠ until native review.

| Option | Naturalness | Urdu pronunciation | Pakistani accent | Female / male | Latency | Cost / limits | Licence, commercial use (site has AdSense) | Browser support | Verdict |
|---|---|---|---|---|---|---|---|---|---|
| **eSpeak NG WASM** (old built-in) | ❌ robotic | ❌ 42 % CER, names garbled | ❌ English-like vowels | one robotic voice | ~1 s first load (1.6 MB) | free, unlimited | GPL-3.0 ✅ | all modern | **Removed** |
| **AI4Bharat Indic Parler-TTS** (pre-generated on Mac) | ✅ human-like (owner liked samples 11-26) | ⚠ 20 % CER; names mostly right, Ghalib 2–5 %; **defect: often babbles an extra syllable at the end of a clip** (must be trimmed before approval); some Pakistani names off (مہوش، ذیشان، رابعہ) | ⚠ trained on Indian Urdu speakers; needs native review | ✅ both (by description prompt) | none for visitor (static m4a); generation ~90–170 s per line on this Mac | free, unlimited (own CPU) | Apache-2.0 ✅ | all (plain audio) | **Candidate**: use after native approval |
| **Edge "Urdu (Pakistan)" natural voices** (Uzma F, Asad M; Microsoft's ur-PK neural voices) via Web Speech | ✅ neural | ✅ expected | ✅ if tagged ur-PK | ✅ both | instant | free to the visitor | the visitor's own browser feature | Edge only; ⚠ not yet seen in a real Edge here (no Edge on this Mac) | **Used automatically** if present (rank 1 device voice) |
| **Android Google TTS Urdu** | ✅ / ⚠ | ⚠ varies by phone | ⚠ check tag (ur-PK or ur-IN) | usually one | instant | free to the visitor | visitor's device | Android Chrome | **Used** if tagged Urdu; labelled by tag |
| Apple (iPhone, Mac) voices | n/a | n/a | n/a | none | n/a | n/a | n/a | no Urdu voice ships | Not available: Urdu lines skipped |
| Hindi device voices (hi-IN) | ✅ | ❌ wrong language (Hindi phonetics, no ق غ خ ز) | ❌ | — | — | — | — | — | **Never used** for Urdu |
| Azure TTS ur-PK neural (cloud API) | ✅ | ✅ | ✅ ur-PK | ✅ both | ~0.3–1 s per request | paid / quota free tier | commercial ✅ (paid) | via server | Excluded: owner rule "free, no limited sources" |
| Google Cloud TTS | ✅ | ⚠ | ❌ Urdu offered as India (ur-IN) only | ✅ | ~0.5 s | paid / quota | commercial ✅ (paid) | via server | Excluded (paid, India only) |
| Amazon Polly | — | — | — | no Urdu | — | — | — | — | No Urdu voice |
| ElevenLabs / Uplift AI and other commercial Urdu APIs | ✅ (vendor claims) | ⚠ not tested | ⚠ | ✅ | ~1 s | paid / credit limits | commercial with paid plan | via server | Excluded (paid) |
| Meta MMS-TTS urd (Arabic script) | ⚠ | ⚠ | ⚠ | one | — | free | **CC-BY-NC-4.0** ❌ (no commercial) | — | Rejected: licence |
| Piper "fetchly-urdu-tts" (community) | ⚠ | ⚠ | ⚠ | F + M | real-time on CPU | free | **no licence stated** ❌, speaker/data source unstated | — | Rejected unless the author grants a licence |
| Bodhan AI Indic-Speak | ⚠ | ⚠ Urdu not confirmed | ⚠ | multiple | GPU | free download | custom licence: hosting as a service needs written approval; Llama 3.2 terms ⚠ | — | Not used (licence + Urdu unconfirmed) |
| Human recordings (native Pakistani speakers) | ✅✅ | ✅✅ | ✅✅ | as recorded | instant (static) | free (volunteer) | owner's own, consent needed | all | **Best for duas, names, poetry**: Admin → Library → Audio |

## Native-speaker review (required before step 1 is switched on)

1. Blind listening page (artifact "Urdu voice listening test"): 6 lines (everyday, question, Islamic names,
   Pakistani names, Iqbal, dua translation) × 3 voices with random letters, so engines are hidden.
   Built by `eval/make_review.py`; the answer key `eval/review_key.json` is not published.
2. Each listener says per clip: *Natural Pakistani Urdu / Urdu with Indian–Hindi accent / English accent /
   Robotic*, naturalness 1–5, and any wrong words, then copies the answers back.
3. Aim for at least 3 native Pakistani listeners (different cities / home languages).
4. **Pass rule for a voice:** most listeners choose "Natural Pakistani Urdu" on most lines, median naturalness ≥ 4,
   and no repeated wrong Islamic name. Then set `URDU_VOICES_APPROVED=female` (or `female,male`) in `.env`.
   If a voice gets mostly "Indian accent", it is **not** called Pakistani, and the site keeps using device voices
   or human recordings.
5. Re-test whenever the model, voice prompt or speed post-processing changes.

## Privacy and licences

- Device voices run in the visitor's browser. Edge's natural voices are Microsoft's online service, chosen
  by the visitor's browser. BuntyFun sends no text anywhere.
- Recordings are generated on the owner's Mac from published site text only; no visitor data.
- Indic Parler-TTS: Apache-2.0 (ungated mirror Stingy37/indic-parler-tts-mirror, files hash-checked against
  AI4Bharat's). IndicConformer Urdu (test only): MIT. eSpeak NG files remain in `public/vendor/espeak-ur/`
  (GPL-3.0, COPYING kept) but are no longer loaded.
