@include('fun.tools._daily')
<style>
    #uw .uw-c { height: clamp(34px, 5.4vh, 50px); border: 2px solid #cbd5e1; border-radius: 10px; display: flex; align-items: center; justify-content: center; font: 700 1.45rem/1 'Noto Naskh Arabic', 'Geeza Pro', 'Segoe UI', Tahoma, sans-serif; background: #fff; }
    #uw .uw-k { min-height: clamp(38px, 5.6vh, 46px); border-radius: 8px; background: #e2e8f0; font: 700 1.25rem/1 'Noto Naskh Arabic', 'Geeza Pro', 'Segoe UI', Tahoma, sans-serif; touch-action: manipulation; }
    #uw .g { background: #15803d; border-color: #15803d; color: #fff; } #uw .y { background: #facc15; border-color: #eab308; color: #1e293b; } #uw .x { background: #64748b; border-color: #64748b; color: #fff; }
</style>
<div id="uw" x-data="funUrduWord('{{ base64_encode(json_encode(\App\Content\DailyGames::WORDS)) }}', '{{ \App\Content\DailyGames::START }}')" @keydown.window="type($event)" class="mx-auto mt-4 max-w-md">
    <p class="text-center text-sm font-semibold text-navy-700" x-text="mode === 'daily' ? 'Puzzle no. ' + (day + 1) + ' · 4 letters, 7 tries' : 'Practice word · 4 letters, 7 tries'"></p>
    <div class="mx-auto mt-3 w-60 space-y-1.5" dir="rtl" lang="ur" role="group" aria-label="Your guesses">
        <template x-for="r in rows" :key="r">
            <div class="grid grid-cols-4 gap-1.5"><template x-for="c in 4" :key="c"><div class="uw-c" :class="cellClass(r - 1, c - 1)" x-text="cell(r - 1, c - 1)" :aria-label="cellLabel(r - 1, c - 1)"></div></template></div>
        </template>
    </div>
    <p class="mt-3 min-h-6 text-center text-sm font-semibold text-slate-700" aria-live="polite" x-text="msg"></p>
    <div x-show="over" x-cloak class="mt-2 rounded-2xl border border-slate-200 bg-white p-5 text-center">
        <p class="font-urdu text-4xl leading-[2]" dir="rtl" lang="ur" x-text="over ? word[0] : ''"></p>
        <p class="mt-1"><strong x-text="over ? word[1] : ''"></strong> · <span x-text="over ? word[2] : ''"></span></p>
        @include('fun.tools._after')
    </div>
    <div x-show="!over" class="mt-2">
        <button type="button" x-show="guesses.length >= 3 && !hint" @click="hint = true; persist()" class="mx-auto mb-3 block rounded-full border border-brand-300 bg-brand-50 px-4 py-1.5 text-sm font-semibold text-brand-700">Show the meaning as a hint</button>
        <p x-show="hint" x-cloak class="mb-3 text-center text-sm">Hint: <strong x-text="hint ? word[2] : ''"></strong></p>
        <div class="grid grid-cols-8 gap-1" dir="rtl" lang="ur">
            <template x-for="k in keys" :key="k"><button type="button" class="uw-k" :class="keyClass(k)" @click="add(k)" x-text="k"></button></template>
        </div>
        <div class="mt-2 grid grid-cols-2 gap-2 font-semibold"><button type="button" @click="enter()" class="rounded-xl bg-brand-600 py-3 text-white">Check</button><button type="button" @click="cur = cur.slice(0, -1); msg = ''" class="rounded-xl bg-slate-200 py-3">Delete</button></div>
    </div>
    <p class="mt-4 text-center text-xs text-slate-500">🟩 right letter, right place · 🟨 in the word, wrong place · ⬜ not in the word. Read from right to left.</p>
</div>
<script>
    window.funUrduWord = (data, start) => ({
        ...funDaily('urdu_word', start), words: funData(data), guesses: [], cur: '', hint: false, msg: '', pick: 0,
        keys: [...'ابپتٹثجچحخدڈذرڑزژسشصضطظعغفقکگلمنںوہھیےآ'],
        init() { this.boot(); this.today(); },
        get word() { return this.words[this.mode === 'daily' ? this.day % this.words.length : this.pick]; },
        get won() { return this.guesses.at(-1) === this.word[0]; },
        get over() { return this.won || this.guesses.length >= 7; },
        // Few rows at first, so the keyboard stays on a phone screen.
        get rows() { return this.over ? this.guesses.length : Math.min(7, Math.max(4, this.guesses.length + 1)); },
        today() { this.mode = 'daily'; const s = this.load(); this.guesses = s ? s.guesses : []; this.hint = !!(s && s.hint); this.cur = ''; this.msg = ''; },
        again() { let n; do { n = Math.floor(Math.random() * this.words.length); } while (n === this.pick || n === this.day % this.words.length); this.pick = n; this.mode = 'practice'; this.guesses = []; this.hint = false; this.cur = ''; this.msg = ''; },
        persist() { this.save({ guesses: this.guesses, hint: this.hint }); },
        marks(g) {
            const a = [...this.word[0]], b = [...g], out = ['x', 'x', 'x', 'x'], rest = [];
            b.forEach((l, i) => { if (l === a[i]) out[i] = 'g'; else rest.push(a[i]); });
            b.forEach((l, i) => { const j = out[i] === 'g' ? -1 : rest.indexOf(l); if (j > -1) { out[i] = 'y'; rest.splice(j, 1); } });
            return out;
        },
        cell(r, c) { return [...(this.guesses[r] ?? (r === this.guesses.length ? this.cur : ''))][c] ?? ''; },
        cellClass(r, c) { return this.guesses[r] ? this.marks(this.guesses[r])[c] : ''; },
        cellLabel(r, c) { const l = this.cell(r, c); return l ? l + (this.guesses[r] ? ', ' + { g: 'right place', y: 'wrong place', x: 'not in the word' }[this.cellClass(r, c)] : '') : 'empty'; },
        keyClass(k) { let best = ''; for (const g of this.guesses) this.marks(g).forEach((m, i) => { if ([...g][i] === k && (m === 'g' || (m === 'y' && best !== 'g') || !best)) best = m; }); return best; },
        add(k) { if (!this.over && this.cur.length < 4) { this.cur += k; this.msg = ''; } },
        type(e) {
            if (e.ctrlKey || e.metaKey || e.altKey || /^(INPUT|TEXTAREA|SELECT)$/.test(e.target.tagName ?? '') || this.over) return;
            if (e.key === 'Backspace') { this.cur = this.cur.slice(0, -1); return; }
            if (e.key === 'Enter') { if (e.target.closest?.('button:not(.uw-k), a')) return; e.preventDefault(); this.enter(); return; }
            const k = { 'ي': 'ی', 'ى': 'ی', 'ك': 'ک', 'ه': 'ہ' }[e.key] ?? e.key;
            if (this.keys.includes(k)) this.add(k);
        },
        enter() {
            if (this.over) return;
            if (this.cur.length < 4) { this.msg = 'Fill all 4 letters first.'; return; }
            if (this.guesses.includes(this.cur)) { this.msg = 'You already tried this word.'; return; }
            this.guesses = [...this.guesses, this.cur]; this.cur = ''; this.persist();
            this.msg = this.won ? 'شاباش! You found it.' : this.over ? 'So close. The word was:' : '';
            if (this.over) this.finish(this.won ? this.guesses.length : 0);
        },
        // Reversed so the squares sit like the grid, which reads right to left.
        shareText() { return 'BuntyFun Urdu Word #' + (this.day + 1) + ' ' + (this.won ? this.guesses.length : 'X') + '/7' + (this.hint ? ' 💡' : '') + '\n' + this.guesses.map((g) => this.marks(g).reverse().map((m) => ({ g: '🟩', y: '🟨', x: '⬜' }[m])).join('')).join('\n'); },
    });
</script>
