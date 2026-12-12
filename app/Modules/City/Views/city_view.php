<?php // Har shehar ka page isi design me banta hai. $cityName, $stateName, $stateSlug, $nearbyCities controller se aate hain ?>
<?= view('Modules\Template\Views\breadcrumbs', [
    'h1'   => 'Packers and movers in ' . $cityName,
    'lead' => 'House shifting and goods transport for ' . $cityName . ', ' . $stateName . ', planned from our office in Koparkhairane, Navi Mumbai.',
]) ?>

<section class="section">
    <div class="container">
        <h2 class="mb-4">Moving to or from <?= esc($cityName) ?></h2>
        <p>Tell us the pickup address, the delivery address in <?= esc($cityName) ?> and what you are moving. We check the item list on a call or a video survey, then send a written quote with the truck size, packing and transit time.</p>
        <p class="mb-0">The price depends on the distance, the volume of goods, the floors at both ends and whether you need a car or bike moved too.</p>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head"><h2>Services for <?= esc($cityName) ?></h2></div>
        <?= view('Modules\Services\Views\service_cards', ['only' => ['home-shifting', 'intercity-shifting', 'car-transport', 'bike-transport', 'goods-transport']]) ?>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head"><h2>Estimate your move</h2></div>
        <?= view('Modules\Guides\Views\calculator') ?>
    </div>
</section>

<?php if ($nearbyCities): ?>
<section class="section bg-light">
    <div class="container">
        <div class="section-head"><h2>Other cities in <?= esc($stateName) ?></h2></div>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-2 g-md-3">
            <?php foreach ($nearbyCities as $slug => $name): ?>
            <div class="col">
                <a href="<?= site_url("city/{$stateSlug}/{$slug}") ?>" class="city-card">
                    <span class="city-card-pin"><?= icon('geo-alt-fill') ?></span>
                    <span class="city-card-text">
                        <span class="city-card-label">Relocation &amp; Logistics in</span>
                        <span class="city-card-name"><?= esc($name) ?></span>
                    </span>
                    <span class="city-card-go"><?= icon('arrow-right') ?></span>
                </a>
            </div>
            <?php endforeach ?>
        </div>
    </div>
</section>
<?php endif ?>
