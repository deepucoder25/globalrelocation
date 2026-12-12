<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->match(['GET', 'HEAD'], '/', '\Modules\Home\Controllers\Home::index');

// Services
$routes->match(['GET', 'HEAD'], 'services', '\Modules\Services\Controllers\Services::index');
$routes->match(['GET', 'HEAD'], 'home-shifting', '\Modules\Services\Controllers\Services::homeShifting');
$routes->match(['GET', 'HEAD'], 'intercity-shifting', '\Modules\Services\Controllers\Services::intercityShifting');
$routes->match(['GET', 'HEAD'], 'office-relocation', '\Modules\Services\Controllers\Services::officeRelocation');
$routes->match(['GET', 'HEAD'], 'car-transport', '\Modules\Services\Controllers\Services::carTransport');
$routes->match(['GET', 'HEAD'], 'bike-transport', '\Modules\Services\Controllers\Services::bikeTransport');
$routes->match(['GET', 'HEAD'], 'packing-unpacking', '\Modules\Services\Controllers\Services::packingUnpacking');
$routes->match(['GET', 'HEAD'], 'loading-unloading', '\Modules\Services\Controllers\Services::loadingUnloading');
$routes->match(['GET', 'HEAD'], 'goods-transport', '\Modules\Services\Controllers\Services::goodsTransport');
$routes->match(['GET', 'HEAD'], 'full-truck-load', '\Modules\Services\Controllers\Services::fullTruckLoad');
$routes->match(['GET', 'HEAD'], 'part-load', '\Modules\Services\Controllers\Services::partLoad');
$routes->match(['GET', 'HEAD'], 'business-logistics', '\Modules\Services\Controllers\Services::businessLogistics');
$routes->match(['GET', 'HEAD'], 'storage', '\Modules\Services\Controllers\Services::storage');
$routes->match(['GET', 'HEAD'], 'import-export', '\Modules\Services\Controllers\Services::importExport');
$routes->match(['GET', 'HEAD'], 'international', '\Modules\Services\Controllers\Services::international');

// Locations
$routes->match(['GET', 'HEAD'], 'city', '\Modules\City\Controllers\City::index');
// State aur uske shehar: City/Views/data/<state>.php me jo shehar uncomment hain
// Purane city aur route pages ab nahi hain: naye page par, ya /city par
foreach ([
    'states'                    => 'city',
    'city/navi-mumbai'          => 'city/maharashtra/navi-mumbai',
    'city/mumbai'               => 'city/maharashtra/mumbai',
    'city/thane'                => 'city/maharashtra/thane',
    'route/mumbai-to-pune'      => 'city/maharashtra/pune',
    'route/mumbai-to-nashik'    => 'city/maharashtra/nashik',
    'route/mumbai-to-delhi'     => 'city',
    'route/mumbai-to-ahmedabad' => 'city',
    'route/mumbai-to-hyderabad' => 'city',
] as $old => $new) {
    $routes->match(['GET', 'HEAD'], $old, static fn () => redirect()->to(site_url($new), 301)); // GET me, warna city/(:segment) pehle pakad leta hai
}
$routes->match(['GET', 'HEAD'], 'city/(:segment)/(:segment)', '\Modules\City\Controllers\City::cityDetail/$1/$2');
$routes->match(['GET', 'HEAD'], 'city/(:segment)', '\Modules\City\Controllers\City::state/$1');

// Price, calculator aur guides
$routes->match(['GET', 'HEAD'], 'packers-and-movers-charges', '\Modules\Guides\Controllers\Guides::charges');
$routes->match(['GET', 'HEAD'], 'cost-calculator', '\Modules\Guides\Controllers\Guides::calculator');
$routes->match(['GET', 'HEAD'], 'moving-checklist', '\Modules\Guides\Controllers\Guides::checklist');
$routes->match(['GET', 'HEAD'], 'moving-tips', '\Modules\Guides\Controllers\Guides::tips');
$routes->match(['GET', 'HEAD'], 'how-it-works', '\Modules\Guides\Controllers\Guides::howItWorks');
$routes->match(['GET', 'HEAD'], 'transit-insurance', '\Modules\Guides\Controllers\Guides::insurance');

// Company
$routes->match(['GET', 'HEAD'], 'about', '\Modules\About\Controllers\About::index');
$routes->match(['GET', 'HEAD'], 'faq', '\Modules\About\Controllers\About::faqs');
$routes->match(['GET', 'HEAD'], 'privacy', '\Modules\About\Controllers\About::privacy');
$routes->match(['GET', 'HEAD'], 'terms', '\Modules\About\Controllers\About::terms');

// Forms: saara data "bookings" table me
$routes->match(['GET', 'HEAD'], 'contact', '\Modules\Contacts\Controllers\Contacts::index');
$routes->post('contacts/booking', '\Modules\Contacts\Controllers\Contacts::booking');

// Admin se chalne wale pages
$routes->match(['GET', 'HEAD'], 'blog', '\Modules\Blog\Controllers\Blog::index');
$routes->match(['GET', 'HEAD'], 'blog/(:segment)', '\Modules\Blog\Controllers\Blog::read/$1');
$routes->match(['GET', 'HEAD'], 'photo-gallery', '\Modules\Gallery\Controllers\Gallery::photos');
$routes->match(['GET', 'HEAD'], 'video-gallery', '\Modules\Gallery\Controllers\Gallery::videos');
$routes->match(['GET', 'HEAD'], 'reviews', '\Modules\Reviews\Controllers\Reviews::index');
$routes->post('reviews/submit', '\Modules\Reviews\Controllers\Reviews::submit');

$routes->match(['GET', 'HEAD'], 'sitemap.xml', '\Modules\Home\Controllers\Home::sitemap');
$routes->match(['GET', 'HEAD'], 'robots.txt', '\Modules\Home\Controllers\Home::robots');

// Purane URLs
foreach (['home-shifting', 'intercity-shifting', 'office-relocation', 'car-transport', 'bike-transport', 'packing-unpacking', 'loading-unloading', 'goods-transport', 'full-truck-load', 'part-load', 'business-logistics', 'storage', 'import-export', 'international'] as $slug) {
    $routes->addRedirect("services/{$slug}", $slug, 301);
}
foreach ([
    'home'                 => '/',
    'about-us'             => 'about',
    'why-choose-us'        => 'about',
    'contact-us'           => 'contact',
    'faqs'                 => 'faq',
    'testimonials'         => 'reviews',
    'privacy-policy'       => 'privacy',
    'terms-and-conditions' => 'terms',
    'our-services'         => 'services',
    'our-branches'         => 'city',
] as $old => $new) {
    $routes->addRedirect($old, $new, 301);
}

require ROOTPATH . 'admin/routes.php';
