<?php
$links = [
    '/'                          => ['Relocation and logistics services', 'Our home page, with prices, areas and services.'],
    'services'                   => ['All services', 'Home, office, car, bike, storage and more.'],
    'packers-and-movers-charges' => ['Charges', 'Price ranges by home size and distance.'],
    'cost-calculator'            => ['Cost calculator', 'Get a price range in under a minute.'],
    'city'                       => ['Where we work', 'Our office, pickup areas and the cities we deliver to.'],
    'contact'                    => ['Contact us', 'Ask for a quote or call the office.'],
];
?>
<main id="main">
    <div class="pagehead text-white">
        <div class="container">
            <h1>This page does not exist</h1>
            <p class="lead mb-0">The address may have changed or been typed incorrectly. One of the pages below should help.</p>
        </div>
    </div>
    <section class="section">
        <div class="container">
            <div class="section-head"><h2>Popular pages</h2></div>
            <div class="row g-3">
                <?php foreach ($links as $path => [$title, $text]): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="box link h-100">
                        <h3 class="mb-1"><a href="<?= site_url($path) ?>" class="stretched-link"><?= $title ?></a><?= icon('arrow-right') ?></h3>
                        <p class="mb-0"><?= $text ?></p>
                    </div>
                </div>
                <?php endforeach ?>
            </div>
        </div>
    </section>
</main>
