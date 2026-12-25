<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1" xmlns:video="http://www.google.com/schemas/sitemap-video/1.1">
@foreach ($urls as $url)
    <url>
        <loc>{{ $url['loc'] }}</loc>
@if (! empty($url['lastmod']))
        <lastmod>{{ $url['lastmod']->toAtomString() }}</lastmod>
@endif
@foreach ($url['images'] ?? [] as $image)
        <image:image><image:loc>{{ $image }}</image:loc></image:image>
@endforeach
@if (! empty($url['video']))
        <video:video>
            <video:thumbnail_loc>{{ $url['video']['thumbnail'] }}</video:thumbnail_loc>
            <video:title>{{ $url['video']['title'] }}</video:title>
            <video:description>{{ $url['video']['description'] }}</video:description>
            <video:player_loc>{{ $url['video']['player'] }}</video:player_loc>
            <video:duration>{{ $url['video']['duration'] }}</video:duration>
            <video:publication_date>{{ $url['video']['date'] }}</video:publication_date>
            <video:family_friendly>yes</video:family_friendly>
        </video:video>
@endif
        <changefreq>{{ $url['changefreq'] }}</changefreq>
    </url>
@endforeach
</urlset>
