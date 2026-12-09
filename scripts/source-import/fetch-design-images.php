<?php

/*
 * Downloads the goasiantours.com design photos used by the home page, menus and tour type / travel style tiles into
 * database/seed-images/{stem}.jpg (JPEG q92; ImageSeeder then stores them as WebP in the media library). These are the
 * company's own photos (owner confirmed the rights, 2026-12-07). Package, destination and post photos are not here:
 * `php artisan source:import` downloads those. Re-running skips files that already exist.
 *
 * Usage: php scripts/source-import/fetch-design-images.php
 */

const SOURCE = 'https://goasiantours.com/wp-content/uploads/';

$stems = [
    // home hero slideshow
    'gat-hero-1' => '2025/07/untitled-design-11-68889f6199f24.webp',
    'gat-hero-2' => '2025/08/untitled-design-2025-07-31t214013569-688b7624d526b.webp',
    'gat-hero-3' => '2025/08/hero-4.webp',
    'gat-hero-4' => '2025/08/hero-3.webp',
    // "Unlock the Essence of Asia" cards = travel styles
    'gat-essence-city' => '2025/07/essence-img1-688386b254769.webp',
    'gat-essence-tropical' => '2025/07/essence-img2-688386b4ad760.webp',
    'gat-essence-history' => '2025/07/essence-img3-688386af8052c.webp',
    'gat-essence-wellness' => '2025/07/essence-img4-688386b24db33.webp',
    'gat-essence-jungle' => '2025/07/essence-img5-688386af61856.webp',
    'gat-essence-culinary' => '2025/07/untitled-design-12-6883894e66f3f.webp',
    'gat-essence-cultural' => '2025/07/untitled-design-16-6883894eb3397.webp',
    'gat-essence-village' => '2025/07/untitled-design-19-688389509cb55.webp',
    // "Explore Asia's Finest Destinations" tiles
    'gat-dest-japan' => '2025/07/untitled-design-6-688058e3c9578.webp',
    'gat-dest-vietnam' => '2025/09/Vietnam.webp',
    'gat-dest-thailand' => '2025/09/Thailand.webp',
    'gat-dest-singapore' => '2025/08/hero-2.webp',
    // the /destinations page tiles (Japan and Singapore reuse the home tiles above)
    'gat-destpage-vietnam' => '2025/07/untitled-design-2025-08-04t183403295-68908ca460e0c.webp',
    'gat-destpage-thailand' => '2025/07/untitled-design-25-6888be6b02b80.webp',
    // bands and sections
    'gat-band-offer' => '2025/07/untitled-design-28-6888c4e247ba1-1.webp',
    'gat-band-reviews' => '2025/07/untitled-design-32-1-6889da3709021.webp',
    'gat-story' => '2025/07/untitled-design-33-6888cbcbb5b3e.webp',
    'gat-about-thumb' => '2025/08/about-us-thumbnail-6892ebd91555e.webp',
    'gat-why-thumb' => '2025/08/why-us-thumbnail-6892ebd91e29d.webp',
    // gallery
    'gat-gallery-1' => '2025/07/kyoto-japan-1-68872200c57a2.webp',
    'gat-gallery-2' => '2025/07/oshino-hakkai-japan-1-6887220343f1a.webp',
    'gat-gallery-3' => '2025/07/wat-mahathat-thailand-1-68872200b0792.webp',
    'gat-gallery-4' => '2025/07/mu-cang-chai-1-68872203362e5.webp',
    // mega menu cards
    'gat-menu-japan' => '2025/07/japan-menu-68876fafc86be.webp',
    'gat-menu-thailand' => '2025/07/thailand-menu-68876fafc06cb.webp',
    'gat-menu-vietnam' => '2025/07/vietnam-menu-68876fb0c6032.webp',
    'gat-menu-singapore' => '2025/07/singapore-menu-68876fb0d5076.webp',
];

$dir = dirname(__DIR__, 2).'/database/seed-images';
$ctx = stream_context_create(['http' => ['header' => "User-Agent: Mozilla/5.0 (content import)\r\n", 'timeout' => 90]]);
foreach ($stems as $stem => $rel) {
    $out = "$dir/$stem.jpg";
    if (is_file($out)) {
        continue;
    }
    $bytes = @file_get_contents(SOURCE.$rel, false, $ctx);
    $img = $bytes ? @imagecreatefromstring($bytes) : false;
    if (! $img) {
        fwrite(STDERR, "FAILED $stem ($rel)\n");

        continue;
    }
    // flatten transparency onto white
    $w = imagesx($img);
    $h = imagesy($img);
    $flat = imagecreatetruecolor($w, $h);
    imagefill($flat, 0, 0, imagecolorallocate($flat, 255, 255, 255));
    imagecopy($flat, $img, 0, 0, 0, 0, $w, $h);
    imagejpeg($flat, $out, 92);
    echo "$stem {$w}x{$h}\n";
}
