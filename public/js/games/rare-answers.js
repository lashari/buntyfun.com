/* BuntyFun rare answer game. Logic is separate from the screen so node can test it. */
(function (root) {
    const norm = (s) => String(s).toLowerCase().replace(/ß/g, 'ss').replace(/ł/g, 'l').replace(/đ/g, 'd').normalize('NFD').replace(/[\u0300-\u036f]/g, '')
        .replace(/&/g, ' and ').replace(/\bst\.?\s/g, 'saint ').replace(/^\s*the\s+/, '').replace(/[^a-z0-9]/g, '');
    // Edit distance where swapping two neighbours counts as one typing mistake.
    const dist = (a, b) => {
        const d = Array.from({ length: a.length + 1 }, (_, i) => [i, ...Array(b.length).fill(0)]);
        for (let j = 1; j <= b.length; j++) d[0][j] = j;
        for (let i = 1; i <= a.length; i++) for (let j = 1; j <= b.length; j++) {
            d[i][j] = Math.min(d[i - 1][j] + 1, d[i][j - 1] + 1, d[i - 1][j - 1] + (a[i - 1] === b[j - 1] ? 0 : 1));
            if (i > 1 && j > 1 && a[i - 1] === b[j - 2] && a[i - 2] === b[j - 1]) d[i][j] = Math.min(d[i][j], d[i - 2][j - 2] + 1);
        }
        return d[a.length][b.length];
    };
    const memo = new WeakMap();
    const names = (a) => { let n = memo.get(a); if (!n) memo.set(a, n = [a[0], ...a.slice(2)].map(norm)); return n; };
    const known = (sets) => new Set(sets.flatMap((s) => s.a.flatMap(names)));
    /** The matching answer row, or null. Small typing mistakes pass, but never when the text is a real answer to another question. */
    const match = (set, text, all) => {
        const t = norm(text);
        if (!t) return null;
        const exact = set.a.find((a) => names(a).includes(t));
        if (exact) return exact;
        if (all.has(t) || t.length < 5) return null;
        const max = t.length >= 10 ? 2 : 1;
        const near = set.a.map((a) => [Math.min(...names(a).map((n) => (n[0] === t[0] && Math.abs(n.length - t.length) <= max ? dist(n, t) : 9))), a]).filter((x) => x[0] <= max).sort((x, y) => x[0] - y[0]);
        return near.length && (near.length === 1 || near[0][0] < near[1][0]) ? near[0][1] : null;
    };
    const tier = (p) => (p >= 95 ? ['Nayaab', '💎'] : p >= 75 ? ['Rare', '🟣'] : p >= 55 ? ['Uncommon', '🔵'] : p >= 30 ? ['Good find', '🟢'] : p > 0 ? ['Well known', '🟤'] : ['', '⚪']);
    const daily = (count, day) => { const d = day % Math.floor(count / 5); return [0, 1, 2, 3, 4].map((i) => d * 5 + i); };
    if (typeof module !== 'undefined' && module.exports) { module.exports = { norm, dist, known, match, tier, daily, names }; return; }

    root.funRare = (url, start) => ({
        ...root.funDaily('rare_answer', start), sets: [], all: null, ids: [], log: [], stage: 'load', text: '', msg: '', secs: 30, slow: false, until: 0, tier,
        async init() {
            this.boot(); this.slow = !!BF.store.get('rare_slow');
            this.$watch('slow', (v) => BF.store.set('rare_slow', v));
            setInterval(() => this.clock(), 200);
            try { const r = await fetch(url); if (!r.ok) throw new Error(r.status); this.sets = (await r.json()).sets; } catch (e) { this.msg = 'The questions did not load. Check your connection and reload the page.'; return; }
            this.all = known(this.sets); this.today();
        },
        // The score screen keeps the last question.
        get set() { const r = this.stage === 'shown' ? this.log.length - 1 : this.log.length; return this.sets[this.ids[Math.min(4, Math.max(0, r))]]; },
        get last() { return this.log[this.log.length - 1]; },
        get total() { return this.log.reduce((a, r) => a + r.p, 0); },
        today() { this.mode = 'daily'; const s = this.load(); this.ids = daily(this.sets.length, this.day); this.log = s ? s.log : []; this.stage = this.log.length >= 5 ? 'end' : 'ready'; },
        again() { const no = daily(this.sets.length, this.day); this.mode = 'practice'; this.ids = BF.shuffle(this.sets.map((_, i) => i).filter((i) => !no.includes(i))).slice(0, 5); this.log = []; this.stage = 'ready'; },
        next() {
            if (this.log.length >= 5) { this.stage = 'end'; return; }
            this.text = ''; this.msg = ''; this.secs = 30; this.until = Date.now() + 30000; this.stage = 'ask';
            this.$nextTick(() => this.$refs.box.focus());
        },
        clock() {
            if (this.stage !== 'ask' || this.slow) return;
            this.secs = Math.max(0, Math.ceil((this.until - Date.now()) / 1000));
            // A correct answer still in the box when time runs out counts.
            if (this.until <= Date.now()) this.done(match(this.set, this.text, this.all));
        },
        answer() {
            if (!this.text.trim()) return;
            const hit = match(this.set, this.text, this.all);
            if (hit) this.done(hit); else { this.msg = '"' + this.text.trim() + '" is not on our list. Try another.'; this.$refs.box.select(); }
        },
        done(hit) {
            if (this.stage !== 'ask') return;
            this.log = [...this.log, { s: this.ids[this.log.length], a: hit ? hit[0] : '', p: hit ? hit[1] : 0 }];
            this.stage = 'shown'; this.save({ log: this.log });
            if (this.log.length >= 5) this.finish(this.total);
            this.$nextTick(() => this.$refs.go && this.$refs.go.focus());
        },
        shareText() { return 'BuntyFun Rare Answer #' + (this.day + 1) + '\n' + this.log.map((r) => tier(r.p)[1]).join('') + ' ' + this.total + '/500'; },
    });
})(typeof window !== 'undefined' ? window : globalThis);
