<?php
if (! defined('APPPATH') && ! defined('BASEPATH')) {
    exit('No direct script access allowed');
}

// City page ka map. city_view.php ye file include karke $mapcontent dikhata hai.
// Kisi shehar ke liye alag map chahiye (jaise office ka exact pin) to neeche elseif (strtolower($cityName) == 'thane') jaisa block jodiye
// aur $mapUrl me Google Maps ka "Embed a map" wala link daaliye.
$mapCity  = ! empty($cityName) ? $cityName : '';
$mapState = ! empty($stateName) ? $stateName : 'Maharashtra';
$mapPlace = $mapCity . ', ' . $mapState;

$mapUrl     = '';
$mapcontent = '';

if (strtolower($mapCity) == '') {
    // khali: map nahi dikhega
    $mapUrl = '';
} elseif (strtolower($mapCity) == 'kopar khairane' && site('mapEmbed') !== '') {
    // Hamara office isi area me hai: Site.php me mapEmbed bhara ho to office ka pin dikhaiye
    $mapUrl = site('mapEmbed');
} else {
    // Baaki sab shehar: shehar ke naam se Google Maps
    $mapUrl = 'https://www.google.com/maps/embed?origin=mfe&pb=!1m3!2m1!1s' . urlencode($mapPlace) . '!6i12';
}

if ($mapUrl !== '') {
    $mapcontent = "
        <div class='section-head'>
            <h2>" . esc($mapCity) . " on the map</h2>
            <p>Our crew comes from Koparkhairane, Navi Mumbai" . (! empty($trip) ? ", about {$trip[0]} km away by road" : '') . ". Send us both addresses and we will plan the route and the timing.</p>
        </div>
        <iframe src='" . esc($mapUrl) . "' title='" . esc($mapCity) . " on Google Maps' class='map' loading='lazy' referrerpolicy='no-referrer-when-downgrade'></iframe>
        <p class='mt-3 mb-0'><a href='https://www.google.com/maps/search/?api=1&amp;query=" . urlencode($mapPlace) . "' target='_blank' rel='noopener'>Open " . esc($mapCity) . " in Google Maps</a></p>
    ";
}
