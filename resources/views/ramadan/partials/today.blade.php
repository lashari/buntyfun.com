{{-- Countdown to sehri/iftar and a timetable picture made in the browser. $cities: slug => city; more than one shows the picker ($groups = province => slug => city). --}}
@php use App\Content\Ramadan; $groups ??= null; $only = array_key_first($cities); $cfg = Ramadan::forBrowser($cities); $shown = $groups ? 'karachi' : $only; [$ts, $ti] = $cfg['now'][0]['times'][$shown]; @endphp
<div x-data="ramToday({{ Js::from($cfg) }}, {{ Js::from($shown) }}, {{ Js::from((bool) $groups) }})" class="no-print mt-6">
    <div class="rounded-3xl bg-navy-900 p-6 text-center text-white">
        @if ($groups)
            <label class="mx-auto block max-w-xl text-sm font-medium">Your city
                <select name="city" x-model="city" @change="pick()" class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-base text-slate-800">
                    @foreach ($groups as $province => $list)
                        <optgroup label="{{ $province }}">@foreach ($list as $slug => $c)<option value="{{ $slug }}" @selected($slug === 'karachi')>{{ $c['name'] }}</option>@endforeach</optgroup>
                    @endforeach
                </select></label>
        @endif
        <label class="mx-auto mt-3 block max-w-xl text-sm font-medium">Fiqah
            <select name="fiqah" x-model="fiqah" @change="pick()" class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-base text-slate-800"><option value="h">Hanafi (sunset)</option><option value="j">Fiqa Jafria (فقہ جعفریہ)</option></select></label>
        <h2 class="mt-4 text-lg font-semibold" style="color:#fff">Sehri and iftar time today in <span x-text="c.name">{{ $cities[$shown]['name'] }}</span><span x-show="fiqah === 'j'" x-cloak>, Fiqa Jafria</span></h2>
        <p class="mt-1 text-sm text-white/80" x-text="now.date">{{ $cfg['now'][0]['date'] }}</p>
        <div class="mx-auto mt-3 grid max-w-xl grid-cols-2 gap-3">
            <div><p class="text-3xl font-bold tabular-nums" x-text="clock(adj(now.times[city])[0])">{{ Ramadan::clock($ts) }}</p><p class="mt-1 text-sm text-white/80" x-text="fiqah === 'j' ? 'Sehri ends' : 'Sehri ends (Fajr begins)'">Sehri ends (Fajr begins)</p></div>
            <div><p class="text-3xl font-bold tabular-nums" x-text="clock(adj(now.times[city])[1])">{{ Ramadan::clock($ti) }}</p><p class="mt-1 text-sm text-white/80" x-text="fiqah === 'j' ? 'Iftar' : 'Iftar (Maghrib)'">Iftar (Maghrib)</p></div>
        </div>
        <p class="mt-6 text-lg font-semibold" x-text="label">Sehri and iftar countdown</p>
        <div x-show="phase !== 'over'" class="mx-auto mt-4 grid max-w-xl grid-cols-4 gap-3">
            <template x-for="u in [['d','days'],['h','hours'],['m','minutes'],['s','seconds']]" :key="u[0]"><div><p class="text-4xl font-bold tabular-nums" x-text="String(left[u[0]]).padStart(2, '0')"></p><p class="mt-1 text-xs text-white/70 sm:text-sm" x-text="u[1]"></p></div></template>
        </div>
        <p class="mt-4 text-sm text-white/80" x-text="line"></p>
    </div>
    <div class="mt-4 flex flex-wrap justify-center gap-2 text-sm font-semibold">
        <button type="button" @click="save()" class="rounded-full bg-brand-600 px-4 py-2 text-white hover:bg-brand-700">Download timetable picture</button>
        <button type="button" x-show="canShare" x-cloak @click="share()" class="rounded-full bg-sea-700 px-4 py-2 text-white">Share picture</button>
        <a :href="'https://wa.me/?text=' + encodeURIComponent('Ramadan 2027 sehri and iftar times for ' + c.name + (fiqah === 'j' ? ' (Fiqa Jafria)' : '') + ': ' + link())" target="_blank" rel="noopener" class="rounded-full border border-slate-300 bg-white px-4 py-2 text-slate-700">Send link on WhatsApp</a>
    </div>
    <p class="mt-2 text-center text-sm text-slate-600" role="status" x-text="note"></p>
    @if ($groups)
        <details class="mt-4 rounded-xl border border-slate-200 bg-white p-4">
            <summary class="cursor-pointer font-semibold">All 30 days for <span x-text="c.name">Karachi</span><span x-show="fiqah === 'j'" x-cloak>, Fiqa Jafria</span></summary>
            <div class="mt-3 overflow-x-auto"><table class="w-full text-left">
                <thead class="bg-slate-50 text-sm"><tr><th class="px-2 py-2" scope="col">Roza</th><th class="px-2 py-2" scope="col">Date</th><th class="px-2 py-2" scope="col">Sehri ends</th><th class="px-2 py-2" scope="col">Iftar</th></tr></thead>
                <tbody><template x-for="d in days" :key="d.roza"><tr class="border-t border-slate-100"><th class="px-2 py-2" scope="row" x-text="d.roza"></th><td class="px-2 py-2" x-text="d.date"></td><td class="px-2 py-2" x-text="clock(d.s)"></td><td class="px-2 py-2" x-text="clock(d.i)"></td></tr></template></tbody>
            </table></div>
        </details>
    @endif
</div>
<script>
    window.ramToday = (cfg, first, picker) => ({
        city: first, fiqah: 'h', days: [], left: { d: 0, h: 0, m: 0, s: 0 }, phase: 'before', label: '', line: '', note: '', canShare: false, now: cfg.now[0],
        get c() { return cfg.cities[this.city]; },
        adj([s, i]) { return this.fiqah === 'j' ? [s - cfg.js, i + this.c.ji] : [s, i]; },
        init() {
            // "#lahore", "#lahore-jafria" or, on a city page, "#jafria"
            const open = (hash) => {
                const want = hash.replace(/-?jafria$/, '');
                if (hash) this.fiqah = hash === want ? 'h' : 'j';
                if (picker && Object.hasOwn(cfg.cities, want)) this.city = want;
            };
            try { if (localStorage.getItem('ramadan-fiqah') === 'j') this.fiqah = 'j'; const saved = localStorage.getItem('ramadan-city'); if (picker && Object.hasOwn(cfg.cities, saved)) this.city = saved; } catch (e) {}
            open(location.hash.slice(1));
            addEventListener('hashchange', () => { open(location.hash.slice(1)); this.load(); });
            try { this.canShare = !!navigator.canShare && navigator.canShare({ files: [new File([''], 'a.png', { type: 'image/png' })] }); } catch (e) {}
            this.load(); setInterval(() => this.tick(), 1000);
            // the options exist only after Alpine has walked the select
            this.$nextTick(() => { const s = this.$root.querySelector('select[name=city]'); if (s) s.value = this.city; });
        },
        pick() { try { if (picker) localStorage.setItem('ramadan-city', this.city); localStorage.setItem('ramadan-fiqah', this.fiqah); } catch (e) {} history.replaceState(null, '', this.link()); this.note = ''; this.load(); },
        link() { const h = [picker ? this.city : '', this.fiqah === 'j' ? 'jafria' : ''].filter(Boolean).join('-'); return location.origin + location.pathname + (h && '#' + h); },
        clock(m) { return (Math.floor(m / 60) % 12 || 12) + ':' + String(m % 60).padStart(2, '0') + (m < 720 ? ' am' : ' pm'); },
        load() {
            const day = 86400000, from = Date.parse(cfg.from + 'T00:00:00+05:00'), start = Date.parse(cfg.start + 'T00:00:00+05:00');
            this.days = this.c.times.split(' ').map((p, n) => {
                const [s, i] = this.adj(p.split('-').map(Number)), t = from + n * day;
                return { t, s, i, roza: Math.round((t - start) / day) + 1, date: new Intl.DateTimeFormat('en-GB', { timeZone: 'Asia/Karachi', weekday: 'short', day: 'numeric', month: 'short' }).format(t) };
            }).filter((d) => d.roza >= 1 && d.roza <= 30);
            dispatchEvent(new CustomEvent('ram-fiqah', { detail: this.fiqah })); // the tables outside this box follow
            this.tick();
        },
        tick() {
            const key = new Intl.DateTimeFormat('en-CA', { timeZone: 'Asia/Karachi' }).format(Date.now());
            this.now = cfg.now.find((x) => x.key === key) || cfg.now[0];
            const now = Date.now(), eid = Date.parse(cfg.eid + 'T00:00:00+05:00'), fast = this.days.filter((d) => d.t < eid);
            const d = fast.find((x) => now < x.t + x.i * 60000);
            if (!d) { this.phase = 'over'; this.label = now < eid ? 'Ramadan 2027 is ending' : 'Eid Mubarak!'; this.line = ''; return; }
            const sehri = d.t + d.s * 60000, before = now < sehri;
            this.phase = d.roza === 1 && now < d.t ? 'before' : before ? 'sehri' : 'iftar';
            this.label = { before: 'First sehri in ' + this.c.name + ' ends in', sehri: 'Sehri ends in', iftar: 'Iftar in' }[this.phase];
            this.line = 'Roza ' + d.roza + ', ' + d.date + ': sehri ends ' + this.clock(d.s) + ', iftar ' + this.clock(d.i) + (cfg.sure ? '.' : '. Expected date, the moon decides.');
            const s = Math.max(0, Math.floor(((before ? sehri : d.t + d.i * 60000) - now) / 1000));
            this.left = { d: Math.floor(s / 86400), h: Math.floor(s / 3600) % 24, m: Math.floor(s / 60) % 60, s: s % 60 };
        },
        async picture() {
            const c = this.c, k = document.createElement('canvas'); k.width = 1080; k.height = 1920;
            const urdu = '"Noto Nastaliq Urdu", serif', sans = 'system-ui, -apple-system, "Segoe UI", Roboto, sans-serif';
            try { await document.fonts.load('48px "Noto Nastaliq Urdu"', c.ur); } catch (e) {}
            const x = k.getContext('2d'), g = x.createLinearGradient(0, 0, 0, 1920);
            g.addColorStop(0, '#0b1f3f'); g.addColorStop(1, '#123a5c'); x.fillStyle = g; x.fillRect(0, 0, 1080, 1920);
            x.fillStyle = '#f7c948'; x.beginPath(); x.arc(935, 135, 62, 0, 7); x.fill(); x.fillStyle = '#0c2142'; x.beginPath(); x.arc(962, 118, 54, 0, 7); x.fill();
            const put = (t, px, py, font, fill, align = 'left', max = 940) => { x.font = font; x.fillStyle = fill; x.textAlign = align; x.fillText(t, px, py, max); };
            put('Ramadan 2027 timetable' + (this.fiqah === 'j' ? ', Fiqa Jafria' : ''), 70, 100, '600 38px ' + sans, '#f7c948', 'left', 760);
            put(c.name, 70, 180, '800 74px ' + sans, '#ffffff', 'left', 760);
            x.direction = 'rtl'; put(c.ur + ': سحری اور افطار کے اوقات', 1010, 280, '40px ' + urdu, '#ffffff', 'right'); x.direction = 'ltr';
            const cols = [110, 230, 610, 850], top = 350, row = 45;
            x.fillStyle = '#f7c948'; x.fillRect(60, top, 960, 52);
            ['Roza', 'Date', 'Sehri ends', 'Iftar'].forEach((t, n) => put(t, cols[n] - (n ? 0 : 30), top + 37, '700 30px ' + sans, '#0b1f3f'));
            this.days.forEach((d, n) => {
                const y = top + 52 + n * row; x.fillStyle = n % 2 ? '#ffffff' : '#eef4fa'; x.fillRect(60, y, 960, row);
                put(String(d.roza), cols[0] + 10, y + 33, '700 29px ' + sans, '#0b1f3f', 'center'); put(d.date, cols[1], y + 33, '29px ' + sans, '#33475b');
                put(this.clock(d.s), cols[2], y + 33, '600 29px ' + sans, '#0b1f3f'); put(this.clock(d.i), cols[3], y + 33, '600 29px ' + sans, '#0b1f3f');
            });
            put((cfg.sure ? '' : 'Dates are expected, the moon decides. ') + (this.fiqah === 'j' ? 'Follow your imambargah if it differs.' : 'Fajr 18°, sunset. Follow your local mosque if it differs.'), 540, 1800, '26px ' + sans, '#d5e2ee', 'center');
            put('buntyfun.com/ramadan-calendar', 540, 1860, '700 34px ' + sans, '#f7c948', 'center');
            return new Promise((ok, no) => k.toBlob((b) => b ? ok(new File([b], 'ramadan-2027-' + this.city + (this.fiqah === 'j' ? '-jafria' : '') + '.png', { type: 'image/png' })) : no(new Error('no picture')), 'image/png'));
        },
        async save() {
            try { const f = await this.picture(), u = URL.createObjectURL(f), a = document.createElement('a'); a.href = u; a.download = f.name; document.body.append(a); a.click(); a.remove(); setTimeout(() => URL.revokeObjectURL(u), 10000); this.note = 'Picture saved. Send it to family or set it as your status.'; }
            catch (e) { this.note = 'The picture could not be made on this browser. Please try another one.'; }
        },
        async share() {
            try { await navigator.share({ files: [await this.picture()], title: 'Ramadan 2027 ' + this.c.name }); }
            catch (e) { if (e.name !== 'AbortError') this.note = 'Sharing did not work here. Use Download instead.'; }
        },
    });
</script>
