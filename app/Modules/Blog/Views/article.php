<?= view('Modules\Template\Views\breadcrumbs', [
    'h1'   => $post->title,
    'lead' => $description,
]) ?>

<section class="section">
    <div class="container">
        <div class="row gx-lg-5 gy-5">
            <article class="col-lg-8 prose"><?php if ($imageUrl): ?><img src="<?= esc($imageUrl) ?>" alt="<?= esc($post->title) ?>" class="photo mb-4" width="960" height="640" fetchpriority="high"><?php endif ?><?= str_replace('href="/', 'href="' . site_url('/'), $post->description) ?></article>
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
