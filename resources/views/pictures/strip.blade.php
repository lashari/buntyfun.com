{{-- A few pictures from one set, linking to the full page. $set, $n --}}
@php use App\Content\PictureSets; $all = PictureSets::items($set); $step = max(1, intdiv(count($all), $n)); @endphp
<section class="mt-6" aria-label="{{ PictureSets::SETS[$set]['name'] }}">
    <div class="grid grid-cols-3 gap-2">
        @for ($i = 0; $i < $n; $i++)
            @php($it = $all[$i * $step])
            <a href="{{ route('pictures.show', $set) }}#{{ $it[0] }}"><img src="{{ asset('images/pictures/'.$set.'/s/'.$it[0].'.jpg') }}" alt="{{ PictureSets::alt($set, $it) }}" width="480" height="480" loading="lazy" class="aspect-square w-full rounded-xl object-cover"></a>
        @endfor
    </div>
    <a href="{{ route('pictures.show', $set) }}" class="mt-2 inline-block text-sm font-semibold text-brand-600 hover:text-brand-700">All {{ count($all) }} {{ PictureSets::SETS[$set]['name'] }} →</a>
</section>
