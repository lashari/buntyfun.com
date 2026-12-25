{{-- Coloring pages: tap a color, tap an area. Colors are kept in this browser only. Pictures: App\Content\ColoringPages. --}}
@php
    use App\Content\ColoringPages;
    $sets = ColoringPages::for($cfg['sets']);
    $ver = substr(md5_file(public_path('images/coloring/lantern.svg')), 0, 6);
    $src = fn ($s) => asset("images/coloring/$s.svg").'?v='.$ver;
    $colors = ['Red' => '#ef4444', 'Orange' => '#fb923c', 'Yellow' => '#fde047', 'Gold' => '#eab308', 'Light green' => '#a3e635', 'Green' => '#22c55e', 'Dark green' => '#15803d', 'Teal' => '#2dd4bf', 'Sky blue' => '#7dd3fc',
        'Blue' => '#3b82f6', 'Dark blue' => '#1e40af', 'Purple' => '#a855f7', 'Pink' => '#f9a8d4', 'Dark pink' => '#ec4899', 'Skin' => '#fcd9b6', 'Brown' => '#a16207', 'Dark brown' => '#713f12', 'Gray' => '#94a3b8'];
@endphp
@include('fun.tools._sheet')
<div x-data="coloring({{ Js::from(['sets' => array_map(fn ($s) => array_keys($s[1]), $sets), 'names' => collect($sets)->flatMap(fn ($s) => $s[1])->all(), 'base' => asset('images/coloring'), 'v' => $ver]) }})" @hashchange.window="fromHash()" class="mx-auto mt-6 max-w-3xl">
    @if (count($sets) > 1)
        <div class="flex flex-wrap justify-center gap-2 text-sm font-semibold" role="group" aria-label="Picture sets">
            @foreach ($sets as $k => $s)<button type="button" @click="set = '{{ $k }}'; $nextTick(() => $refs.strip.scrollLeft = 0)" :aria-pressed="set === '{{ $k }}'" class="rounded-full px-4 py-2.5" :class="set === '{{ $k }}' ? 'bg-navy-700 text-white' : 'border border-slate-300 bg-white'">{{ $s[0] }}</button>@endforeach
        </div>
    @endif
    <div class="mt-4 overflow-x-auto" style="padding:5px 5px 10px" x-ref="strip" data-strip>
        @foreach ($sets as $k => $s)
            <div class="flex gap-3" x-show="set === '{{ $k }}'" @if (! $loop->first) x-cloak @endif>
                @foreach ($s[1] as $slug => $name)
                    <button type="button" @click="open('{{ $slug }}')" :aria-pressed="pic === '{{ $slug }}'" class="shrink-0 rounded-xl bg-white p-2 text-center text-xs font-semibold" style="width:104px" :class="pic === '{{ $slug }}' ? 'ring-4 ring-brand-300' : 'border border-slate-200'">
                        <img src="{{ $src($slug) }}" alt="{{ $name }} coloring page" width="88" height="110" loading="lazy"><span class="mt-1 block leading-tight" @if ($k === 'letters') lang="ur" style="line-height:2" @endif>{{ $name }}</span></button>
                @endforeach
            </div>
        @endforeach
    </div>

    <div class="mx-auto mt-4" style="max-width:min(100%,560px)">
        <div x-ref="page" @click="paint($event)" class="overflow-hidden rounded-2xl bg-white shadow-lg" style="aspect-ratio:4/5;cursor:pointer" role="img" :aria-label="names[pic] + ', coloring page'" data-page></div>
        <div class="mt-4 grid gap-2" style="grid-template-columns:repeat(auto-fill,minmax(max(44px,9%),1fr))" role="group" aria-label="Colors">
            @foreach ($colors as $n => $c)<button type="button" @click="color = '{{ $c }}'" :aria-pressed="color === '{{ $c }}'" aria-label="{{ $n }}" title="{{ $n }}" class="aspect-square rounded-full" style="background:{{ $c }};box-shadow:inset 0 -3px 6px #0003" :style="{ outline: color === '{{ $c }}' ? '4px solid #0f2a4a' : 'none', outlineOffset: '2px' }"></button>@endforeach
        </div>
        <div class="mt-4 flex flex-wrap items-center justify-center gap-2 text-sm font-semibold">
            <button type="button" @click="color = ''" :aria-pressed="color === ''" class="rounded-full px-4 py-2.5" :class="color === '' ? 'bg-navy-700 text-white' : 'border border-slate-300 bg-white'">Eraser</button>
            <label class="flex items-center gap-2 rounded-full border border-slate-300 bg-white px-4 py-2">Any color <input type="color" value="#ff7f50" @input="color = $event.target.value" @click="color = $event.target.value" style="width:28px;height:24px;padding:0;border:0"></label>
            <button type="button" @click="undo()" :disabled="!past.length" :class="past.length ? '' : 'opacity-50'" class="rounded-full border border-slate-300 bg-white px-4 py-2.5">Undo</button>
            <button type="button" @click="clear()" class="rounded-full border border-slate-300 bg-white px-4 py-2.5" x-text="sure ? 'Tap again to clear' : 'Start again'"></button>
        </div>
        <div class="mt-6 flex flex-wrap justify-center gap-3 font-semibold">
            <button type="button" @click="save()" class="rounded-full bg-brand-600 px-6 py-3 text-white hover:bg-brand-700">Save my picture</button>
            <button type="button" x-show="canShare" x-cloak @click="share()" class="rounded-full bg-sea-700 px-6 py-3 text-white">Share picture</button>
        </div>
        <p class="mt-2 min-h-6 text-center text-sm text-slate-600" role="status" x-text="note"></p>
    </div>

    <div class="mt-4 rounded-2xl border border-slate-200 bg-white p-5 text-center">
        <h2 class="text-lg font-bold">Print on A4</h2>
        <p class="mt-1 text-sm text-slate-600">Choose "Save as PDF" in the print window to keep a file.</p>
        <div class="mt-3 flex flex-wrap justify-center gap-2 font-semibold">
            <button type="button" @click="print([pic])" class="rounded-full bg-brand-600 px-5 py-2.5 text-white">Print this page to color</button>
            <button type="button" @click="print(sets[set])" class="rounded-full border border-slate-300 bg-white px-5 py-2.5" x-text="'Print the whole set (' + sets[set].length + ' pages)'"></button>
            <button type="button" @click="print([pic], true)" class="rounded-full border border-slate-300 bg-white px-5 py-2.5">Print with my colors</button>
        </div>
    </div>
</div>
@isset($sets['letters'])
    <section class="mx-auto mt-10 max-w-3xl">
        <h2 class="text-lg font-bold">All the letters and words</h2>
        <div class="mt-3 grid grid-cols-2 gap-2 sm:grid-cols-4">
            @foreach (ColoringPages::LETTERS as [$l, $w, $en, $mean])
                <p class="rounded-xl border border-slate-200 bg-white p-3 text-center text-sm"><span lang="ur" dir="rtl" class="block text-lg" style="line-height:2.2;font-family:'Noto Nastaliq Urdu',serif"><strong>{{ $l }}</strong> &nbsp; {{ $w }}</span>{{ $en }}: {{ $mean }}</p>
            @endforeach
        </div>
    </section>
@endisset
<script>
    window.coloring = (d) => ({
        ...d, set: Object.keys(d.sets)[0], pic: '', color: '#ef4444', done: {}, past: [], sure: false, note: '', canShare: false,
        init() {
            const s = BF.store.get('coloring'); if (s && typeof s === 'object') this.done = s;
            try { this.canShare = !!navigator.canShare && navigator.canShare({ files: [new File(['x'], 'x.png', { type: 'image/png' })] }); } catch { this.canShare = false; }
            this.open(this.sets[this.set][0]); this.fromHash();
        },
        fromHash() { const h = location.hash.slice(1), s = Object.keys(this.sets).find((k) => this.sets[k].includes(h)); if (s) { this.set = s; this.open(h); } },
        async svg(p) { const r = await fetch(this.base + '/' + p + '.svg?v=' + this.v); if (!r.ok) throw new Error(p); return r.text(); },
        areas(el) { return [...el.querySelector('.a').children]; },
        fill(el, p) { const c = this.done[p] || {}; this.areas(el).forEach((a, i) => /^#[0-9a-f]{6}$/i.test(c[i]) ? a.setAttribute('fill', c[i]) : a.removeAttribute('fill')); },
        async open(p) {
            if (p === this.pic) return; this.pic = p; this.past = []; this.sure = false; this.note = '';
            try {
                const t = await this.svg(p); if (this.pic !== p) return; // another picture was chosen meanwhile
                this.$refs.page.innerHTML = t; const s = this.$refs.page.firstElementChild; s.setAttribute('width', '100%'); s.setAttribute('height', '100%'); this.fill(s, p);
            } catch { if (this.pic === p) { this.pic = ''; this.note = 'The picture could not load. Check your internet and tap it again.'; } }
        },
        put(i, c) { const m = { ...(this.done[this.pic] || {}) }; if (c) m[i] = c; else delete m[i]; this.done = { ...this.done, [this.pic]: m }; BF.store.set('coloring', this.done); this.fill(this.$refs.page, this.pic); },
        paint(e) {
            const g = this.$refs.page.querySelector('.a'), a = e.target; if (!g || a.parentNode !== g) return;
            const i = this.areas(this.$refs.page).indexOf(a), old = (this.done[this.pic] || {})[i] || ''; this.sure = false; if (old === this.color) return;
            if (!this.past.length) BF.track('coloring_start', { picture: this.pic });
            this.past.push([[i, old]]); this.put(i, this.color);
        },
        undo() { (this.past.pop() || []).forEach(([i, c]) => this.put(i, c)); },
        clear() {
            const m = this.done[this.pic] || {}; if (!Object.keys(m).length) return; if (!this.sure) { this.sure = true; return; }
            this.sure = false; this.past.push(Object.entries(m)); this.done = { ...this.done, [this.pic]: {} }; BF.store.set('coloring', this.done); this.fill(this.$refs.page, this.pic); this.note = 'Cleared. Press Undo to bring the colors back.';
        },
        async file() {
            const s = this.$refs.page.firstElementChild.cloneNode(true); s.setAttribute('width', 1200); s.setAttribute('height', 1500);
            const u = URL.createObjectURL(new Blob([new XMLSerializer().serializeToString(s)], { type: 'image/svg+xml' })), im = new Image(); im.src = u; await im.decode();
            const c = document.createElement('canvas'); c.width = 1200; c.height = 1560; const g = c.getContext('2d'); g.fillStyle = '#fff'; g.fillRect(0, 0, 1200, 1560); g.drawImage(im, 0, 0, 1200, 1500); URL.revokeObjectURL(u);
            g.fillStyle = '#475569'; g.font = '600 26px Poppins, sans-serif'; g.textAlign = 'center'; g.fillText('buntyfun.com', 600, 1534);
            return new File([await new Promise((r) => c.toBlob(r, 'image/png'))], 'buntyfun-' + this.pic + '.png', { type: 'image/png' });
        },
        async save() { try { const f = await this.file(), a = document.createElement('a'); a.href = URL.createObjectURL(f); a.download = f.name; a.click(); setTimeout(() => URL.revokeObjectURL(a.href), 5000); this.note = 'Saved to your downloads.'; BF.track('download', { page_path: location.pathname, picture: this.pic }); } catch { this.note = 'The picture could not be saved. Please try again.'; } },
        async share() { try { await navigator.share({ files: [await this.file()], text: 'I colored this on ' + location.origin + location.pathname }); BF.track('share', { page_path: location.pathname }); } catch (e) { if (e.name !== 'AbortError') this.note = 'Sharing did not work here. Use "Save my picture".'; } },
        async print(list, mine = false) {
            try {
                const all = await Promise.all(list.map((p) => this.svg(p))), box = document.createElement('div');
                printSheet(all.map((t, i) => {
                    box.innerHTML = t; const s = box.firstElementChild; s.setAttribute('style', 'display:block;height:236mm;width:188.8mm;max-width:100%;margin:0 auto'); if (mine) this.fill(s, list[i]);
                    return '<div class="page"><p style="margin:0 0 8px;font-size:15px">Name: ______________________________</p>' + s.outerHTML + '<p class="foot">Free coloring pages: buntyfun.com' + location.pathname + '</p></div>';
                }).join(''));
            } catch { this.note = 'The pages could not load. Check your internet and try again.'; }
        },
    });
</script>
