<a href="{{ route('fun.show', $slug) }}" class="group flex flex-col items-start gap-3 sm:flex-row rounded-2xl border border-slate-200 bg-white p-4 transition hover:-translate-y-0.5 hover:border-brand-300 hover:shadow-md">
    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-2xl" aria-hidden="true">{{ $p['emoji'] }}</span>
    <span class="min-w-0"><span class="block font-semibold leading-snug text-navy-700 group-hover:text-brand-600">{{ $p['name'] }}</span><span class="mt-0.5 block text-xs text-slate-500">{{ $p['sub'] }}</span></span>
</a>
