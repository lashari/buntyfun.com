@include('fun.tools._daily')
<div x-data="funGroups('{{ base64_encode(json_encode(\App\Content\DailyGames::GROUPS)) }}', '{{ \App\Content\DailyGames::START }}')" class="mx-auto mt-6 max-w-xl">
    <p class="text-center text-sm font-semibold text-navy-700"><span x-text="mode === 'daily' ? 'Puzzle no. ' + (day + 1) : 'Practice round'"></span> · Find 4 groups of 4 words</p>
    <div class="mt-3 space-y-2">
        <template x-for="g in found" :key="g"><div class="rounded-xl px-3 py-2.5 text-center" :class="colours[g]"><p class="font-bold" x-text="puzzle[g][0]"></p><p class="text-sm" x-text="puzzle[g][1].join(', ')"></p></div></template>
    </div>
    <div class="mt-2 grid grid-cols-4 gap-2" x-show="!over">
        <template x-for="w in words" :key="w"><button type="button" @click="toggle(w)" :aria-pressed="sel.includes(w)" class="flex h-16 items-center justify-center rounded-xl px-0.5 text-center font-bold leading-tight sm:text-sm" :class="(w.length > 7 ? 'text-[10px] ' : 'text-[12px] ') + (sel.includes(w) ? 'bg-navy-700 text-white' : 'bg-white text-navy-700 border border-slate-200')" x-text="w"></button></template>
    </div>
    <p class="mt-3 min-h-6 text-center text-sm font-semibold" aria-live="polite" x-text="msg"></p>
    <div x-show="!over" class="text-center">
        <p class="text-sm text-slate-600">Mistakes left: <span x-text="'●'.repeat(4 - wrong) + '○'.repeat(wrong)" :aria-label="4 - wrong"></span></p>
        <div class="mt-3 flex flex-wrap justify-center gap-2 font-semibold">
            <button type="button" @click="check()" :disabled="sel.length !== 4" class="rounded-full bg-brand-600 px-6 py-2.5 text-white disabled:opacity-40">Check</button>
            <button type="button" @click="words = BF.shuffle(words)" class="rounded-full border border-slate-300 bg-white px-5 py-2.5">Shuffle</button>
            <button type="button" @click="sel = []" class="rounded-full border border-slate-300 bg-white px-5 py-2.5">Clear</button>
        </div>
    </div>
    <div x-show="over" x-cloak class="mt-2 rounded-2xl border border-slate-200 bg-white p-5 text-center">
        <p class="text-xl font-bold text-navy-700" x-text="won ? (wrong ? 'Solved!' : 'Perfect, no mistakes!') : 'Out of tries. Here are the groups.'"></p>
        <p class="mt-2 whitespace-pre-line text-xl leading-tight" x-text="squares()"></p>
        @include('fun.tools._after')
    </div>
</div>
<script>
    window.funGroups = (data, start) => ({
        ...funDaily('word_groups', start), all: funData(data), pick: 0, words: [], sel: [], log: [], found: [], msg: '',
        colours: ['bg-amber-200 text-amber-950', 'bg-green-200 text-green-950', 'bg-sky-200 text-sky-950', 'bg-purple-200 text-purple-950'],
        init() { this.boot(); this.today(); },
        get puzzle() { return this.all[this.mode === 'daily' ? this.day % this.all.length : this.pick]; },
        get wrong() { return this.log.filter((r) => !this.same(r)).length; },
        get won() { return this.log.filter((r) => this.same(r)).length === 4; },
        get over() { return this.won || this.wrong >= 4; },
        same(r) { return r.every((x) => x === r[0]); },
        groupOf(w) { return this.puzzle.findIndex((g) => g[1].includes(w)); },
        today() { this.mode = 'daily'; const s = this.load(); this.start(s ? s.log : [], s ? s.tried : []); },
        again() { let n; do { n = Math.floor(Math.random() * this.all.length); } while (n === this.pick || n === this.day % this.all.length); this.pick = n; this.mode = 'practice'; this.start([], []); },
        start(log, tried) {
            this.log = log; this.tried = tried; this.sel = []; this.msg = '';
            this.found = log.filter((r) => this.same(r)).map((r) => r[0]);
            if (this.over) this.found = [...this.found, ...[0, 1, 2, 3].filter((g) => !this.found.includes(g))];
            this.words = BF.shuffle(this.puzzle.flatMap((g, i) => (this.found.includes(i) ? [] : g[1])));
        },
        tried: [],
        toggle(w) { this.msg = ''; if (this.sel.includes(w)) this.sel = this.sel.filter((x) => x !== w); else if (this.sel.length < 4) this.sel = [...this.sel, w]; },
        check() {
            if (this.sel.length !== 4 || this.over) return;
            const key = [...this.sel].sort().join('|');
            if (this.tried.includes(key)) { this.msg = 'You already tried these four.'; return; }
            const r = this.sel.map((w) => this.groupOf(w));
            this.tried = [...this.tried, key]; this.log = [...this.log, r];
            if (this.same(r)) { this.found = [...this.found, r[0]]; this.words = this.words.filter((w) => !this.sel.includes(w)); this.sel = []; this.msg = 'Yes!'; }
            else this.msg = [0, 1, 2, 3].some((g) => r.filter((x) => x === g).length === 3) ? 'One away!' : 'Not a group.';
            this.save({ log: this.log, tried: this.tried });
            if (this.over) { this.msg = ''; this.found = [...this.found, ...[0, 1, 2, 3].filter((g) => !this.found.includes(g))]; this.finish(this.won ? 4 - this.wrong : 0); }
        },
        squares() { return this.log.map((r) => r.map((x) => ['🟨', '🟩', '🟦', '🟪'][x]).join('')).join('\n'); },
        shareText() { return 'BuntyFun Word Groups #' + (this.day + 1) + '\n' + this.squares(); },
    });
</script>
