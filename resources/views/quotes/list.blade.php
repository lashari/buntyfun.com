<x-layout :title="$heading.($quotes->currentPage() > 1 ? ' — Page '.$quotes->currentPage() : '').' — '.$quotes->total().' Quotes to Copy and Share | BuntyFun'"
          :description="Str::limit($intro, 150)" :noindex="$noindex"
          :breadcrumbs="['Quotes' => route('quotes.index'), $heading => null]">
    <div class="mx-auto max-w-6xl px-4 py-10">
        <h1 class="text-3xl font-bold">{{ $heading }}</h1>
        @if ($bio ?? null)
            @if ($bio[0])<p class="mt-1 text-sm text-slate-500">{{ $bio[0] }}</p>@endif
            <p class="mt-3 max-w-3xl leading-relaxed text-slate-700">{{ $bio[1] }}</p>
            <p class="mt-3 max-w-3xl leading-relaxed text-slate-700">{{ $bio[2] }}</p>
        @else
            <p class="mt-3 max-w-3xl leading-relaxed text-slate-700">{{ $intro }}</p>
        @endif
        @if (($checked ?? null) && array_sum($checked))
            <p class="mt-3 max-w-3xl text-sm text-slate-600">Of the {{ $quotes->total() }} quotes here, {{ $checked['sourced'] }} {{ $checked['sourced'] === 1 ? 'has' : 'have' }} a source we could find (shown first){{ $checked['wrong'] ? ', and '.$checked['wrong'].' '.($checked['wrong'] === 1 ? 'is' : 'are').' probably by someone else' : '' }}. The rest have no source noted yet. <a href="{{ route('quotes.wrong') }}" class="underline">How we check</a></p>
        @endif
        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($quotes as $quote) @include('quotes.partials.card') @endforeach
        </div>
        <div class="mt-8">{{ $quotes->links() }}</div>
        @if ($more ?? null)
            <section class="prose-page mt-10 max-w-3xl">
                <h2>How to use {{ strtolower($heading) }}</h2>
                @foreach ($more as $p) <p>{{ $p }}</p> @endforeach
            </section>
        @endif
        @if ($people ?? null)
            <h2 class="mt-12 text-xl font-bold">{{ $kind === 'author' ? 'Other people to read' : 'Authors on this topic' }}</h2>
            <ul class="mt-4 flex flex-wrap gap-2 text-sm">
                @foreach ($people as $slug => $person)
                    <li><a href="{{ route('quotes.author', $slug) }}" class="block rounded-lg bg-slate-100 px-3 py-1.5 hover:bg-brand-50">{{ $person }} quotes</a></li>
                @endforeach
            </ul>
        @endif
        <h2 class="mt-12 text-xl font-bold">More quote topics</h2>
        @include('quotes.partials.topics')
        <p class="mt-8 text-sm text-slate-500"><a href="{{ route('daily') }}" class="underline">Quote of the day</a> · <a href="{{ route('quotes.index') }}" class="underline">Search all quotes</a> · <a href="{{ route('quotes.wrong') }}" class="underline">Who really said it?</a> · <a href="{{ route('pictures.show', 'quaid-e-azam-quotes') }}" class="underline">Quaid-e-Azam quotes</a></p>
    </div>
</x-layout>
