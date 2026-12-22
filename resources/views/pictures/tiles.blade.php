@php use App\Content\PictureSets; @endphp
<div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
    @foreach (PictureSets::SETS as $slug => $s)
        @php($cover = PictureSets::items($slug)[$slug === 'new-year-images' ? 14 : 1])
        <a href="{{ route('pictures.show', $slug) }}" class="block overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:shadow-md">
            <img src="{{ asset('images/pictures/'.$slug.'/s/'.$cover[0].'.jpg') }}" alt="{{ PictureSets::alt($slug, $cover) }}" width="480" height="480" loading="lazy" class="aspect-square w-full object-cover">
            <span class="block p-3"><span class="block font-semibold">{{ $s['emoji'] }} {{ $s['name'] }}</span><span class="block text-sm text-slate-600">{{ $s['sub'] }}</span></span>
        </a>
    @endforeach
</div>
