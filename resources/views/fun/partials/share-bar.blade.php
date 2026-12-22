<div class="mt-4 flex flex-wrap items-center gap-2 text-sm">
    <a href="https://wa.me/?text={{ rawurlencode($share) }}" target="_blank" rel="noopener" onclick="BF.track('whatsapp', { page_path: location.pathname })" class="rounded-full bg-sea-700 px-4 py-1.5 font-semibold text-white hover:opacity-90">Send this page on WhatsApp</a>
    <x-fav-button :title="$p['name']" :url="route('fun.show', $slug)" type="fun" />
</div>
