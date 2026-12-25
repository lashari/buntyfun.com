{{-- Rare answer game (12-25-2026). Data: public/js/games/rare-answers.json, made by tools/rare-answers/build.py. --}}
@php
    $file = public_path('js/games/rare-answers.json');
    $start = '2026-12-25';
    // Answers from two days ago (UTC): that game is over in every time zone.
    $sets = json_decode(file_get_contents($file), true)['sets'];
    $days = intdiv(count($sets), 5);
    $ago = (int) floor((now('UTC')->startOfDay()->getTimestamp() - strtotime($start.' UTC')) / 86400) - 2;
    $past = $ago >= 0 ? array_slice($sets, ($ago % $days) * 5, 5) : [];
@endphp
@include('fun.tools._daily')
<div x-data="funRare('{{ asset('js/games/rare-answers.json') }}?v={{ filemtime($file) }}', '{{ $start }}')" class="mx-auto mt-6 max-w-xl">
    <p class="text-center text-sm font-semibold text-navy-700"><span x-text="mode === 'daily' ? 'Game no. ' + (day + 1) : 'Practice round'"></span> · 5 questions, 1 answer each</p>
    <div class="mt-3 flex justify-center gap-2 text-2xl" role="img" :aria-label="'Question ' + Math.min(log.length + 1, 5) + ' of 5'">
        <template x-for="n in 5" :key="n"><span x-text="log[n - 1] ? tier(log[n - 1].p)[1] : '⚪'"></span></template>
    </div>

    <div x-show="stage === 'load'" class="mt-3 rounded-2xl border border-slate-200 bg-white p-5 text-center"><p x-text="msg || 'Loading…'"></p></div>

    <div x-show="stage === 'ready'" x-cloak class="mt-3 rounded-2xl border border-slate-200 bg-white p-5 text-center">
        <p class="text-xl font-bold text-navy-700">Find the answer nobody thinks of</p>
        <p class="mt-2 text-slate-700">A famous answer gives 10 points. The rarest one gives 100.</p>
        <button type="button" @click="next()" class="mt-4 rounded-full bg-brand-600 px-6 py-2.5 font-semibold text-white" x-text="log.length ? 'Continue' : 'Start'"></button>
        <label class="mt-4 flex items-center justify-center gap-2 text-sm text-slate-600"><input type="checkbox" x-model="slow"> Play without the 30-second clock</label>
    </div>

    <form x-show="stage === 'ask'" x-cloak @submit.prevent="answer()" class="mt-3 rounded-2xl border border-slate-200 bg-white p-5 text-center">
        <p class="text-sm font-semibold text-brand-600" x-text="set ? set.c : ''"></p>
        <h2 class="mt-2 text-xl font-bold text-navy-700" x-text="set ? set.q : ''"></h2>
        <p x-show="!slow" class="mt-2 text-2xl font-bold tabular-nums" :class="secs <= 5 ? 'text-red-600' : 'text-navy-700'" x-text="secs" role="timer" aria-live="off"></p>
        <label for="rare-in" class="sr-only">Your answer</label>
        <input id="rare-in" x-ref="box" x-model="text" type="text" maxlength="60" autocomplete="off" autocapitalize="words" autocorrect="off" spellcheck="false" enterkeyhint="go" placeholder="Type one answer" class="mt-3 w-full rounded-xl border border-slate-300 px-4 py-3 text-center text-lg">
        <p class="mt-2 min-h-6 text-sm font-semibold" aria-live="polite" x-text="msg"></p>
        <div class="mt-2 flex flex-wrap justify-center gap-2 font-semibold">
            <button type="submit" class="rounded-full bg-brand-600 px-6 py-2.5 text-white">Lock it in</button>
            <button type="button" @click="done(null)" class="rounded-full border border-slate-300 bg-white px-5 py-2.5">Skip</button>
        </div>
    </form>

    <div x-show="stage === 'shown'" x-cloak class="mt-3 rounded-2xl border border-slate-200 bg-white p-5 text-center" aria-live="polite">
        <template x-if="last"><div>
            <p class="text-2xl" x-text="tier(last.p)[1]"></p>
            <p class="mt-2 text-xl font-bold text-navy-700" x-text="last.a ? last.a + ': ' + last.p + ' points' : 'No answer: 0 points'"></p>
            <p class="text-sm font-semibold text-brand-600" x-text="last.a ? tier(last.p)[0] : ''"></p>
            <p class="mt-3 text-sm text-slate-600">Rarest: <strong x-text="set.a.slice(-3).reverse().map((x) => x[0]).join(', ')"></strong></p>
            <p class="text-sm text-slate-600">Best known: <span x-text="set.a.slice(0, 3).map((x) => x[0]).join(', ')"></span></p>
            <button type="button" x-ref="go" @click="next()" class="mt-4 rounded-full bg-brand-600 px-6 py-2.5 font-semibold text-white" x-text="log.length < 5 ? 'Next question' : 'See my score'"></button>
        </div></template>
    </div>

    <div x-show="stage === 'end'" x-cloak class="mt-3 rounded-2xl border border-slate-200 bg-white p-5 text-center">
        <p class="text-3xl font-bold text-navy-700"><span x-text="total"></span> / 500</p>
        <p class="mt-1 font-semibold text-brand-600" x-text="total >= 400 ? 'Nayaab! Truly rare.' : total >= 275 ? 'Very good finds.' : total >= 150 ? 'Good start. Go stranger next time.' : 'Too famous! Think smaller.'"></p>
        <ul class="mt-3 space-y-2 text-sm">
            <template x-for="(r, i) in log" :key="i"><li><span x-text="tier(r.p)[1]"></span> <span x-text="sets[r.s].q"></span>: <strong x-text="r.a || 'no answer'"></strong> (<span x-text="r.p"></span>)</li></template>
        </ul>
        @include('fun.tools._after')
    </div>
</div>

<section class="mx-auto mt-10 max-w-xl">
    <h2 class="text-lg font-bold">How the points work</h2>
    <p class="mt-2 leading-relaxed text-slate-700">Every question has a fixed list of correct answers. We sort the list by how many times each answer's English Wikipedia page is opened on a typical day, measured over 60 days. The most opened page is worth 10 points, the least opened is worth 100, and the rest fall in between.</p>
    <ul class="mt-3 space-y-2 text-sm">
        <li>⚪ 0 points: no answer</li><li>🟤 10 to 29: well known</li><li>🟢 30 to 54: good find</li><li>🔵 55 to 74: uncommon</li><li>🟣 75 to 94: rare</li><li>💎 95 to 100: nayaab, the Urdu word for something almost impossible to find</li>
    </ul>
</section>
@if ($past)
    <section class="mx-auto mt-10 max-w-xl">
        <h2 class="text-lg font-bold">Answers from game no. {{ $ago + 1 }}</h2>
        <ul class="mt-3 space-y-2 text-sm">
            @foreach ($past as $s)
                <li><strong>{{ $s['q'] }}</strong><br>Rarest: {{ implode(', ', array_column(array_reverse(array_slice($s['a'], -3)), 0)) }}. Best known: {{ implode(', ', array_column(array_slice($s['a'], 0, 3), 0)) }}.</li>
            @endforeach
        </ul>
    </section>
@endif
<script src="{{ asset('js/games/rare-answers.js') }}?v={{ filemtime(public_path('js/games/rare-answers.js')) }}"></script>
