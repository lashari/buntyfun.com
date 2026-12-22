<x-layout title="Fun Things to Do Online: Party Games, Riddles & Makers | BuntyFun"
          description="Bored? Play truth or dare, make a New Year card with your name, spin the wheel, read riddles and jokes, or try the love calculator. Free, no sign-up."
          :breadcrumbs="['Fun' => null]"
          :schema="\App\Support\Schema::itemList('Fun things to do online', collect($pages)->map(fn ($p, $s) => [route('fun.show', $s), $p['name']])->values())">
    <div class="mx-auto max-w-6xl px-4 py-10">
        <h1 class="text-3xl font-bold">Fun things to do when you are bored</h1>
        <p class="mt-3 max-w-3xl leading-relaxed text-slate-700">Party games for a full room, cards and wallpapers with your name on them, and riddles or jokes for five quiet minutes. Everything opens in your browser, free and without an account.</p>
        @foreach ($groups as $key => [$heading, $sub])
            <section class="mt-10" aria-labelledby="g-{{ $key }}">
                <x-section-head id="g-{{ $key }}" :title="$heading" :sub="$sub" />
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
                    @foreach (collect($pages)->where('group', $key) as $slug => $p)
                        @include('fun.partials.tile', ['slug' => $slug, 'p' => $p])
                    @endforeach
                </div>
            </section>
        @endforeach
        <x-explore group="games" title="Free games to play next" />
    </div>
</x-layout>
