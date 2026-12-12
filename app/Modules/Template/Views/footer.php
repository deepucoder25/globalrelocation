<?php
$services = [
    'Relocation' => [
        'home-shifting' => 'Home shifting',
        'intercity-shifting' => 'Intercity shifting',
        'office-relocation' => 'Office relocation',
        'car-transport' => 'Car transport',
        'bike-transport' => 'Bike transport',
        'packing-unpacking' => 'Packing and unpacking',
        'loading-unloading' => 'Loading and unloading',
    ],
    'Logistics' => [
        'goods-transport' => 'Goods transport',
        'full-truck-load' => 'Full truck load',
        'part-load' => 'Part load transport',
        'business-logistics' => 'Business logistics',
        'storage' => 'Storage and warehousing',
        'import-export' => 'Import and export',
        'international' => 'International shifting',
    ],
];
$locations = [];
$mh = \Modules\City\Controllers\City::cityList('maharashtra');
foreach (['navi-mumbai', 'mumbai', 'thane', 'pune', 'nashik'] as $slug) if (isset($mh[$slug])) $locations["city/maharashtra/{$slug}"] = $mh[$slug];
foreach (\Modules\City\Controllers\City::stateList() as $slug => [$name]) $locations["city/{$slug}"] = $name;
$locations['city'] = 'All states';
$columns = $services + [
    'Plan your move' => ['packers-and-movers-charges' => 'Charges', 'cost-calculator' => 'Cost calculator', 'moving-checklist' => 'Moving checklist', 'moving-tips' => 'Moving tips', 'transit-insurance' => 'Transit insurance', 'how-it-works' => 'How it works', 'blog' => 'Blog'],
    'Locations' => $locations,
    'Company' => ['about' => 'About us', 'reviews' => 'Reviews', 'photo-gallery' => 'Photo gallery', 'video-gallery' => 'Video gallery', 'faq' => 'FAQs', 'contact' => 'Contact'],
];
$social = [];
foreach (['facebook' => 'facebook', 'instagram' => 'instagram', 'youtube' => 'youtube', 'linkedin' => 'linkedin', 'twitter' => 'twitter-x'] as $key => $icon) {
    if (site($key)) $social[$icon] = site($key);
}
$contact = array_filter([
    'geo-alt-fill'   => [null, site('address')],
    'telephone-fill' => [site('phonehtml'), site('phone')],
    'envelope-fill'  => ['href="' . esc(site('mailhtml')) . '"', site('mail')],
    'clock'          => [null, site('workingHours')],
], static fn ($row) => $row[1] !== '');
?>
<footer class="site-footer">
    <div class="container">
        <div class="footer-top">
                <a href="<?= base_url() ?>" class="footer-logo"><img src="<?= base_url('assets/img/logo/logo.png') ?>" alt="<?= esc(site('company3')) ?>" width="146" height="52" loading="lazy"></a>
                <address>
                    <ul class="footer-contact list-unstyled mb-0">
                        <?php foreach ($contact as $name => [$href, $value]): ?>
                        <li><?= icon($name) ?><?= $href ? '<a ' . $href . '>' . esc($value) . '</a>' : '<span>' . esc($value) . '</span>' ?></li>
                        <?php endforeach ?>
                    </ul>
                    <?php if (site('gstNumber')): ?><p class="mb-0">GSTIN: <?= esc(site('gstNumber')) ?></p><?php endif ?>
                </address>
                <?php if ($social): ?>
                <div class="footer-social">
                    <?php foreach ($social as $icon => $url): ?>
                    <a href="<?= esc($url) ?>" target="_blank" rel="noopener" aria-label="<?= ucfirst($icon) ?>"><?= icon($icon) ?></a>
                    <?php endforeach ?>
                </div>
                <?php endif ?>
        </div>
        <div class="row gy-5 pb-5">
            <?php foreach ($columns as $title => $links): ?>
            <div class="col-6 col-md-4 col-lg">
                <p class="footer-title"><?= $title ?></p>
                <ul class="list-unstyled mb-0">
                    <?php foreach ($links as $path => $text): ?>
                    <li><a href="<?= site_url($path) ?>"><?= $text ?></a></li>
                    <?php endforeach ?>
                </ul>
            </div>
            <?php endforeach ?>
        </div>
    </div>
    <div class="copyright">
        <div class="container d-flex flex-wrap justify-content-between gap-2">
            <span>&copy; <?= date('Y') . ' ' . esc(site('company3')) ?></span>
            <span class="d-flex flex-wrap gap-2 column-gap-4"><a href="<?= site_url('privacy') ?>">Privacy policy</a><a href="<?= site_url('terms') ?>">Terms and conditions</a></span>
        </div>
    </div>
</footer>
<?php // Mobile: teeno button neeche ki patti me. Desktop: floating buttons ?>
<div class="mobile-bar d-lg-none">
    <?php if (site('phone')): ?><a <?= site('phonehtml') ?>><?= icon('telephone-fill') ?> Call</a><?php endif ?>
    <?php if (site('whatsapp')): ?><a href="<?= esc(site('whatsapphtml')) ?>" class="float-whatsapp" target="_blank" rel="noopener"><?= icon('whatsapp') ?> WhatsApp</a><?php endif ?>
    <a href="<?= site_url('contact') ?>" class="accent" data-quote><?= icon('file-earmark-text') ?> Get a quote</a>
</div>
<a href="<?= site_url('contact') ?>" class="side-quote d-none d-lg-flex" data-quote><?= icon('file-earmark-text') ?> Get a quote</a>
<div class="float-buttons d-none d-lg-grid">
    <?php if (site('whatsapp')): ?><a href="<?= esc(site('whatsapphtml')) ?>" class="float-whatsapp" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><span>WhatsApp</span><?= icon('whatsapp') ?></a><?php endif ?>
    <?php if (site('phone')): ?><a <?= site('phonehtml') ?> aria-label="Call <?= esc(site('phone')) ?>"><span><?= esc(site('phone')) ?></span><?= icon('telephone-fill') ?></a><?php endif ?>
</div>
<?= view('Modules\Contacts\Views\quotemodal') ?>
<script src="<?= base_url('assets/js/app.js') ?>?v=<?= filemtime(FCPATH . 'assets/js/app.js') ?>" defer></script>
</body>
</html>
