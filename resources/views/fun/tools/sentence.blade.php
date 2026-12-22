{{-- Put the words in order: English or Urdu. Three a day, the first word is given. --}}
@php
    $ur = $cfg['set'] === 'ur';
    $items = $ur ? \App\Content\DailyGames::SENTENCES_UR : array_map(fn ($s) => [$s], \App\Content\DailyGames::SENTENCES_EN);
    $face = $ur ? 'font-urdu text-lg leading-[2.1]' : 'text-lg font-semibold';
@endphp
@include('fun.tools._daily')
<div x-data="funSentence('{{ base64_encode(json_encode($items)) }}', '{{ \App\Content\DailyGames::START }}', {{ Js::from($ur) }})" class="mx-auto mt-6 max-w-xl">
    <p class="text-center text-sm font-semibold text-navy-700"><span x-text="mode === 'daily' ? 'Puzzle no. ' + (day + 1) : 'Practice round'"></span> · <span x-text="Math.min(at + 1, 3)"></span> of 3</p>
    <div x-show="!done" class="mt-3">
        <div class="flex min-h-32 flex-wrap content-start gap-2 rounded-3xl bg-navy-700 p-4" @if ($ur) dir="rtl" lang="ur" @endif role="group" aria-label="Your sentence">
            <template x-for="(id, i) in placed" :key="id"><button type="button" @click="back(i)" :disabled="i === 0 || solved || locked.includes(i)" class="{{ $face }} rounded-xl px-3 py-1.5" :class="i === 0 || solved || locked.includes(i) ? 'bg-green-600 text-white' : 'bg-white text-navy-700'" x-text="words[id]"></button></template>
        </div>
        <div class="mt-4 flex min-h-14 flex-wrap justify-center gap-2" @if ($ur) dir="rtl" lang="ur" @endif role="group" aria-label="Words left">
            <template x-for="id in pool" :key="id"><button type="button" @click="add(id)" class="{{ $face }} rounded-xl border-2 border-slate-200 bg-white px-3 py-1.5 hover:border-brand-400" x-text="words[id]"></button></template>
        </div>
        <p class="mt-3 min-h-6 text-center text-sm font-semibold" aria-live="polite" x-text="msg"></p>
        <div x-show="solved || shown" x-cloak class="text-center">
            @if ($ur)<p class="text-sm"><em x-text="q[1]"></em><br><span x-text="q[2]"></span></p>@endif
            <button type="button" @click="next()" class="mt-3 rounded-full bg-brand-600 px-6 py-2.5 font-semibold text-white" x-text="at < 2 ? 'Next' : 'See my score'"></button>
        </div>
        <div x-show="!solved && !shown" class="flex flex-wrap justify-center gap-2 font-semibold">
            <button type="button" @click="check()" :disabled="pool.length > 0" class="rounded-full bg-brand-600 px-6 py-2.5 text-white disabled:opacity-40">Check</button>
            <button type="button" @click="clear()" class="rounded-full border border-slate-300 bg-white px-5 py-2.5">Clear</button>
            <button type="button" x-show="tries >= 3" x-cloak @click="show()" class="rounded-full border border-slate-300 bg-white px-5 py-2.5">Show answer</button>
        </div>
    </div>
    <div x-show="done" x-cloak class="mt-3 rounded-2xl border border-slate-200 bg-white p-6 text-center">
        <p class="text-4xl font-bold text-brand-600"><span x-text="score"></span>/3</p>
        <p class="mt-2 text-2xl" x-text="squares()"></p>
        <p class="mt-1 text-xs text-slate-500">🟩 first try · 🟨 more tries · 🟥 answer shown</p>
        @include('fun.tools._after')
    </div>
</div>
<script>
    window.funSentence = (data, start, ur) => ({
        ...funDaily(ur ? 'sentence_ur' : 'sentence_en', start), all: funData(data), set: [], at: 0, res: [], words: [], placed: [], pool: [], locked: [], tries: 0, solved: false, shown: false, msg: '',
        init() { this.boot(); this.today(); },
        get q() { return this.set[this.at] ?? this.all[0]; },
        get done() { return this.at >= 3; },
        get score() { return this.res.filter((r) => r > 0).length; },
        today() { this.mode = 'daily'; const n = this.day * 3 % this.all.length; this.set = this.all.slice(n, n + 3); const s = this.load(); this.res = s ? s.res : []; this.at = this.res.length; if (!this.done) this.ready(); },
        again() { this.mode = 'practice'; this.set = BF.shuffle(this.all).slice(0, 3); this.res = []; this.at = 0; this.ready(); },
        ready() {
            this.words = this.q[0].split(' '); this.placed = [0]; this.locked = []; this.tries = 0; this.solved = this.shown = false; this.msg = '';
            const ids = this.words.map((_, i) => i).slice(1);
            do { this.pool = BF.shuffle(ids); } while (ids.length > 1 && this.pool.map((i) => this.words[i]).join(' ') === ids.map((i) => this.words[i]).join(' '));
        },
        add(id) { this.pool = this.pool.filter((x) => x !== id); this.placed = [...this.placed, id]; this.msg = ''; },
        back(i) { const id = this.placed[i]; this.placed = this.placed.filter((_, j) => j !== i); this.pool = [...this.pool, id]; this.locked = this.locked.filter((x) => x < i); this.msg = ''; },
        clear() { this.pool = [...this.pool, ...this.placed.slice(1)]; this.placed = [0]; this.locked = []; this.msg = ''; },
        check() {
            if (this.pool.length || this.solved) return;
            const text = this.placed.map((i) => this.words[i]).join(' '); this.tries++;
            if (text === this.q[0] || text === this.q[3]) { this.solved = true; this.msg = this.tries === 1 ? 'Perfect, first try!' : 'Correct!'; this.record(this.tries === 1 ? 2 : 1); return; }
            // Keep the right words at the start, send the rest back.
            let n = 1; while (this.words[this.placed[n]] === this.words[n]) n++;
            this.pool = [...this.pool, ...this.placed.slice(n)]; this.placed = this.placed.slice(0, n); this.locked = this.placed.map((_, i) => i);
            this.msg = n > 1 ? 'Good start: the green words are right. Try the rest again.' : 'Not yet. Only the first word is right.';
        },
        show() { this.placed = this.words.map((_, i) => i); this.pool = []; this.shown = true; this.msg = 'Here is the full sentence.'; this.record(0); },
        record(v) { this.res = [...this.res, v]; this.save({ res: this.res }); if (this.res.length === 3) this.finish(this.score); },
        next() { this.at++; if (!this.done) this.ready(); },
        squares() { return this.res.map((r) => ['🟥', '🟨', '🟩'][r]).join(''); },
        shareText() { return 'BuntyFun ' + (ur ? 'Urdu Sentence' : 'Sentence Scramble') + ' #' + (this.day + 1) + ' ' + this.score + '/3\n' + this.squares(); },
    });
</script>
