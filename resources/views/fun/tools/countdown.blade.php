<div x-data="funCountdown()" class="mt-6">
    <div x-ref="box" class="relative flex min-h-96 flex-col items-center justify-center overflow-hidden rounded-3xl bg-navy-900 p-6 text-center text-white">
        <canvas x-ref="c" class="pointer-events-none absolute inset-0 h-full w-full" aria-hidden="true"></canvas>
        <div class="relative">
            <p class="text-lg font-semibold text-sun-400" x-text="done ? '🎆' : 'Time left until ' + year">Time left until the New Year</p>
            <p x-show="done" x-cloak class="mt-2 text-5xl font-bold sm:text-7xl">Happy New Year <span x-text="year"></span>!</p>
            <p x-show="!done && last10" x-cloak class="mt-2 text-[9rem] font-bold leading-none" x-text="left.s"></p>
            <div x-show="!done && !last10" class="mt-4 grid grid-cols-4 gap-3 sm:gap-6">
                <template x-for="u in [['d','days'],['h','hours'],['m','minutes'],['s','seconds']]" :key="u[0]">
                    <div><p class="text-4xl font-bold tabular-nums sm:text-7xl" x-text="String(left[u[0]]).padStart(2, '0')"></p><p class="mt-1 text-xs text-white/70 sm:text-sm" x-text="u[1]"></p></div>
                </template>
            </div>
            <p class="mt-5 text-sm text-white/70" x-text="'Midnight in ' + label()"></p>
        </div>
    </div>
    <div class="mt-4 flex flex-wrap items-end gap-3">
        <label class="text-sm font-medium">Show midnight in
            <select x-model="tz" @change="tick()" class="mt-1 block rounded-xl border border-slate-300 bg-white px-3 py-2 text-base">
                <option value="">My own time</option>
                <template x-for="z in zones" :key="z[0]"><option :value="z[0]" x-text="z[1]"></option></template>
            </select></label>
        <button type="button" @click="(($refs.box.requestFullscreen || $refs.box.webkitRequestFullscreen || (() => {})).call($refs.box))" class="rounded-full bg-brand-600 px-5 py-2.5 font-semibold text-white hover:bg-brand-700">Full screen</button>
        <button type="button" @click="boom(6000)" class="rounded-full border border-slate-300 bg-white px-5 py-2.5 font-semibold text-slate-700 hover:bg-slate-50">Test fireworks</button>
    </div>
    <h2 class="mt-10 text-xl font-bold">When each city reaches the New Year</h2>
    <p class="mt-1 text-sm text-slate-600">Shown in your own time, first to last.</p>
    <ol class="mt-3 grid gap-2 sm:grid-cols-2">
        <template x-for="z in order" :key="z[0]"><li class="flex justify-between gap-3 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm"><span class="font-medium" x-text="z[1]"></span><span class="text-slate-600" x-text="z[2]"></span></li></template>
    </ol>
</div>
<script>
    window.funCountdown = () => ({
        zones: [['Pacific/Kiritimati', 'Kiritimati, Kiribati'], ['Pacific/Auckland', 'Auckland'], ['Australia/Sydney', 'Sydney'], ['Asia/Tokyo', 'Tokyo'], ['Asia/Singapore', 'Singapore'], ['Asia/Dhaka', 'Dhaka'], ['Asia/Kolkata', 'Delhi'], ['Asia/Karachi', 'Karachi'], ['Asia/Dubai', 'Dubai'], ['Asia/Riyadh', 'Riyadh'], ['Europe/Istanbul', 'Istanbul'], ['Europe/Paris', 'Paris'], ['Europe/London', 'London'], ['America/Sao_Paulo', 'São Paulo'], ['America/New_York', 'New York'], ['America/Chicago', 'Chicago'], ['America/Los_Angeles', 'Los Angeles'], ['Pacific/Honolulu', 'Honolulu'], ['Pacific/Pago_Pago', 'Pago Pago, American Samoa']],
        tz: '', year: 2027, left: { d: 0, h: 0, m: 0, s: 0 }, last10: false, done: false, order: [], started: false,
        init() {
            const y = this.target('').year;
            this.order = this.zones.map((z) => [z[0], z[1], this.midnight(z[0], y)]).sort((a, b) => a[2] - b[2]).map((z) => [z[0], z[1], new Date(z[2]).toLocaleString([], { month: 'short', day: 'numeric', hour: 'numeric', minute: '2-digit' })]);
            this.tick(); setInterval(() => this.tick(), 250);
        },
        label() { return this.tz ? this.zones.find((z) => z[0] === this.tz)[1] : 'your time zone'; },
        // UTC time of 1 January 00:00 in a zone (offset read from Intl, corrected once)
        midnight(tz, y) {
            if (!tz) return new Date(y, 0, 1).getTime();
            const goal = Date.UTC(y, 0, 1), off = (t) => { const p = {}; new Intl.DateTimeFormat('en-US', { timeZone: tz, hourCycle: 'h23', year: 'numeric', month: 'numeric', day: 'numeric', hour: 'numeric', minute: 'numeric', second: 'numeric' }).formatToParts(t).forEach((x) => { p[x.type] = +x.value; }); return Date.UTC(p.year, p.month - 1, p.day, p.hour, p.minute, p.second) - t; };
            return goal - off(goal - off(goal));
        },
        // during the first 12 hours of January keep showing the party, then count to the next year
        target(tz) { const now = Date.now(), y = new Date().getFullYear(); for (const yr of [y - 1, y, y + 1, y + 2]) { const t = this.midnight(tz, yr); if (now < t + 432e5) return { year: yr, t }; } },
        tick() {
            const { year, t } = this.target(this.tz), ms = t - Date.now(), s = Math.max(0, Math.ceil(ms / 1000));
            this.year = year; this.left = { d: Math.floor(s / 86400), h: Math.floor(s / 3600) % 24, m: Math.floor(s / 60) % 60, s: s % 60 };
            this.last10 = s > 0 && s <= 10; const was = this.done; this.done = ms <= 0;
            if (this.done && !was) this.boom(60000);
        },
        boom(ms) {
            if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            this.until = performance.now() + ms; if (this.running) return; this.running = true;
            const c = this.$refs.c, g = c.getContext('2d'); let P = [], next = 0;
            const f = (t) => {
                const w = c.clientWidth, h = c.clientHeight; if (c.width !== w || c.height !== h) { c.width = w; c.height = h; }
                if (t > next && t < this.until) { next = t + 350 + Math.random() * 450; const x = w * (0.15 + Math.random() * 0.7), y = h * (0.12 + Math.random() * 0.45), H = Math.random() * 360; for (let i = 0; i < 70; i++) { const a = Math.random() * 6.283, v = 0.6 + Math.random() * 3.2; P.push({ x, y, vx: Math.cos(a) * v, vy: Math.sin(a) * v, l: 1, H: H + Math.random() * 40 }); } }
                g.clearRect(0, 0, w, h);
                P = P.filter((p) => { p.x += p.vx; p.y += p.vy; p.vy += 0.035; p.vx *= 0.985; p.l -= 0.014; if (p.l <= 0) return false; g.fillStyle = 'hsla(' + p.H + ',95%,65%,' + p.l + ')'; g.fillRect(p.x, p.y, 3, 3); return true; });
                if (t < this.until || P.length) requestAnimationFrame(f); else { this.running = false; g.clearRect(0, 0, w, h); }
            };
            requestAnimationFrame(f);
        },
    });
</script>
