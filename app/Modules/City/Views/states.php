<?= view('Modules\Template\Views\breadcrumbs', [
    'h1'   => 'Packers and movers by state',
    'lead' => 'Pick your state to see the cities we shift homes and goods to and from. Every move is planned from our office in Koparkhairane, Navi Mumbai.',
]) ?>

<section class="section">
    <div class="container">
        <?php if ($states): ?>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3">
            <?php foreach ($states as $slug => [$name, $count, $image]): ?>
            <div class="col">
                <a href="<?= site_url("city/{$slug}") ?>" class="state-card">
                    <?php if ($image): ?>
                    <img src="<?= esc($image) ?>" alt="<?= esc($name) ?>" loading="lazy" decoding="async">
                    <?php else: ?>
                    <span class="state-card-icon"><?= icon('geo-alt-fill') ?></span>
                    <?php endif ?>
                    <span class="state-card-body">
                        <span>
                            <span class="state-card-label">Packers and movers in</span>
                            <span class="state-card-name"><?= esc($name) ?></span>
                            <?php if ($count): ?><span class="state-card-count"><?= $count ?> <?= $count === 1 ? 'city' : 'cities' ?></span><?php endif ?>
                        </span>
                        <span class="state-card-go"><?= icon('arrow-right') ?></span>
                    </span>
                </a>
            </div>
            <?php endforeach ?>
        </div>
        <?php else: ?>
        <p class="mb-0">No states are listed yet. <a href="<?= site_url('contact') ?>">Contact us</a> with your pickup and delivery city for a quote.</p>
        <?php endif ?>
    </div>
</section>
