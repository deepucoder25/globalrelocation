<?= view('Modules\Template\Views\breadcrumbs', [
    'h1'   => 'Packers and movers in ' . $stateName,
    'lead' => 'Choose your city in ' . $stateName . '. We plan every move from our office in Koparkhairane, Navi Mumbai, and send a written quote before we book.',
]) ?>

<section class="section">
    <div class="container">
        <div class="section-head"><h2>Cities in <?= esc($stateName) ?></h2></div>
        <?php if (! $cities): ?>
        <p class="mb-0">City pages for <?= esc($stateName) ?> are being added. <a href="<?= site_url('contact') ?>">Contact us</a> with your pickup and delivery city for a quote.</p>
        <?php endif ?>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-2 g-md-3">
            <?php foreach ($cities as $slug => $name): ?>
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
