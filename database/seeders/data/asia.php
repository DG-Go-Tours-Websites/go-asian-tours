<?php

/*
 * Go Asian Tours catalogue skeleton, used by CatalogSeeder: the three tour types (regions of Asia, agreed with the owner
 * 2026-12-07; the source site has no tour-type split), the 19 destinations (countries) and the 8 travel styles.
 * The copy is taken from goasiantours.com: destination text comes from database/seeders/data/source/destinations.json
 * (the source's /destinations/<country>/ pages) and the travel styles are the eight "Unlock the Essence of Asia" cards of
 * the source home page. There are no SAMPLE packages: the 116 real packages come from `php artisan source:import`.
 * Images are seed-image stems (database/seed-images/{stem}.*) or are set by the import.
 */

return [
    // slug => [name, icon, summary, countries (destination slugs), image stem]
    // [CONFIRM: the region summaries; they list the countries only]
    'tour_types' => [
        'east-asia' => ['East Asia', 'temple', 'Japan, China, South Korea, Taiwan, Mongolia and Tibet: imperial capitals, sacred mountains and neon skylines.',
            ['japan', 'china', 'south-korea', 'taiwan', 'mongolia', 'tibet'], 'gat-dest-japan'],
        'southeast-asia' => ['Southeast Asia', 'palm', 'Thailand, Vietnam, Singapore, Malaysia, Indonesia, the Philippines, Laos and Cambodia: golden temples, island escapes and street food.',
            ['thailand', 'vietnam', 'singapore', 'malaysia', 'indonesia', 'philippines', 'laos', 'cambodia'], 'gat-dest-thailand'],
        'south-asia' => ['South Asia & the Himalayas', 'mountain', 'India, Sri Lanka, Nepal, Bhutan and the Maldives: palaces and tiger reserves, Himalayan valleys and overwater villas.',
            ['india', 'sri-lanka', 'nepal', 'bhutan', 'maldives'], 'gat-dest-india'],
    ],

    // the package inclusions most often listed on the source's cards, shown on the tour type pages
    'inclusions' => "Private Transfers\nGuided Tours\nCurated Experiences\nLuxury Stays",

    // destination order (the four menu countries first, then the source's page order). Countries with packages but no page on
    // the source get their name only: [CONFIRM: text and photo for Tibet, Taiwan and South Korea].
    'destinations' => ['japan', 'thailand', 'vietnam', 'singapore', 'malaysia', 'indonesia', 'india', 'sri-lanka', 'nepal', 'maldives',
        'china', 'philippines', 'laos', 'cambodia', 'bhutan', 'mongolia', 'tibet', 'taiwan', 'south-korea'],
    'extra_destinations' => ['tibet' => 'Tibet', 'taiwan' => 'Taiwan', 'south-korea' => 'South Korea'],

    // slug => [name, text (copied from the home page card), source package_category slugs that belong to the style, image stem]
    'styles' => [
        'city-highlights' => ['City Highlights', 'Dive into the pulse of Asia’s most iconic cities—experience vibrant street life, striking architecture, and world-class shopping with curated private tours.',
            ['city-highlights', 'multi-city', 'city-lights', 'shopping', 'shopping-and-lifestyle', 'modern-highlights', 'urban'], 'gat-essence-city'],
        'tropical-luxury' => ['Tropical Luxury', 'Indulge in sun-soaked escapes with premium resorts, private villas, and yacht outings along Asia’s most stunning coastlines.',
            ['tropical-luxury', 'beach', 'seaside', 'sunkissed', 'island-hopping', 'private-villa', 'cruise'], 'gat-essence-tropical'],
        'history-and-traditions' => ['History and Traditions', 'Uncover the legacy of ancient civilisations through sacred temples, heritage sites, and immersive storytelling with local historians.',
            ['history-and-traditions', 'historical', 'historic', 'history', 'heritage', 'heritage-journeys', 'unesco', 'unesco-heritage-sites', 'temples', 'traditional', 'architectural-heritage'], 'gat-essence-history'],
        'wellness-and-relaxation' => ['Wellness and Relaxation', 'Rebalance your mind and body in tranquil sanctuaries—featuring spa rituals, wellness retreats, and soul-soothing landscapes.',
            ['wellness-and-relaxation', 'wellness', 'relaxation', 'spa', 'hot-springs', 'onsen', 'therapeutic', 'serene', 'leisure'], 'gat-essence-wellness'],
        'jungle-encounters' => ['Jungle Encounters', 'Venture into lush jungles and nature reserves—encounter wildlife, waterfalls, and serene mountain lodges in pure comfort.',
            ['jungle-encounters', 'wildlife', 'nature', 'safari', 'jungle', 'adventure'], 'gat-essence-jungle'],
        'culinary-experiences' => ['Culinary Experiences', 'Savour Asia’s diverse flavours through chef-led cooking classes, street food safaris, and exclusive dining experiences.',
            ['culinary-experiences', 'culinary', 'cooking-class', 'food'], 'gat-essence-culinary'],
        'cultural-trails' => ['Cultural Trails', 'Follow ancient paths and living traditions through villages, ceremonies, and local artisan workshops led by cultural experts.',
            ['cultural-trails', 'cultural', 'immersion', 'craftsmanship', 'workshops', 'rituals', 'spiritual', 'sacred-places', 'authentic'], 'gat-essence-cultural'],
        'scenic-village-stays' => ['Scenic Village Stays', 'Stay in handpicked countryside homes and heritage inns surrounded by rice paddies, hills, and heartfelt hospitality.',
            ['scenic-village-stays', 'scenic', 'scenic-tours', 'landscapes', 'village', 'countryside', 'rural'], 'gat-essence-village'],
    ],
];
