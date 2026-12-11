<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->match(['GET', 'HEAD'], '/', '\Modules\Home\Controllers\Home::index');

// Services
$routes->match(['GET', 'HEAD'], 'services', '\Modules\Services\Controllers\Services::index');
$routes->match(['GET', 'HEAD'], 'services/(:segment)', '\Modules\Services\Controllers\Services::detail/$1');

// Branches aur routes
$routes->match(['GET', 'HEAD'], 'city', '\Modules\City\Controllers\City::index');
$routes->match(['GET', 'HEAD'], 'city/(:segment)', '\Modules\City\Controllers\City::city/$1');
$routes->match(['GET', 'HEAD'], 'route/(:segment)', '\Modules\City\Controllers\City::route/$1');

// Price, calculator aur guides
$routes->match(['GET', 'HEAD'], '(packers-and-movers-charges|cost-calculator|moving-checklist|moving-tips|how-it-works|transit-insurance)', '\Modules\Guides\Controllers\Guides::page/$1');

// Company
$routes->match(['GET', 'HEAD'], '(about|faq|privacy|terms)', '\Modules\About\Controllers\About::page/$1');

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
