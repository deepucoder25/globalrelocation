<?php
// Services menu ke do hisse: slug => [icon, naam]
$groups = [
    'Relocation' => [
        'home-shifting' => ['house-door', 'Home shifting'],
        'intercity-shifting' => ['signpost-split', 'Intercity shifting'],
        'office-relocation' => ['building', 'Office relocation'],
        'car-transport' => ['car-front', 'Car transport'],
        'bike-transport' => ['bicycle', 'Bike transport'],
        'packing-unpacking' => ['box-seam', 'Packing and unpacking'],
        'loading-unloading' => ['people', 'Loading and unloading'],
    ],
    'Logistics' => [
        'goods-transport' => ['truck', 'Goods transport'],
        'full-truck-load' => ['truck', 'Full truck load'],
        'part-load' => ['box-seam', 'Part load transport'],
        'business-logistics' => ['building', 'Business logistics'],
        'storage' => ['boxes', 'Storage and warehousing'],
        'import-export' => ['signpost-split', 'Import and export'],
        'international' => ['globe-asia-australia', 'International shifting'],
    ],
];
// Locations: City/Views/data me jin states ke shehar uncomment hain
$locations = [];
$mh = \Modules\City\Controllers\City::cityList('maharashtra');
foreach (['navi-mumbai', 'mumbai', 'thane', 'pune', 'nashik'] as $slug) if (isset($mh[$slug])) $locations["city/maharashtra/{$slug}"] = $mh[$slug];
foreach (\Modules\City\Controllers\City::stateList() as $slug => [$name]) $locations["city/{$slug}"] = $name;
$locations['city'] = 'All states';
$menu   = [
    'Company'  => ['about' => 'About us', 'reviews' => 'Customer reviews', 'photo-gallery' => 'Photo gallery', 'video-gallery' => 'Video gallery'],
    'Services' => $groups,
    'Prices'   => ['packers-and-movers-charges' => 'Packers and movers charges', 'cost-calculator' => 'Moving cost calculator', 'transit-insurance' => 'Transit insurance'],
    'Locations' => $locations,
    'Guides'   => ['how-it-works' => 'How it works', 'moving-checklist' => 'Moving checklist', 'moving-tips' => 'Packing and moving tips', 'blog' => 'Blog', 'faq' => 'FAQs'],
];
// Mobile menu me har naam ke aage icon
$menuIcons = ['Company' => 'people', 'Services' => 'truck', 'Prices' => 'currency-rupee', 'Locations' => 'geo-alt-fill', 'Guides' => 'file-earmark-text'];
$path   = trim(uri_string(), '/');
// Menu ka jo hissa khula page dikhata hai, uske neeche rang ki line aati hai
$active = static fn (string $label, array $links) => $label === 'Services' ? ($path === 'services' || isset($groups['Relocation'][$path]) || isset($groups['Logistics'][$path])) : (isset($links[$path]) || ($label === 'Locations' && str_starts_with($path, 'city/')) || ($label === 'Guides' && str_starts_with($path, 'blog/')));
$social = array_filter(['facebook' => site('facebook'), 'instagram' => site('instagram'), 'youtube' => site('youtube'), 'linkedin' => site('linkedin'), 'twitter-x' => site('twitter')]);
?>
<div class="topbar">
    <div class="container d-flex align-items-center justify-content-between">
        <div class="topbar-info d-flex align-items-center">
            <?php if (site('address')): ?><a href="<?= site_url('contact') ?>" class="ticker"><?= icon('geo-alt-fill') ?><span><span><?= esc(site('address')) ?></span></span></a><?php endif ?>
            <?php if (site('workingHours')): ?><span class="d-none d-xl-flex"><?= icon('clock') ?><?= esc(site('workingHours')) ?></span><?php endif ?>
            <?php if (site('mail')): ?><a href="<?= esc(site('mailhtml')) ?>" class="d-none d-xl-flex"><?= icon('envelope-fill') ?><?= esc(site('mail')) ?></a><?php endif ?>
        </div>
        <div class="topbar-side d-none d-md-flex align-items-center">
            <?php if (site('googleRating')): ?><a href="<?= site_url('reviews') ?>"><?= icon('star-fill') ?><?= esc(site('googleRating')) ?> on Google</a><?php endif ?>
            <?php foreach ($social as $name => $url): ?><a href="<?= esc($url) ?>" target="_blank" rel="noopener" aria-label="<?= ucfirst($name) ?>" class="d-none d-xl-flex"><?= icon($name) ?></a><?php endforeach ?>
            <?php if (site('whatsapp')): ?><a href="<?= esc(site('whatsapphtml')) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?>Chat on WhatsApp</a><?php endif ?>
        </div>
    </div>
</div>
<header class="site-header sticky-top bg-white">
    <div class="container d-flex align-items-center justify-content-between">
        <a href="<?= base_url() ?>" class="py-2"><img src="<?= base_url('assets/img/logo/logo.png') ?>" alt="<?= esc(site('company3')) ?>" width="146" height="52"></a>
        <nav class="menu" id="menu" aria-label="Main menu">
            <a href="<?= base_url() ?>" class="menu-link<?= $path === '' ? ' active' : '' ?>"<?= $path === '' ? ' aria-current="page"' : '' ?>><?= icon('house-door', 'menu-ico') ?>Home</a>
            <?php foreach ($menu as $label => $links): ?>
            <div class="menu-item">
                <button type="button" aria-expanded="false"<?= $active($label, $links) ? ' class="active"' : '' ?>><span><?= icon($menuIcons[$label], 'menu-ico') . $label ?></span><?= icon('chevron-down') ?></button>
                <?php if ($label === 'Services'): ?>
                <div class="menu-panel menu-services">
                    <?php foreach ($links as $group => $items): ?>
                    <div>
                        <p class="menu-title"><?= $group ?></p>
                        <ul class="list-unstyled mb-0">
                            <?php foreach ($items as $slug => $item): ?>
                            <li><a href="<?= site_url($slug) ?>"><?= icon($item[0]) . esc($item[1]) ?></a></li>
                            <?php endforeach ?>
                        </ul>
                    </div>
                    <?php endforeach ?>
                    <a href="<?= site_url('services') ?>" class="menu-all">View all services</a>
                </div>
                <?php else: ?>
                <ul class="menu-panel list-unstyled mb-0">
                    <?php foreach ($links as $link => $text): ?>
                    <li><a href="<?= site_url($link) ?>"><?= esc($text) ?></a></li>
                    <?php endforeach ?>
                </ul>
                <?php endif ?>
            </div>
            <?php endforeach ?>
            <a href="<?= site_url('contact') ?>" class="menu-link<?= $path === 'contact' ? ' active' : '' ?>"<?= $path === 'contact' ? ' aria-current="page"' : '' ?>><?= icon('envelope-fill', 'menu-ico') ?>Contact</a>
            <div class="menu-cta d-lg-none">
                <p>Planning a move? Talk to us.</p>
                <?php if (site('phone')): ?><a <?= site('phonehtml') ?> class="btn btn-primary"><?= icon('telephone-fill') ?> Call <?= esc(site('phone')) ?></a><?php endif ?>
                <?php if (site('whatsapp')): ?><a href="<?= esc(site('whatsapphtml')) ?>" class="btn menu-cta-wa" target="_blank" rel="noopener"><?= icon('whatsapp') ?> WhatsApp</a><?php endif ?>
            </div>
        </nav>
        <div class="d-flex align-items-center gap-3">
            <?php if (site('phone')): ?>
            <a <?= site('phonehtml') ?> class="header-phone d-none d-xl-flex"><?= icon('telephone-fill') ?><span><small>Call us</small><?= esc(site('phone')) ?></span></a>
            <?php endif ?>
            <a href="<?= site_url('contact') ?>" class="btn btn-primary d-none d-sm-inline-block" data-quote>Get a quote</a>
            <button type="button" class="menu-toggle d-lg-none" aria-controls="menu" aria-expanded="false" aria-label="Open menu"><?= icon('list') . icon('x-lg') ?></button>
        </div>
    </div>
</header>
