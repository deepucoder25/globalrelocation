<?php // Blog cards. $posts na do to 3 sabse naye. Blog khali ho to section nahi dikhega
$posts ??= \Config\Database::connect()->table('blog')->orderBy('b_id', 'DESC')->limit(3)->get()->getResult();
if (! $posts) return;
?>
<section class="<?= $class ?>">
    <div class="container">
        <div class="section-head"><h2><?= esc($heading) ?></h2></div>
        <div class="row g-4">
            <?php foreach ($posts as $post): $photo = upload_url('blog', $post->image) ?>
            <div class="col-md-6 col-lg-4">
                <article class="tile h-100">
                    <?php if ($photo): ?><div class="zoom"><img src="<?= esc($photo) ?>" alt="<?= esc($post->title) ?>" width="480" height="320" loading="lazy" class="photo"></div><?= icon('arrow-right', 'go') ?><?php endif ?>
                    <div class="p-4">
                        <p class="small date mb-2"><?= esc($post->date) ?></p>
                        <h3><a href="<?= site_url('blog/' . $post->slug) ?>" class="stretched-link"><?= esc($post->title) ?></a></h3>
                        <p class="mb-0"><?= esc($post->meta_desc ?: mb_strimwidth(strip_tags($post->description), 0, 140, '...')) ?></p>
                    </div>
                </article>
            </div>
            <?php endforeach ?>
        </div>
    </div>
</section>
