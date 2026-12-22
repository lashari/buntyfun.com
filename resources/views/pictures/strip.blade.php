{{-- A few pictures from one set, linking to the full page. $set, $n, $first (file to show first, optional) --}}
@php use App\Content\PictureSets; $all = PictureSets::items($set); $step = max(1, intdiv(count($all), $n));
    $show = array_map(fn ($i) => $all[$i * $step], range(0, $n - 1));
    if ($top = array_values(array_filter($all, fn ($i) => $i[0] === ($first ?? '')))) { $show = array_slice([...$top, ...array_filter($show, fn ($i) => $i[0] !== $first)], 0, $n); } @endphp
<section class="mt-6" aria-label="{{ PictureSets::SETS[$set]['name'] }}">
    <div class="grid grid-cols-3 gap-2">
        @foreach ($show as $it)
            <a href="{{ route('pictures.show', $set) }}#{{ $it[0] }}"><img src="{{ asset('images/pictures/'.$set.'/s/'.$it[0].'.jpg') }}" alt="{{ PictureSets::alt($set, $it) }}" width="480" height="480" loading="lazy" class="aspect-square w-full rounded-xl object-cover"></a>
        @endforeach
    </div>
    <a href="{{ route('pictures.show', $set) }}" class="mt-2 inline-block text-sm font-semibold text-brand-600 hover:text-brand-700">All {{ count($all) }} {{ PictureSets::SETS[$set]['name'] }} →</a>
</section>
