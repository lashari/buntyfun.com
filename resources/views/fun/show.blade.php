@php
    $wide = $p['type'] === 'tool';
    $share = $p['h1'].' '.route('fun.show', $slug);
@endphp
<x-layout :title="$p['title']" :description="$p['description']" :meta="$meta" 
          :urdu-font="($p['urdu'] ?? false) || $slug === 'jumma-mubarak-messages' || ($p['partial'] ?? '') === 'card'"
          :breadcrumbs="['Fun' => route('fun.index'), $p['name'] => null]">
    <div class="mx-auto {{ $wide ? 'max-w-5xl' : 'max-w-3xl' }} px-4 py-8">
        <h1 class="text-3xl font-bold">{{ $p['h1'] }}</h1>
        <p class="mt-3 max-w-3xl leading-relaxed text-slate-700">{{ $p['intro'] }}</p>
        @if ($p['group'] !== 'daily')
            @include('fun.partials.share-bar')
        @endif

        @isset($p['top'])
            @include('fun.tools.'.$p['top'], ['cfg' => $p['config'] ?? []])
        @endisset

        @isset($p['pics'])
            @include('pictures.strip', ['set' => $p['pics'], 'n' => 6])
        @endisset

        @if ($p['type'] === 'tool')
            @include('fun.tools.'.$p['partial'], ['cfg' => $p['config'] ?? []])
        @elseif ($p['type'] === 'list')
            @include('fun.partials.list')
        @else
            @include('fun.partials.deck')
        @endif

        @if ($p['group'] === 'daily') {{-- the game itself comes first on a phone --}}
            <div class="mt-8 flex justify-center">@include('fun.partials.share-bar')</div>
        @endif

        <section class="mt-12 max-w-3xl rounded-xl bg-brand-50 p-6 prose-page">
            <h2 class="!mt-0">Tips</h2>
            <ul>@foreach ($p['tips'] as $tip)<li>{{ $tip }}</li>@endforeach</ul>
        </section>
        <section class="mt-10">
            <h2 class="text-lg font-bold">Good next</h2>
            <x-link-chips class="mt-3" :links="array_map(fn ($l) => [url($l[1]), $l[0]], $p['links'])" />
        </section>
        <section class="mt-10">
            <h2 class="text-lg font-bold">More fun</h2>
            <div class="mt-3 grid grid-cols-2 gap-3 {{ $wide ? 'lg:grid-cols-4' : '' }}">
                @foreach ($related as $s => $r)
                    @include('fun.partials.tile', ['slug' => $s, 'p' => $r])
                @endforeach
            </div>
            <a href="{{ route('fun.index') }}" class="mt-4 inline-block text-sm font-semibold text-brand-600 hover:text-brand-700">All fun pages →</a>
        </section>
    </div>
</x-layout>
