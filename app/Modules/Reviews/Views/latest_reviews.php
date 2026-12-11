<?php // Admin se approved reviews. Koi na ho to section nahi dikhega
$reviews ??= \Config\Database::connect()->table('reviews')->where('status', 1)->orderBy('r_id', 'DESC')->limit(3)->get()->getResult();
if (! $reviews) return;
?>
<section class="<?= $class ?>">
    <div class="container">
        <div class="section-head"><h2><?= esc($heading) ?></h2></div>
        <div class="row g-4">
            <?php foreach ($reviews as $r): ?>
            <div class="col-md-6 col-lg-4">
                <figure class="box h-100 mb-0">
                    <div class="stars" role="img" aria-label="<?= (int) $r->stars ?> out of 5 stars"><?= str_repeat(icon('star-fill'), (int) $r->stars) ?></div>
                    <blockquote class="my-3"><?= nl2br(esc($r->r_desc)) ?></blockquote>
                    <?php foreach (array_filter(array_map('trim', explode(',', (string) $r->r_img))) as $photo): ?>
                    <img src="<?= base_url(esc($photo)) ?>" alt="Photo shared by <?= esc($r->name) ?>" width="64" height="64" loading="lazy" class="thumb">
                    <?php endforeach ?>
                    <figcaption><span class="initial" aria-hidden="true"><?= esc(mb_strtoupper(mb_substr($r->name, 0, 1))) ?></span><strong><?= esc($r->name) ?></strong><?= $r->city ? ', ' . esc($r->city) : '' ?></figcaption>
                    <?php if ($r->admin_reply): ?><p class="small mb-0 mt-3"><strong>Our reply:</strong> <?= esc($r->admin_reply) ?></p><?php endif ?>
                </figure>
            </div>
            <?php endforeach ?>
        </div>
        <?= $more ?? '<p class="mt-4 mb-0"><a href="' . site_url('reviews') . '">Read all reviews</a></p>' ?>
    </div>
</section>
