@php
    use App\Content\PictureSets;
    $flat = $groups->flatten(1);
    $schema = [['@context' => 'https://schema.org', '@type' => 'ImageGallery', 'name' => $s['h1'], 'url' => route('pictures.show', $set),
        'image' => $flat->map(fn ($i) => ['@type' => 'ImageObject', 'contentUrl' => asset(PictureSets::file($set, $i[0])), 'name' => PictureSets::alt($set, $i),
            'creator' => ['@type' => 'Organization', 'name' => 'BuntyFun'], 'creditText' => 'BuntyFun', 'copyrightNotice' => 'BuntyFun', 'license' => route('pages.terms'), 'acquireLicensePage' => route('pages.contact')])->all()]];
@endphp
<x-layout :title="$s['title']" :description="$s['description']" :schema="$schema" :urdu-font="true"
          :og-image="asset(PictureSets::file($set, $flat[$set === 'new-year-images' ? 14 : 0][0]))"
          :breadcrumbs="['Pictures' => route('pictures.index'), $s['name'] => null]">
    <div class="mx-auto max-w-5xl px-4 py-8" x-data="funPics({{ Js::from(['set' => $set]) }})">
        <h1 class="text-3xl font-bold">{{ $s['h1'] }}</h1>
        <p class="mt-3 max-w-3xl leading-relaxed text-slate-700">{{ $s['intro'] }}</p>
        <nav class="mt-5 flex flex-wrap gap-2" aria-label="Jump to">
            @foreach ($groups as $g => $items)
                <a href="#g-{{ $g }}" class="rounded-full border border-slate-200 bg-white px-3 py-1 text-sm hover:border-brand-300">{{ $s['groups'][$g] }}</a>
            @endforeach
        </nav>
        @foreach ($groups as $g => $items)
            <section class="mt-8" id="g-{{ $g }}">
                <h2 class="text-xl font-bold">{{ $s['groups'][$g] }}</h2>
                <div class="mt-4 grid grid-cols-2 gap-3 lg:grid-cols-3">
                    @foreach ($items as $i)
                        @php($src = asset(PictureSets::file($set, $i[0])))
                        <figure id="{{ $i[0] }}" class="flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                            <a href="{{ $src }}" @click.prevent="open(@js($i[0]), $el.href, $el.firstElementChild.alt)"><img src="{{ $src }}" srcset="{{ asset('images/pictures/'.$set.'/s/'.$i[0].'.jpg') }} 480w, {{ $src }} 1080w" sizes="(min-width:1024px) 330px, 46vw" alt="{{ PictureSets::alt($set, $i) }}" width="1080" height="1080" @if (! ($loop->first && $loop->parent->first)) loading="lazy" @endif class="aspect-square w-full"></a>
                            <figcaption class="flex-1 px-3 pt-3 text-sm text-slate-700 {{ $i[2] === 'ur' ? 'font-urdu leading-loose' : '' }}" @if ($i[2] === 'ur') dir="rtl" lang="ur" @endif>{{ $i[2] === 'ar' ? $i[5] : $i[4] }}@if ($i[2] === 'en' && isset($i[5]))<span class="mt-1 block text-xs text-slate-500">{{ $i[5] }}</span>@endif</figcaption>
                            <div class="flex flex-wrap gap-2 p-3 text-sm font-semibold">
                                <a href="{{ ($s['hd'] ?? false) || $i[1] === 'trend' ? asset('images/pictures/'.$set.'/l/'.$i[0].'.jpg') : $src }}" download="buntyfun-{{ $i[0] }}.jpg" @click="BF.track('picture_download', { picture: @js($set.'/'.$i[0]) })" class="rounded-full bg-brand-600 px-3 py-1.5 text-white hover:bg-brand-700">Download</a>
                                <button type="button" @click="open(@js($i[0]), @js($src), $el.closest('figure').querySelector('img').alt)" class="rounded-full border border-slate-300 px-3 py-1.5 hover:bg-slate-50">Add name</button>
                            </div>
                        </figure>
                    @endforeach
                </div>
            </section>
        @endforeach

        @isset($s['page']) @include($s['page'], ['items' => $flat]) @endisset

        <section class="mt-12 max-w-3xl rounded-xl bg-brand-50 p-6 prose-page">
            <h2 class="!mt-0">Tips</h2>
            <ul>@foreach ($s['tips'] as $tip)<li>{{ $tip }}</li>@endforeach</ul>
        </section>
        <section class="mt-10">
            <h2 class="text-lg font-bold">Good next</h2>
            <x-link-chips class="mt-3" :links="array_map(fn ($l) => [url($l[1]), $l[0]], $s['links'])" />
        </section>
        <section class="mt-10">
            <h2 class="mb-3 text-lg font-bold">More pictures</h2>
            <x-link-chips :links="collect(PictureSets::SETS)->except($set)->map(fn ($x, $k) => [route('pictures.show', $k), $x['name']])->values()->all()" />
        </section>

        <dialog x-ref="d" @click.self="$refs.d.close()" class="m-auto w-full max-w-md rounded-2xl bg-white p-4" aria-label="Add your name to the picture">
            <canvas x-ref="c" width="1080" height="1080" class="mx-auto max-w-full rounded-xl" style="max-height:52vh" role="img" :aria-label="alt"></canvas>
            <label class="mt-3 block text-sm font-medium">Your name (optional)<input x-model="name" @input="draw()" maxlength="40" placeholder="e.g. Ayesha and family" class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-base"></label>
            <div class="mt-3 flex gap-2 text-sm">
                <button type="button" @click="tall = false; draw()" :aria-pressed="!tall" :class="tall ? 'border-slate-300' : 'border-brand-500 ring-2 ring-brand-200'" class="flex-1 rounded-xl border bg-white px-3 py-2">For chats</button>
                <button type="button" @click="tall = true; draw()" :aria-pressed="tall" :class="tall ? 'border-brand-500 ring-2 ring-brand-200' : 'border-slate-300'" class="flex-1 rounded-xl border bg-white px-3 py-2">For status</button>
            </div>
            <div class="mt-3 flex flex-wrap gap-2 font-semibold">
                <button type="button" @click="save()" class="rounded-full bg-brand-600 px-5 py-2.5 text-white hover:bg-brand-700">Download</button>
                <button type="button" @click="share()" class="rounded-full bg-sea-700 px-5 py-2.5 text-white">WhatsApp</button>
                <button type="button" @click="$refs.d.close()" class="rounded-full border border-slate-300 px-5 py-2.5 hover:bg-slate-50">Close</button>
            </div>
            <p class="mt-2 text-sm text-slate-600" role="status" x-text="note"></p>
        </dialog>
    </div>
    <script>
        window.funPics = (cfg) => ({
            id: '', alt: '', name: '', tall: false, note: '', img: null,
            open(id, src, alt) {
                this.id = id; this.alt = alt; this.note = ''; this.img = null; this.$refs.d.showModal();
                const im = new Image(); im.onload = () => { if (this.id === id) { this.img = im; this.draw(); } }; im.src = src;
                if (document.fonts) Promise.all([document.fonts.load('700 60px Poppins', 'A'), document.fonts.load('60px "Noto Nastaliq Urdu"', 'نیا')]).then(() => this.draw()).catch(() => {});
            },
            // The design itself is never covered: the name goes on a band under it (chats) or in the space below it (status).
            draw() {
                if (!this.img) return;
                const c = this.$refs.c, g = c.getContext('2d'), n = this.name.trim(), H = this.tall ? 1920 : n ? 1230 : 1080, top = this.tall ? 400 : 0;
                c.width = 1080; c.height = H;
                g.drawImage(this.img, 0, 0, 1, 1); const px = (x, y) => { g.drawImage(this.img, x, y, 24, 24, 0, 0, 1, 1); return g.getImageData(0, 0, 1, 1).data; };
                const a = px(8, 8), b = px(8, 1048), rgb = (p, k) => 'rgb(' + [0, 1, 2].map((i) => Math.round(p[i] * k)).join() + ')';
                const bg = g.createLinearGradient(0, 0, 0, H); if (this.tall) { bg.addColorStop(0, rgb(a, 0.9)); bg.addColorStop(1, rgb(b, 0.8)); } g.fillStyle = this.tall ? bg : rgb(b, 0.82); g.fillRect(0, 0, 1080, H);
                g.drawImage(this.img, 0, top, 1080, 1080);
                if (n) {
                    const k = this.tall ? 0.8 : 0.82, lum = (b[0] * 0.3 + b[1] * 0.59 + b[2] * 0.11) * k, ur = /[\u0600-\u06FF]/.test(n); let s = ur ? 58 : 66;
                    const f = () => { g.font = ur ? s + 'px "Noto Nastaliq Urdu", serif' : '700 ' + s + 'px Poppins, sans-serif'; }; f(); while (g.measureText(n).width > 980 && s > 24) { s -= 3; f(); }
                    g.fillStyle = lum > 140 ? '#1c1917' : '#ffffff'; g.textAlign = 'center'; g.textBaseline = 'middle'; g.direction = ur ? 'rtl' : 'ltr'; g.fillText(n, 540, this.tall ? 1610 : 1156);
                }
            },
            file() { return new Promise((ok) => this.$refs.c.toBlob((b) => ok(new File([b], 'buntyfun-' + this.id + '.jpg', { type: 'image/jpeg' })), 'image/jpeg', 0.92)); },
            async save() { const f = await this.file(), a = document.createElement('a'); a.href = URL.createObjectURL(f); a.download = f.name; a.click(); setTimeout(() => URL.revokeObjectURL(a.href), 5000); this.note = 'Saved to your downloads.'; BF.track('picture_name_download', { picture: cfg.set + '/' + this.id }); },
            async share() {
                const link = location.origin + location.pathname + '#' + this.id, f = await this.file(); BF.track('picture_share', { picture: cfg.set + '/' + this.id });
                if (navigator.canShare && navigator.canShare({ files: [f] })) { try { await navigator.share({ files: [f] }); } catch (e) { if (e.name !== 'AbortError') this.note = 'Sharing did not work here. Use Download instead.'; } return; }
                this.note = 'Download the picture and attach it in WhatsApp. This button sends the link.'; window.open('https://wa.me/?text=' + encodeURIComponent(this.alt + ' ' + link), '_blank', 'noopener');
            },
        });
    </script>
</x-layout>
