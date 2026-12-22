@php $reveal = $p['reveal'] ?? null; $n = collect($p['data'])->sum(fn ($s) => count($s[2])); @endphp
<nav class="mt-6 flex flex-wrap gap-2" aria-label="Jump to">
    @foreach ($p['data'] as $key => $s)
        <a href="#{{ $key }}" class="rounded-full border border-slate-200 bg-white px-3 py-1.5 text-sm hover:border-brand-300">{{ $s[0] }}</a>
    @endforeach
</nav>
<div x-data="{ copied: null, copy(id, t) { navigator.clipboard.writeText(t); this.copied = id; BF.track('copy_text', { page_path: location.pathname }); setTimeout(() => this.copied = null, 1800); } }">
    <p class="mt-4 text-sm text-slate-500">{{ $n }} to choose from. Copy one or send it on WhatsApp.</p>
    @foreach ($p['data'] as $key => [$heading, $intro, $items])
        <section class="mt-10 scroll-mt-20" id="{{ $key }}">
            <h2 class="text-xl font-bold">{{ $heading }}</h2>
            @if ($intro)<p class="mt-1 text-sm text-slate-600">{{ $intro }}</p>@endif
            <ul class="mt-4 space-y-3">
                @foreach ($items as $i => $item)
                    @php
                        [$front, $answer] = is_array($item) ? $item : [$item, null];
                        $ur = (bool) preg_match('/\p{Arabic}/u', $front);
                        $aUr = $answer && preg_match('/\p{Arabic}/u', $answer);
                        $id = $key.'-'.$i;
                        // Riddles are sent without the answer (that is the game); jokes go out complete.
                        $send = in_array($slug, ['riddles', 'urdu-paheliyan'], true) ? $front.' 🤔 '.route('fun.show', $slug).'#'.$key : ($answer ? $front."\n".$answer : $front);
                    @endphp
                    <li class="rounded-xl border border-slate-200 bg-white p-4 sm:p-5">
                        <p class="{{ $ur ? 'font-urdu text-lg leading-loose' : 'leading-relaxed' }} text-slate-800" @if ($ur) dir="rtl" lang="ur" @endif>{{ $front }}</p>
                        @if ($answer)
                            <details class="mt-2"><summary class="inline-block cursor-pointer rounded-full bg-brand-50 px-3 py-1 text-sm font-semibold text-brand-700 {{ $aUr ? 'font-urdu' : '' }}">{{ $reveal }}</summary><p class="mt-2 font-semibold text-navy-700 {{ $aUr ? 'font-urdu leading-loose' : '' }}" @if ($aUr) dir="rtl" lang="ur" @endif>{{ $answer }}</p></details>
                        @endif
                        <div class="mt-3 flex flex-wrap items-center gap-2 text-sm">
                            <button type="button" class="rounded-full border border-slate-300 px-3 py-1 hover:bg-slate-50" @click="copy('{{ $id }}', {{ Js::from($answer ? $front."\n".$answer : $front) }})" x-text="copied === '{{ $id }}' ? 'Copied!' : 'Copy'">Copy</button>
                            <a href="https://wa.me/?text={{ rawurlencode($send) }}" target="_blank" rel="noopener" class="rounded-full border border-slate-300 px-3 py-1 hover:bg-slate-50">WhatsApp</a>
                            @if (! empty($p['speak']))<x-speak :text="$front" lang="en" />@endif
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>
    @endforeach
</div>
