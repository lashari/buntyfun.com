<x-layout :title="$info['title']" :description="$info['description']" :breadcrumbs="['Games' => route('games.index'), $info['label'] => null]"
          :schema="\App\Support\Schema::itemList($info['h1'], $games->map(fn ($g) => [route('games.show', $g), $g->title]))">
    <div class="mx-auto max-w-6xl px-4 py-10">
        <h1 class="text-3xl font-bold">{{ $info['h1'] }}</h1>
        @foreach ($info['intro'] as $p)
            <p class="mt-3 max-w-3xl leading-relaxed text-slate-700">{{ $p }}</p>
        @endforeach
        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($games as $game)
                <a href="{{ route('games.show', $game) }}" class="group overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    @if ($thumb = \App\Content\OssGames::thumb($game->slug))
                        <img src="{{ $thumb }}" alt="{{ $game->title }} game preview" width="400" height="250" loading="lazy" class="aspect-[8/5] w-full object-cover transition group-hover:scale-[1.02]">
                    @endif
                    <div class="p-5">
                        <h2 class="font-semibold">{{ $game->title }}</h2>
                        <p class="mt-1 text-sm text-slate-600">{{ $info['notes'][$game->slug] }}</p>
                    </div>
                </a>
            @endforeach
        </div>
        @if (! empty($info['more']))
            <section class="mt-12">
                <h2 class="text-lg font-bold">More daily word games in English and Urdu</h2>
                <ul class="mt-3 flex flex-wrap gap-2 text-sm">
                    @foreach ($info['more'] as $slug)
                        <li><a href="{{ url('/fun/'.$slug) }}" class="rounded-full border border-slate-300 bg-white px-3 py-1 text-slate-700 hover:bg-slate-50">{{ Str::headline($slug) }}</a></li>
                    @endforeach
                </ul>
            </section>
        @endif
        <p class="mt-10 text-sm"><a href="{{ route('games.index') }}" class="text-brand-700 hover:underline">All free games</a>@foreach (\App\Content\GameGroups::ALL as $key => $other)@if ($key !== $group) · <a href="{{ route('games.group', $key) }}" class="text-brand-700 hover:underline">{{ $other['label'] }}</a>@endif @endforeach</p>
    </div>
</x-layout>
