{{-- Page copy from App\Content\AiToolPages. Sits inside the tool's x-data, so a chip can fill `input`. --}}
<div class="mt-4 flex flex-wrap gap-2">
    @foreach ($page['chips'] as $chip)
        <button type="button" class="rounded-full border border-slate-300 px-3 py-1 text-sm hover:bg-slate-50" @click="input = @js($chip)">{{ $chip }}</button>
    @endforeach
</div>
<section class="mt-10 prose-page">
    @foreach ($page['blocks'] as $block)
        <h2>{{ $block['h'] }}</h2>
        @foreach ($block['p'] ?? [] as $p)
            <p>{{ $p }}</p>
        @endforeach
        @isset($block['lines'])
            <ul class="not-prose mt-3 space-y-2">
                @foreach ($block['lines'] as $line)
                    <li x-data="{ ok: false }" class="flex items-start justify-between gap-3 rounded-lg border border-slate-200 bg-white p-3 text-sm">
                        <span>{{ $line }}</span>
                        <button type="button" class="shrink-0 text-xs font-semibold text-navy-600" @click="navigator.clipboard.writeText(@js($line)); ok = true; setTimeout(() => ok = false, 1500)"><span x-text="ok ? 'Copied!' : 'Copy'">Copy</span></button>
                    </li>
                @endforeach
            </ul>
        @endisset
        @isset($block['table'])
            <div class="not-prose mt-3 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead><tr>@foreach ($block['table']['head'] as $h)<th class="border-b border-slate-300 py-2 px-3 font-semibold">{{ $h }}</th>@endforeach</tr></thead>
                    <tbody>
                        @foreach ($block['table']['rows'] as $row)
                            <tr>@foreach ($row as $cell)<td class="border-b border-slate-200 py-2 px-3 align-top">{{ $cell }}</td>@endforeach</tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endisset
        @isset($block['list'])
            <ul>
                @foreach ($block['list'] as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
        @endisset
    @endforeach
    <h2>Questions</h2>
    @foreach ($page['faq'] as [$q, $a])
        <h3>{{ $q }}</h3>
        <p>{{ $a }}</p>
    @endforeach
    <h2>More like this</h2>
    <ul>
        @foreach ($page['related'] as [$label, $path])
            <li><a href="{{ url($path) }}">{{ $label }}</a></li>
        @endforeach
    </ul>
</section>
