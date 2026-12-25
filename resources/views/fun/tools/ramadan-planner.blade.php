@php
    use App\Content\Ramadan;
    $groups = Ramadan::provinces();
    $data = ['from' => Ramadan::TIMES_FROM, 'start' => Ramadan::START, 'sure' => Ramadan::CONFIRMED, 'cities' => array_map(fn ($c) => [$c['name'], $c['times']], array_merge(...array_values($groups)))];
@endphp
@include('fun.tools._sheet')
<div x-data="ramPlan({{ Js::from($data) }})" class="mt-6">
    <div class="mx-auto grid max-w-3xl gap-3 sm:grid-cols-2">
        <label class="block text-sm font-medium">Your city, for sehri and iftar times
            <select x-model="city" @change="save()" class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-base">
                <option value="">No times (I live somewhere else)</option>
                @foreach ($groups as $province => $list)<optgroup label="{{ $province }}">@foreach ($list as $slug => $c)<option value="{{ $slug }}">{{ $c['name'] }}</option>@endforeach</optgroup>@endforeach
            </select></label>
        <label class="block text-sm font-medium">Your first fast
            <select x-model="start" @change="save()" class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-base">
                <option value="2027-02-08">Monday 8 February 2027</option><option value="2027-02-09">Tuesday 9 February 2027</option>
            </select></label>
    </div>
    @unless (Ramadan::CONFIRMED)<p class="mx-auto mt-2 max-w-3xl text-sm text-slate-600">The date depends on the moon. Change it here if your first fast is on the other day; your ticks stay.</p>@endunless

    <div class="mx-auto mt-6 max-w-3xl rounded-2xl border border-slate-200 bg-white p-5 text-center">
        <h2 class="text-lg font-bold">Print the planner</h2>
        <div class="mt-3 flex flex-wrap justify-center gap-2 font-semibold">
            <button type="button" @click="printMonth()" class="rounded-full bg-brand-600 px-5 py-2.5 text-white">Whole month on 1 page</button>
            <button type="button" @click="printDays()" class="rounded-full border border-slate-300 bg-white px-5 py-2.5">Daily pages (15 sheets)</button>
        </div>
        <p class="mt-2 text-sm text-slate-600">A4. Choose "Save as PDF" in the print window to keep a file.</p>
    </div>

    <div class="mx-auto mt-6 max-w-3xl rounded-2xl border border-slate-200 bg-white p-5">
        <h2 class="text-center text-lg font-bold">Or tick it here</h2>
        <div class="mt-3 flex items-center justify-between gap-2">
            <button type="button" @click="d = Math.max(0, d - 1)" :disabled="d === 0" class="rounded-full border border-slate-300 bg-white px-4 py-2 font-semibold disabled:opacity-40" aria-label="Day before">←</button>
            <p class="text-center"><strong class="text-xl text-navy-700" x-text="'Roza ' + (d + 1)"></strong><br><span class="text-sm text-slate-600" x-text="long(d)"></span></p>
            <button type="button" @click="d = Math.min(29, d + 1)" :disabled="d === 29" class="rounded-full border border-slate-300 bg-white px-4 py-2 font-semibold disabled:opacity-40" aria-label="Next day">→</button>
        </div>
        <p x-show="city" class="mt-2 text-center font-semibold text-brand-600" x-text="'Sehri ends ' + time(d, 0) + ' · Iftar ' + time(d, 1)"></p>
        <div class="mt-4 grid grid-cols-2 gap-2 sm:grid-cols-3">
            <template x-for="(t, i) in things" :key="i"><button type="button" @click="tick(d, i)" :aria-pressed="has(d, i)" class="rounded-xl px-3 py-2.5 text-left font-semibold" :class="has(d, i) ? 'bg-sea-700 text-white' : 'border border-slate-200 bg-white text-navy-700'"><span x-text="has(d, i) ? '✓' : '○'"></span> <span x-text="i === 7 ? 'Quran: juz ' + (d + 1) : t"></span></button></template>
        </div>
        <p class="mt-4 text-center text-sm text-slate-600" aria-live="polite">Fasts: <strong x-text="count(0)"></strong> of 30 · Juz read: <strong x-text="count(7)"></strong> of 30 · Prayers: <strong x-text="count(1) + count(2) + count(3) + count(4) + count(5)"></strong> of 150</p>
        <div class="mt-3 grid grid-cols-5 gap-2">
            <template x-for="n in 30" :key="n"><button type="button" @click="d = n - 1" :aria-label="'Roza ' + n + ', ' + (ticks[n - 1] || []).length + ' of 9 done'" class="rounded-xl py-2 text-sm font-semibold" :class="[(ticks[n - 1] || []).length === 9 ? 'bg-sea-700 text-white' : (ticks[n - 1] || []).length ? 'bg-amber-100 text-navy-700' : 'bg-slate-100 text-slate-600', d === n - 1 ? 'ring-2 ring-brand-500' : '']" x-text="n"></button></template>
        </div>
        <p class="mt-3 text-center text-sm text-slate-600">Your ticks stay in this browser on this device. Nothing is sent to us.</p>
    </div>
</div>
<section class="mx-auto mt-10 max-w-3xl">
    <h2 class="text-lg font-bold">What is in the planner</h2>
    <ul class="mt-3 space-y-2 text-slate-700">
        <li><strong>Month page:</strong> 30 rows with the date, sehri and iftar in your city, and boxes for the fast, five prayers, taraweeh, one juz and charity.</li>
        <li><strong>Daily pages:</strong> two days on each sheet, with the same boxes and space for your dua, meals, a good deed and what you are thankful for.</li>
        <li><strong>Times:</strong> {{ count($data['cities']) }} cities of Pakistan, from our <a class="text-navy-600 underline" href="{{ route('ramadan.index') }}">Ramadan calendar</a>. They are calculated, so follow your local mosque if its timetable differs.</li>
    </ul>
</section>
<script>
    window.ramPlan = (cfg) => ({
        city: '', start: cfg.start, d: 0, ticks: {}, things: ['Fast', 'Fajr', 'Zuhr', 'Asr', 'Maghrib', 'Isha', 'Taraweeh', 'Quran', 'Charity or good deed'],
        init() {
            const s = BF.store.get('ramadan_planner');
            // Once the date is announced everyone gets the announced one, whatever they had picked before, but can still change it.
            if (s) { this.city = cfg.cities[s.city] ? s.city : ''; this.ticks = s.ticks || {}; if (s.start && s.sure === cfg.sure) this.start = s.start; }
            const n = new Date(), day = Math.round((Date.UTC(n.getFullYear(), n.getMonth(), n.getDate()) - this.utc(this.start)) / 864e5);
            this.d = day >= 0 && day < 30 ? day : 0;
        },
        utc(s) { const [y, m, d] = s.split('-').map(Number); return Date.UTC(y, m - 1, d); },
        date(i) { return new Date(this.utc(this.start) + i * 864e5); },
        long(i) { return this.date(i).toLocaleDateString('en-GB', { weekday: 'long', day: 'numeric', month: 'long', timeZone: 'UTC' }); },
        short(i) { return this.date(i).toLocaleDateString('en-GB', { weekday: 'short', day: 'numeric', month: 'short', timeZone: 'UTC' }); },
        time(i, w) {
            if (!this.city) return '';
            const m = Number(cfg.cities[this.city][1].split(' ')[Math.round((this.utc(this.start) - this.utc(cfg.from)) / 864e5) + i].split('-')[w]);
            return (Math.floor(m / 60) % 12 || 12) + ':' + String(m % 60).padStart(2, '0') + (m < 720 ? ' am' : ' pm');
        },
        has(i, t) { return (this.ticks[i] || []).includes(t); },
        tick(i, t) { const a = this.ticks[i] || []; this.ticks = { ...this.ticks, [i]: a.includes(t) ? a.filter((x) => x !== t) : [...a, t] }; this.save(); },
        count(t) { return Object.values(this.ticks).filter((a) => a.includes(t)).length; },
        save() { BF.store.set('ramadan_planner', { city: this.city, start: this.start, ticks: this.ticks, sure: cfg.sure }); },
        title() { return 'Ramadan 2027 Planner' + (this.city ? ': ' + cfg.cities[this.city][0] : ''); },
        foot: '<p class="foot">Times are calculated. Follow your local mosque if its timetable differs. Free planner: buntyfun.com/fun/ramadan-planner</p>',
        printMonth() {
            const t = this.city ? '<th>Sehri ends</th><th>Iftar</th>' : '', c = '<td></td>'.repeat(6);
            printSheet('<div class="page"><h2 style="text-align:center">' + this.title() + '</h2><p style="text-align:center;margin:3px 0 8px">Name: ______________________ &nbsp; My goal: ____________________________________</p><table style="text-align:center;font-size:11px"><tr><th>Roza</th><th>Date</th>' + t + '<th>Fast</th><th>Fajr</th><th>Zuhr</th><th>Asr</th><th>Maghrib</th><th>Isha</th><th>Taraweeh</th><th>Juz</th><th>Charity</th></tr>'
                + Array.from({ length: 30 }, (_, i) => '<tr style="height:7.8mm"><th>' + (i + 1) + '</th><td>' + this.short(i) + '</td>' + (this.city ? '<td>' + this.time(i, 0) + '</td><td>' + this.time(i, 1) + '</td>' : '') + c + '<td></td><td style="color:#777">' + (i + 1) + '</td><td></td></tr>').join('') + '</table>' + this.foot + '</div>');
        },
        printDays() {
            const box = '<span style="display:inline-block;width:13px;height:13px;border:1px solid #000;vertical-align:-2px;margin-right:4px"></span>';
            const space = (label, h) => '<div style="border:1px solid #333;height:' + h + 'mm;padding:4px 6px;margin-top:2.5mm"><strong>' + label + '</strong></div>';
            const day = (i) => '<div style="height:128mm;overflow:hidden"><h2 style="font-size:20px">Roza ' + (i + 1) + ' <span style="font-size:13px;font-weight:normal">' + this.long(i) + (this.city ? ' &nbsp; Sehri ends ' + this.time(i, 0) + ' &nbsp; Iftar ' + this.time(i, 1) : '') + '</span></h2><p style="margin:3mm 0 0;font-size:13px">'
                + this.things.map((t, k) => '<span style="display:inline-block;margin-right:14px;margin-bottom:4px">' + box + (k === 7 ? 'Juz ' + (i + 1) : t) + '</span>').join('') + '</p>' + space('My dua today', 24) + '<div style="display:flex;gap:3mm"><div style="flex:1">' + space('Sehri', 20) + '</div><div style="flex:1">' + space('Iftar', 20) + '</div></div>' + space('A good deed for someone', 14) + space('Three things I am thankful for', 24) + '</div>';
            printSheet(Array.from({ length: 15 }, (_, p) => '<div class="page">' + day(p * 2) + '<div style="border-top:1px dashed #777;margin:2mm 0"></div>' + day(p * 2 + 1) + '<p class="foot" style="margin-top:0">buntyfun.com/fun/ramadan-planner</p></div>').join(''));
        },
    });
</script>
