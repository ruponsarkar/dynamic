<?php

/*
| Identity of the publisher this site is branded for. Public pages read every
| brand name and contact detail from here. Contact entries left empty are hidden.
*/
return [
    'name' => env('BRAND_NAME', 'DAM Publisher'),
    'full_name' => env('BRAND_FULL_NAME', 'Discovery Academic Matrix Publisher'),
    'short_full_name' => env('BRAND_SHORT_FULL_NAME', 'Discovery Academic Matrix'),
    'descriptor' => env('BRAND_DESCRIPTOR', 'International Academic & Research Publishing'),
    'tagline' => env('BRAND_TAGLINE', 'Connecting Knowledge, Discovering Excellence'),
    'theme_color' => '#2c0818',

    /*
    | The logo and journal covers come from the admin panel. Files listed here belong to
    | the previous brand, so a built-in design stands in until a new one is uploaded.
    */
    'retired_logos' => ['1793898811.jpg'],
    'retired_covers' => ['1793875637.jpg', '1793875751.jpg', '1793875782.jpg', '1793875847.jpg'],

    // Removed from the start of a journal's name on built-in covers.
    'cover_drop_prefix' => 'Corpus Scientific ',

    'email' => env('BRAND_EMAIL'),
    'phone' => env('BRAND_PHONE', '+91 7002756501'),
    'address' => env('BRAND_ADDRESS', 'Pub Rowarpar, Hojai, Assam, India'),
    'facebook' => env('BRAND_FACEBOOK_URL'),
    'instagram' => env('BRAND_INSTAGRAM_URL'),
];
