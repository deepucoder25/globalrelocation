<div class="pagehead text-white">
    <div class="container">
        <div class="row gy-4 gx-lg-5 align-items-center">
            <div class="<?= $image ? 'col-lg-7' : 'col-lg-9' ?>">
                <?= breadcrumb($crumbs) ?>
                <h1><?= esc($post->title) ?></h1>
                <p class="lead mb-0"><?= esc($description) ?></p>
            </div>
            <?php if ($image): ?><div class="col-lg-5"><div class="frame"><img src="<?= esc($image) ?>" alt="<?= esc($post->title) ?>" class="photo" width="960" height="640" fetchpriority="high"></div></div><?php endif ?>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="row gx-lg-5 gy-5">
            <article class="col-lg-8 prose"><?= str_replace('href="/', 'href="' . site_url('/'), $post->description) ?></article>
            <aside class="col-lg-4">
                <div class="box aside">
                    <p class="h5">Planning a move?</p>
                    <ul class="list-unstyled">
                        <?php foreach (['cost-calculator' => 'Estimate your moving cost', 'packers-and-movers-charges' => 'See our charges', 'moving-checklist' => 'Moving checklist', 'services' => 'All services'] as $path => $text): ?>
                        <li class="mb-2"><a href="<?= site_url($path) ?>"><?= $text ?></a></li>
                        <?php endforeach ?>
                    </ul>
                    <a href="<?= site_url('contact') ?>" class="btn btn-primary" data-quote>Get a quote</a>
                </div>
            </aside>
        </div>
    </div>
</section>

<?= view('Modules\Blog\Views\latest_posts', ['heading' => 'More guides', 'class' => 'section bg-light', 'posts' => $more]) ?>
