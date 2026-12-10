<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Wallpaper extends Model
{
    use \App\Models\Concerns\HasContentMeta;

    protected $fillable = [
        'title', 'description', 'slug', 'category', 'orientation', 'width', 'height',
        'file_path', 'license', 'attribution', 'source_url', 'status',
        'source_key', 'remote_url', 'download_location', 'attribution_url',
    ];

    public function url(): string
    {
        // Unsplash photos are hotlinked (their API terms), everything else is stored here.
        if ($this->remote_url) {
            return $this->remote_url;
        }

        return Storage::disk('public')->url($this->file_path);
    }

    /** 640 px copy for grids; falls back to the full image until it exists. */
    public function thumbUrl(): string
    {
        return $this->smallCopy(\App\Services\Import\ThumbnailMaker::thumbPath($this));
    }

    /** 1600 px copy for the wallpaper page / share image. */
    public function previewUrl(): string
    {
        return $this->smallCopy(\App\Services\Import\ThumbnailMaker::previewPath($this));
    }

    private function smallCopy(string $path): string
    {
        if ($this->remote_url) {
            return $this->remote_url;
        }

        return Storage::disk('public')->exists($path)
            ? Storage::disk('public')->url($path).'?v='.$this->updated_at?->timestamp
            : $this->url();
    }

    /** A single wallpaper page is worth indexing only with a real caption of this many words. */
    public const MIN_DESCRIPTION_WORDS = 20;

    public function hasUsefulDescription(): bool
    {
        return str_word_count((string) $this->description) >= self::MIN_DESCRIPTION_WORDS;
    }

    /** Approved audit list: page stays for visitors, noindex and out of the sitemap. */
    public function isThinNoindex(): bool
    {
        return in_array($this->slug, \App\Content\ThinPages::WALLPAPER_SLUGS, true)
            || isset(\App\Content\ThinPages::WALLPAPER_REDIRECTS[$this->slug]);
    }

    /** Where the caption came from, for the credit line under it. */
    public function descriptionSource(): ?string
    {
        return match (strtok((string) $this->source_key, ':')) {
            'nasa' => 'NASA Image Library',
            'wikimedia' => 'Wikimedia Commons',
            default => null,
        };
    }

    /** Licence page we can state for sure; null when we only know the licence family, not its version. */
    public function licenseUrl(): ?string
    {
        return match ($this->license) {
            'public_domain' => 'https://creativecommons.org/publicdomain/mark/1.0/',
            'cc0' => 'https://creativecommons.org/publicdomain/zero/1.0/',
            'licensed' => $this->remote_url ? 'https://unsplash.com/license' : null,
            default => null,
        };
    }

    /** ImageObject JSON-LD (Google image licence metadata). Only fields we actually hold. */
    public function schema(): array
    {
        return [array_filter([
            '@context' => 'https://schema.org', '@type' => 'ImageObject',
            'name' => $this->title,
            'contentUrl' => $this->url(),
            'thumbnailUrl' => $this->thumbUrl(),
            'width' => $this->width ?: null, 'height' => $this->height ?: null,
            'description' => $this->hasUsefulDescription() ? \Illuminate\Support\Str::limit($this->description, 300) : null,
            'license' => $this->licenseUrl(),
            'acquireLicensePage' => $this->source_url ?: null,
            'creditText' => $this->attribution ?: null,
        ])];
    }

    public function resolutionLabel(): string
    {
        return "{$this->width}×{$this->height}";
    }
}
