<?php // Page ke upar wali patti: breadcrumb, heading aur ek line. Page se $h1 aur $lead aate hain, $crumbs controller se ?>
<div class="pagehead text-white">
    <div class="container">
        <div class="row gy-4 gx-lg-5 align-items-center">
            <div class="col-lg-9">
                <?= breadcrumb($crumbs ?? []) ?>
                <h1><?= esc($h1) ?></h1>
                <p class="lead mb-0"><?= esc($lead) ?></p>
            </div>
        </div>
    </div>
</div>
