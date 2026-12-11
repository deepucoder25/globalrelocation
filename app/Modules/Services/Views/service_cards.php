<?php // Services ke photo cards. $only: in slugs ki services. $group: Relocation ya Logistics
$services = \Modules\Services\Models\Services_mdl::all();
if (isset($group)) $services = array_filter($services, static fn ($item) => $item['group'] === $group);
if (isset($only)) $services = array_intersect_key($services, array_flip($only));
?>
<div class="row row-cols-2 row-cols-lg-5 g-2 g-sm-3">
    <?php foreach ($services as $slug => $service): ?>
    <div class="col">
        <article class="service">
            <?= img($service['image'], $service['alt'], 'service-photo') ?>
            <div class="service-head"><?= icon($service['icon'], 'service-icon') ?><h3><a href="<?= site_url("services/{$slug}") ?>" class="stretched-link"><?= esc($service['service']) ?></a></h3></div>
            <p><?= esc($service['short']) ?></p>
            <span class="service-more" aria-hidden="true">View details <?= icon('arrow-right') ?></span>
        </article>
    </div>
    <?php endforeach ?>
</div>
