<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * 12-10-2026 wallpaper audit (approved): plain-English titles instead of camera file names / non-English
 * titles. Slugs (URLs) stay the same. Titles taken from each image's own source caption.
 */
return new class extends Migration
{
    public const TITLES = [
        'blue-mountains-national-park-au-three-sisters-2019-gy7jnp' => 'Three Sisters, Blue Mountains National Park, Australia',
        'klonglan-waterfall-03-yrokdy' => 'Khlong Lan Waterfall in Autumn Colours, Thailand (Edited)',
        'kursunlu-selalesi-tabiat-parki-ve-etrafindaki-yasli-agaclar-xjy145' => 'Kurşunlu Waterfall Nature Park and Old Trees, Antalya',
        'kursunlu-selalesi-selalesi-bolgesi-manzara-fotografi-a-bffh7l' => 'Tree by Kurşunlu Waterfall, Antalya, Turkey',
        'beech-forest-au-great-otway-national-park-beauchamp-fall-w1liqp' => 'Beauchamp Falls, Great Otway National Park, Australia',
        'fanal-madeira-portugal-lorbeerwald-2025-1532-x8faeo' => 'Laurel Forest at Fanal, Madeira',
        'fanal-madeira-portugal-lorbeerwald-2025-1546-hybhz2' => 'Laurel Trees at Fanal, Madeira – View 2',
        'seagulloverwave-neuxjl' => 'Seagull Over a Wave, Sunset Beach, North Carolina',
        'adenium-obesum-flower-side-macro-mar22-d72-23052-58-zs-p-ocjkgy' => 'Desert Rose (Adenium) Flower Close-Up',
        'tulip-tulipa-clusiana-lady-jane-rock-ledge-flower-edit-200-1mqzyr' => '\'Lady Jane\' Tulip Flower Close-Up',
        'adenium-obesum-flower-buds-side-macro-jul22-d72-24337-434-zs-itwmjf' => 'Desert Rose (Adenium) Flower and Buds Close-Up',
        '006-dune-45-in-sossusvlei-at-sunrise-photo-by-giles-laurent-6jfwop' => 'Dune 45 at Sunrise, Sossusvlei, Namibia',
        'gurudongmar-lake-sikkim-india-edit-jv8mdq' => 'Gurudongmar Lake, Sikkim, India',
        'new-york-midtown-skyline-at-night-jan-2006-edit1-kowajo' => 'New York Midtown Skyline at Night',
        'lower-manhattan-from-jersey-city-september-2020-panorama-9bpno5' => 'Tribute in Light over Lower Manhattan, New York',
        'charadrius-melodus-004-2mlvsp' => 'Piping Plover on Sauble Beach, Canada',
        'ngc-7293-the-helix-nebula-osfns4' => 'Helix Nebula (NGC 7293) in Ultraviolet Light',
        'view-of-skylab-space-station-cluster-in-earth-orbit-from-csm-b2lxe2' => 'Skylab Space Station Above Earth, 1974',
        'view-of-skylab-space-station-cluster-in-earth-orbit-from-csm-zko1un' => 'Skylab Space Station in Orbit, Final Fly-Around 1974',
        'earth-observation-nexfcx' => 'Storm Clouds Lit by the Sun, Seen from the Space Station',
        'airliners-nairobi-2025-02-jquf0j' => 'Airliners at Nairobi Airport, Kenya',
        'airliners-darwin-2023-01-rzx7oj' => 'Airliners Lined Up at Darwin Airport, Australia',
        'u-s-marine-corps-f-a-18c-fighter-jets-take-flight-in-exercis-khxuyy' => 'F/A-18C Hornet Fighter Jet, Exercise Cope Thunder',
        'national-capitol-and-classic-cars-in-havana-cuba-225-031-061-2cbrle' => 'Classic Cars at the Capitol, Havana, Cuba',
        'vrb-h-1-2-bei-freibergen-ygsggw' => 'Vertical-Boiler Steam Locomotive on Mount Rigi, Switzerland',
        'mikado-141r1244-bad-zurzach-dgmbe2' => 'Mikado Steam Locomotive at Bad Zurzach, Switzerland',
        'amur-tiger-panthera-tigris-altaica-eye-2112px-edit-ozmpuh' => 'Amur Tiger Eye Close-Up',
        'horses-grazing-at-trunkol-meadow-jammu-and-kashmir-india-klsk1g' => 'Horses Grazing at Trunkol Meadow, Kashmir',
        'rotkehlchenportrait-aus-ca-1-meter-entfernung-x5hvju' => 'European Robin Portrait',
        'fighting-white-tailed-eagles-haliaeetus-albicilla-2-hx5cjo' => 'Fighting White-Tailed Eagles, Poland',
        'peafowl-imirzeli-01-d3t00q' => 'Peacock Carving on a Byzantine Church Gate, Turkey',
        'rubus-ulmifolius-flowers-and-buds-vias-herault-01-2ucg62' => 'Blackberry Flowers and Buds (Rubus ulmifolius)',
    ];

    public function up(): void
    {
        foreach (self::TITLES as $slug => $title) {
            DB::table('wallpapers')->where('slug', $slug)->update(['title' => $title, 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        // Old titles are in the 12-10-2026 audit CSV; not restored automatically.
    }
};
