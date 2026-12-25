@php $ur = $lang === 'ur'; @endphp
<a href="{{ \App\Content\KidsStories::url($slug, $lang) }}" class="group block overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:border-brand-300 hover:shadow-md">
    <span class="relative block">
        <img src="{{ \App\Content\KidsStories::image($slug, $lang) }}" alt="{{ $s['name'] }}" width="1280" height="720" loading="lazy" class="aspect-video w-full object-cover">
        <span class="absolute rounded text-xs font-semibold text-white" style="right:.5rem;bottom:.5rem;padding:.1rem .4rem;background:rgba(0,0,0,.75);font-family:sans-serif" dir="ltr">{{ \App\Content\KidsStories::clock($s['seconds']) }}</span>
    </span>
    <span class="block p-4">
        <span class="block font-semibold text-navy-700 group-hover:text-brand-600 {{ $ur ? 'font-urdu text-lg leading-loose' : '' }}">{{ $s['name'] }}</span>
        <span class="mt-1 block text-sm text-slate-600 {{ $ur ? 'font-urdu leading-loose' : '' }}">{{ $s['moral'] }}</span>
    </span>
</a>
