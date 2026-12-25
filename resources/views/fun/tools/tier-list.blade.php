{{-- Tier list maker: tap an item, tap a row (or drag with a mouse). Saved in this browser only; own photos are never uploaded. --}}
@php
    $tile = <<<'HTML'
<button type="button" draggable="true" @click.stop="tap(id)" @dragstart="sel = id; $event.dataTransfer.setData('text/plain', 'x'); $event.dataTransfer.effectAllowed = 'move'" @dragover.prevent @drop.prevent.stop="drop(id)"
    :aria-pressed="sel === id" :class="sel === id ? 'ring-4 ring-brand-300' : ''" :style="skin(id)" class="flex items-center gap-2 overflow-hidden rounded-lg px-2 text-left text-sm font-semibold leading-tight text-white">
    <template x-if="it(id).img"><img :src="it(id).img" alt="" width="56" height="56" class="shrink-0 rounded-lg" style="width:56px;height:56px;margin:4px 0"></template><span x-show="it(id).e" class="shrink-0 text-lg" aria-hidden="true" x-text="it(id).e"></span><span class="break-words" x-text="it(id).t"></span></button>
HTML;
@endphp
<div x-data="tierList({{ Js::from(\App\Content\TierLists::forPage()) }})" @hashchange.window="fromHash()" class="mt-6">
    <label class="block text-sm font-medium">Choose a list
        <select x-model="list" @change="open(list, true)" class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-base">
            @foreach (\App\Content\TierLists::ALL as $k => $l)<option value="{{ $k }}">{{ $l[0] }}</option>@endforeach
        </select></label>
    <p x-show="guest" x-cloak class="mt-4 rounded-xl bg-brand-50 p-4 text-sm font-semibold">This is a ranking someone shared with you. Do you agree?
        <button type="button" @click="open(list, true)" class="ml-2 rounded-full bg-brand-600 px-4 py-2 text-white">Make my own</button></p>

    <div class="mt-4 overflow-hidden rounded-2xl shadow-lg" style="background:#15171c">
        <label class="block"><span class="sr-only">Title</span><input x-model="title" @input="save()" maxlength="50" class="w-full border-0 px-4 py-3 text-center text-lg font-bold text-white" style="background:#15171c"></label>
        <template x-for="(r, i) in rows" :key="i">
            <div class="flex" style="border-top:3px solid #000;min-height:64px" @click="sel !== null && put(i)" @dragover.prevent @drop.prevent="put(i, false)" data-row>
                <div class="flex shrink-0 items-center justify-center p-2" :style="'width:72px;background:linear-gradient(160deg,#fff8,#fff0 45%,#0002),' + colours[i]">
                    <input x-show="edit" x-model="r.n" @click.stop @input="save()" maxlength="14" :aria-label="'Name of row ' + (i + 1)" class="w-full rounded-lg border border-slate-300 bg-white px-1 text-center text-sm">
                    <span x-show="!edit" class="w-full break-words text-center font-bold leading-tight text-slate-900" :class="r.n.length > 3 ? 'text-xs' : 'text-2xl'" x-text="r.n"></span>
                </div>
                <div class="flex min-w-0 flex-1 flex-wrap gap-2 p-2"><template x-for="id in r.i" :key="id">{!! $tile !!}</template></div>
            </div>
        </template>
    </div>

    <div class="mt-4 flex flex-wrap items-center gap-2" x-show="!guest">
        <button type="button" @click="edit = !edit" class="rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold" x-text="edit ? 'Done' : 'Rename rows'"></button>
        <button type="button" x-show="edit && rows.length < 7" @click="rows.push({ n: 'New', i: [] }); save()" class="rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold">Add a row</button>
        <button type="button" x-show="edit && rows.length > 2" @click="rows.pop(); sel = null; save()" class="rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold">Remove last row</button>
        <button type="button" x-show="!edit" @click="reset()" class="rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold" x-text="sure ? 'Tap again to clear' : 'Start again'"></button>
    </div>

    <div x-show="!guest" class="mt-4 rounded-2xl p-4" style="background:#23262e" @dragover.prevent @drop.prevent="put(-1, false)">
        <p class="text-sm font-semibold text-white" x-text="pool().length ? 'Tap an item, then choose its row. Left: ' + pool().length : (all().length ? 'All ranked. Save the picture below.' : 'Add your items below to start.')"></p>
        <div class="mt-3 flex flex-wrap gap-2" data-pool><template x-for="id in pool()" :key="id">{!! $tile !!}</template></div>
    </div>

    <form x-show="!guest" @submit.prevent="add()" class="mt-4 grid gap-3 sm:grid-cols-2">
        <label class="block text-sm font-medium">Add your own items (put commas between them)
            <span class="mt-1 flex gap-2"><input x-model="text" dir="auto" maxlength="400" placeholder="e.g. Karachi, Lahore, Multan" class="min-w-0 flex-1 rounded-xl border border-slate-300 bg-white px-4 py-3 text-base"><button class="shrink-0 rounded-xl bg-brand-600 px-4 font-semibold text-white">Add</button></span></label>
        <label class="block text-sm font-medium">Or add pictures (they stay on your device)<input type="file" accept="image/*" multiple @change="photos($event)" class="mt-3 block w-full text-sm"></label>
    </form>

    <div class="mt-6 flex flex-wrap justify-center gap-3">
        <button type="button" @click="download()" class="rounded-full bg-brand-600 px-6 py-3 font-semibold text-white hover:bg-brand-700">Save as picture</button>
        <button type="button" x-show="canShare" x-cloak @click="share()" class="rounded-full bg-sea-700 px-6 py-3 font-semibold text-white">Share picture</button>
        <button type="button" x-show="list !== 'blank'" @click="copyLink()" class="rounded-full border border-slate-300 bg-white px-6 py-3 font-semibold text-slate-700 hover:bg-slate-50">Copy link to my ranking</button>
    </div>
    <p class="mt-2 text-center text-sm text-slate-500" role="status" x-text="note"></p>

    <div x-show="sel !== null" x-cloak class="fixed inset-x-0 bottom-0 z-40 bg-white px-4 py-3 shadow-lg" style="border-top:1px solid #cbd5e1" data-bar>
        <div class="mx-auto max-w-3xl">
            <p class="text-center text-sm">Where does <strong x-text="sel !== null ? it(sel).t || 'this picture' : ''"></strong> go?</p>
            <div class="mt-2 flex flex-wrap justify-center gap-2">
                <template x-for="(r, i) in rows" :key="i"><button type="button" @click="put(i)" class="rounded-lg px-4 py-3 font-bold text-slate-900" :style="'background:' + colours[i]" x-text="r.n"></button></template>
                <button type="button" x-show="placed(sel)" @click="put(-1)" class="rounded-lg border border-slate-300 px-3 py-3 text-sm font-semibold">Take out</button>
                <button type="button" x-show="String(sel)[0] === 'x'" @click="del()" class="rounded-lg border border-slate-300 px-3 py-3 text-sm font-semibold">Delete</button>
                <button type="button" @click="sel = null" class="rounded-lg border border-slate-300 px-3 py-3 text-sm font-semibold">Close</button>
            </div>
        </div>
    </div>
    <div x-show="sel !== null" x-cloak style="height:130px" aria-hidden="true"></div>
</div>
<script>
    window.tierList = (lists) => {
        const NAMES = ['S', 'A', 'B', 'C', 'D'], HUE = ['#1d4e89,#12305a', '#7b2d6b,#4c1a44', '#0f766e,#0a4a46', '#9a3412,#65210b', '#4338ca,#2a2388', '#3f6212,#283f0b', '#9f1239,#650b25'];
        const fresh = () => NAMES.map((n) => ({ n, i: [] }));
        const lin = (g, a, x1, y1, x2, y2) => { const q = g.createLinearGradient(x1, y1, x2, y2); a.forEach((c, i) => q.addColorStop(i / (a.length - 1), c)); return q; };
        const imgs = {};
        return {
            colours: ['#ff7f7f', '#ffbf7f', '#ffe27f', '#b9f27c', '#7fd6ff', '#c3a6ff', '#ffa6dc'],
            list: 'pakistani-food', title: '', rows: fresh(), extra: [], sel: null, text: '', edit: false, sure: false, guest: false, note: '', canShare: false,
            init() {
                try { this.canShare = !!navigator.canShare && navigator.canShare({ files: [new File(['x'], 'x.jpg', { type: 'image/jpeg' })] }); } catch { this.canShare = false; }
                this.open(this.list); this.fromHash();
            },
            // #fast-food opens a list; #fast-food/0.3-1--5 opens a shared ranking (item positions, row by row)
            fromHash() {
                const [l, r] = location.hash.slice(1).split('/'); if (!Object.hasOwn(lists, l)) return; this.open(l); if (!r || l === 'blank') return;
                const seen = new Set(), rows = r.split('-').slice(0, 7).map((x, i) => ({ n: NAMES[i] || String(i + 1), i: x.split('.').filter((v) => /^\d{1,3}$/.test(v)).map(Number).filter((v) => v < lists[l].i.length && !seen.has(v) && seen.add(v)) }));
                if (!seen.size) return; this.rows = rows; this.title = lists[l].t.replace(/^My /, 'A '); this.extra = []; this.guest = true; BF.track('fun_tier_shared_open', { list: l });
            },
            // own = the visitor chose it: then a shared ranking leaves the address too
            open(l, own = false) {
                const s = BF.store.get('tier_' + l, null); this.list = l; this.sel = null; this.guest = false; this.edit = this.sure = false; this.note = '';
                this.title = s?.title ?? lists[l].t; this.extra = Array.isArray(s?.extra) ? s.extra : [];
                const ok = new Set(this.all()); this.rows = Array.isArray(s?.rows) && s.rows.length ? s.rows.slice(0, 7).map((r) => ({ n: String(r.n), i: (r.i || []).filter((x) => ok.delete(x)) })) : fresh();
                if (own && location.hash) history.replaceState(null, '', '#' + l);
            },
            save() { if (!this.guest) BF.store.set('tier_' + this.list, { title: this.title, rows: this.rows, extra: this.extra }); },
            all() { return [...lists[this.list].i.keys(), ...this.extra.map((x) => x.id)]; },
            it(id) { if (typeof id === 'number') { const x = lists[this.list].i[id]; return x ? { t: x[0], e: x[1] } : { t: '' }; } return this.extra.find((x) => x.id === id) || { t: '' }; },
            placed(id) { return this.rows.some((r) => r.i.includes(id)); },
            pool() { return this.all().filter((id) => !this.placed(id)); },
            hue(id) { return HUE[(typeof id === 'number' ? id : +id.slice(1)) % HUE.length].split(','); },
            skin(id) { return 'min-height:44px;max-width:170px;background:linear-gradient(180deg,rgba(255,255,255,.28),rgba(255,255,255,0) 45%),linear-gradient(160deg,' + this.hue(id) + ');box-shadow:0 3px 6px rgba(0,0,0,.45),inset 0 -2px 0 rgba(0,0,0,.3)'; },
            tap(id) { if (this.guest) return; if (this.sel !== null && this.sel !== id && this.placed(id)) return this.drop(id); this.sel = this.sel === id ? null : id; },
            lift(id) { this.rows.forEach((r) => { r.i = r.i.filter((x) => x !== id); }); },
            // i = row, -1 = back to the pool; next = pick the following unranked item, so a phone user only taps rows
            put(i, next = true) {
                if (this.sel === null || this.guest) return; const id = this.sel, p = this.pool(), k = p.indexOf(id);
                this.lift(id); if (i >= 0) this.rows[i].i.push(id); this.sel = next && k >= 0 && i >= 0 ? p[k + 1] ?? p.find((x) => x !== id) ?? null : null; this.note = ''; this.save();
            },
            drop(before) { const id = this.sel; this.sel = null; if (id === null || id === before || this.guest) return; this.lift(id); const r = this.rows.find((x) => x.i.includes(before)); if (r) r.i.splice(r.i.indexOf(before), 0, id); this.save(); },
            reset() { if (!this.sure) { this.sure = true; setTimeout(() => { this.sure = false; }, 4000); return; } this.sure = false; this.sel = null; this.rows = this.rows.map((r) => ({ n: r.n, i: [] })); this.save(); },
            push(t, img) { if (this.extra.length >= 60) { this.note = 'A list can have up to 60 of your own items.'; return; } this.extra.push({ id: 'x' + (Math.max(0, ...this.extra.map((x) => +x.id.slice(1))) + 1), t, ...(img ? { img } : {}) }); },
            add() { this.note = ''; this.text.split(/[,،\n]/).map((x) => x.trim().slice(0, 40)).filter(Boolean).forEach((t) => this.push(t)); this.text = ''; this.save(); },
            del() { const id = this.sel; this.sel = null; this.lift(id); this.extra = this.extra.filter((x) => x.id !== id); this.save(); },
            async photos(e) {
                this.note = ''; for (const f of [...e.target.files].slice(0, 60)) { const u = URL.createObjectURL(f); try { const im = new Image(); im.src = u; await im.decode(); const c = document.createElement('canvas'), s = Math.min(im.width, im.height); c.width = c.height = 200; c.getContext('2d').drawImage(im, (im.width - s) / 2, (im.height - s) / 2, s, s, 0, 0, 200, 200); this.push('', c.toDataURL('image/jpeg', 0.8)); } catch { this.note = 'Some files could not be opened as pictures.'; } URL.revokeObjectURL(u); }
                e.target.value = ''; this.save();
            },
            async picture() {
                const W = 1080, L = 170, P = 14, c = document.createElement('canvas'), g = c.getContext('2d'), F = (s, w = 600) => w + ' ' + s + 'px Poppins, "Noto Nastaliq Urdu", sans-serif';
                if (document.fonts) await Promise.all([document.fonts.load(F(28), 'A'), document.fonts.load(F(28, 700), 'A')]).catch(() => {});
                await Promise.all(this.extra.filter((x) => x.img && !imgs[x.img]).map(async (x) => { const im = new Image(); im.src = x.img; await im.decode().catch(() => {}); imgs[x.img] = im; }));
                // place every tile first, then draw
                let y = 110; const plan = this.rows.map((r) => {
                    let x = L + P, ty = P, line = 0; const t = [];
                    for (const id of r.i) { const o = this.it(id); g.font = F(28); let s = o.t; const pic = o.img ? 130 : 0; const label = (o.e ? o.e + ' ' : '') + s; let w = pic || g.measureText(label).width + 36, fs = 28; while (!pic && w > W - L - 2 * P) { fs--; g.font = F(fs); w = g.measureText(label).width + 36; } const h = pic || 66; if (x + w > W - P && x > L + P) { x = L + P; ty += line + 12; line = 0; } t.push({ id, label, x, y: ty, w, h, fs, img: o.img }); x += w + 12; line = Math.max(line, h); }
                    const h = Math.max(110, ty + line + P), q = { r, t, y, h }; y += h + 6; return q;
                });
                c.width = W; c.height = y + 56; g.fillStyle = '#0b0c0f'; g.fillRect(0, 0, W, c.height); g.textBaseline = 'middle'; g.textAlign = 'center'; g.fillStyle = '#fff'; let ts = 48; do { g.font = F(ts--, 700); } while (g.measureText(this.title).width > W - 60 && ts > 20); g.fillText(this.title, W / 2, 56);
                plan.forEach((q, i) => {
                    g.fillStyle = '#1d2027'; g.fillRect(0, q.y, W, q.h); g.fillStyle = this.colours[i]; g.fillRect(0, q.y, L, q.h); g.fillStyle = lin(g, ['rgba(255,255,255,.5)', 'rgba(255,255,255,0)', 'rgba(0,0,0,.18)'], 0, q.y, L, q.y + q.h); g.fillRect(0, q.y, L, q.h);
                    g.fillStyle = '#16181d'; let s = 60; do { g.font = F(s--, 700); } while (g.measureText(q.r.n).width > L - 20 && s > 14); g.textAlign = 'center'; g.fillText(q.r.n, L / 2, q.y + q.h / 2 + 3);
                    for (const t of q.t) { const Y = q.y + t.y; g.save(); g.shadowColor = 'rgba(0,0,0,.6)'; g.shadowBlur = 10; g.shadowOffsetY = 5; g.fillStyle = lin(g, this.hue(t.id), t.x, Y, t.x + t.w * 0.3, Y + t.h); g.beginPath(); g.roundRect(t.x, Y, t.w, t.h, 14); g.fill(); g.restore(); g.save(); if (t.img) { g.beginPath(); g.roundRect(t.x, Y, t.w, t.h, 14); g.clip(); if (imgs[t.img].width) g.drawImage(imgs[t.img], t.x, Y, t.w, t.h); } else { g.fillStyle = lin(g, ['rgba(255,255,255,.3)', 'rgba(255,255,255,0)'], 0, Y, 0, Y + t.h * 0.5); g.beginPath(); g.roundRect(t.x + 2, Y + 2, t.w - 4, t.h * 0.5, 12); g.fill(); } g.restore(); if (!t.img) { g.font = F(t.fs); g.fillStyle = '#fff'; g.fillText(t.label, t.x + t.w / 2, Y + t.h / 2 + 2); } }
                });
                g.font = F(24, 500); g.textAlign = 'center'; g.fillStyle = 'rgba(255,255,255,.75)'; g.fillText('Make yours: buntyfun.com/fun/tier-list-maker', W / 2, c.height - 28);
                return new Promise((ok) => c.toBlob((b) => ok(new File([b], 'tier-list.jpg', { type: 'image/jpeg' })), 'image/jpeg', 0.92));
            },
            async download() { const f = await this.picture(), a = document.createElement('a'); a.href = URL.createObjectURL(f); a.download = f.name; a.click(); setTimeout(() => URL.revokeObjectURL(a.href), 5000); this.note = 'Saved to your downloads.'; BF.track('fun_tier_download', { list: this.list }); },
            async share() { try { await navigator.share({ files: [await this.picture()] }); BF.track('fun_tier_share', { list: this.list }); } catch (e) { if (e.name !== 'AbortError') this.note = 'Sharing did not work here. Use Save as picture instead.'; } },
            link() { return location.origin + location.pathname + '#' + this.list + '/' + this.rows.map((r) => r.i.filter((x) => typeof x === 'number').join('.')).join('-'); },
            async copyLink() {
                if (!this.rows.some((r) => r.i.some((x) => typeof x === 'number'))) { this.note = 'Rank a few items first.'; return; }
                this.note = await BF.copy(this.link()) ? 'Link copied.' + (this.extra.length ? ' Your own items are in the picture only, not in the link.' : ' Send it and ask if they agree.') : 'Copying did not work here. Save the picture instead.'; BF.track('fun_tier_link', { list: this.list });
            },
        };
    };
</script>
