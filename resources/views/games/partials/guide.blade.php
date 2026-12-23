@php $guide = \App\Content\GameGuides::for($game->slug); @endphp
<x-fav-button class="mt-8 flex justify-center" :title="$game->title" :url="route('games.show', $game)" type="game" />
@if ($guide)
    <section class="mx-auto mt-12 max-w-2xl px-4 text-left prose-page">
        <h2>How to play {{ $game->title }}</h2>
        <ol>
            @foreach ($guide['how'] as $step)
                <li>{{ $step }}</li>
            @endforeach
        </ol>
        @if (! empty($guide['scoring']))
            <h2>Scoring</h2>
            <p>{{ $guide['scoring'] }}</p>
        @endif
        <h2>Tips</h2>
        <ul>
            @foreach ($guide['tips'] as $tip)
                <li>{{ $tip }}</li>
            @endforeach
        </ul>
        <p class="text-sm text-slate-500">Runs in your browser on phones, tablets and computers. Nothing to install and no sign-up.</p>
    </section>
@endif
@if ($questions = \App\Content\GameGroups::questions($game->slug))
    <section class="mx-auto mt-12 max-w-2xl px-4 text-left prose-page">
        <h2>Questions about {{ $game->title }}</h2>
        @foreach ($questions as $question => $answer)
            <h3>{{ $question }}</h3>
            <p>{{ $answer }}</p>
        @endforeach
    </section>
@endif
{{-- A few related games only. The full list lives on /games: repeating it on every game page made all the pages read alike (12-23-2026). --}}
@php $related = \App\Content\GameGroups::related($game); $inGroups = \App\Content\GameGroups::of($game->slug); @endphp
@if ($related->isNotEmpty())
    <section class="mx-auto mt-12 max-w-2xl px-4 text-left prose-page">
        <h2>More games like this</h2>
        <ul>
            @foreach ($related as $o)
                <li><a href="{{ route('games.show', $o) }}">{{ $o->title }}</a>@if ($g = \App\Content\GameGuides::for($o->slug)) — {{ $g['summary'] }}@endif</li>
            @endforeach
        </ul>
        <p>@foreach ($inGroups as $key => $label)<a href="{{ route('games.group', $key) }}">{{ $label }}</a> · @endforeach<a href="{{ route('games.index') }}">All free games</a></p>
    </section>
@endif
<script type="application/ld+json">{!! json_encode(\App\Support\Schema::game($game), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
