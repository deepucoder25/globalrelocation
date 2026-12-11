<?php
// Home page ka bada banner. Site.php me jo value khali hogi wo yahan nahi dikhegi
$facts = array_filter([
    'Google rating' . (site('googleReviews') ? ', ' . site('googleReviews') . ' reviews' : '') => site('googleRating'),
    'happy clients'   => site('happyClients'),
    'year we started' => site('startYear'),
]);
?>
<div class="hero text-white">
    <?php // Hero ka background: flat naksha (purana ghar, truck, naya ghar). Koi photo nahi, rang style.css ke ?>
    <svg class="hero-art" viewBox="0 0 2100 240" aria-hidden="true" focusable="false">
        <defs>
            <pattern id="win" width="16" height="18" patternUnits="userSpaceOnUse"><rect x="5" y="6" width="6" height="7" rx="1" fill="#38BDF8" opacity=".28"/></pattern>
        </defs>
        <g id="city"><path fill="#1B4A73" d="M0 192v-58h46v-26h58v40h52V92h44v-14h26v14h30v58h62v-30h66v34h58v-48h52v-20h34v20h22v60h70v-36h54v-28h40v44h70v-58h60v36h44v-64h30v-16h28v16h30v76h60v-50h66v-32h52v60h58v-84h70v50h52v-30h74v66h64v-44h60v68Z"/>
        <g fill="#143B5E">
            <path d="M96 192V76h92v116Zm24-116V62h44v14Z"/><path d="M196 192v-72h66v72Z"/><path d="M1010 192V70h84v122Zm100 0V104h74v88Zm220 0V60h90v132Zm104 0v-76h80v76Z"/>
        </g>
        <path fill="url(#win)" d="M100 82h84v104h-84ZM200 126h58v60h-58ZM1014 76h76v110h-76ZM1114 110h66v76h-66ZM1334 66h82v120h-82ZM1438 122h72v64h-72Z"/></g>
        <use href="#city" x="1600"/>
        <path fill="#FFC24B" d="M117 96h6v7h-6Zm32 36h6v7h-6Zm16-18h6v7h-6Zm48 30h6v7h-6Zm-96 24h6v7h-6Z"/>
        <path d="M142 46C260-14 660-14 800 66" fill="none" stroke="#38BDF8" stroke-width="2.5" stroke-dasharray="7 9" stroke-linecap="round" class="hero-route"/>
        <path fill="#38BDF8" d="M142 60c-9-11-14-17-14-25a14 14 0 0 1 28 0c0 8-5 14-14 25Z"/><circle cx="142" cy="35" r="5" fill="#0F2B46"/>
        <path fill="#E3F4FD" d="M744 192v-62h112v62Z"/><path fill="#F97316" d="m730 134 70-46 70 46Z"/><path fill="#0F2B46" d="M788 192v-38h24v38Z"/><path fill="#38BDF8" d="M756 146h20v18h-20Zm68 0h20v18h-20Z"/>
        <path fill="#F97316" d="M800 82c-9-11-14-17-14-25a14 14 0 0 1 28 0c0 8-5 14-14 25Z"/><circle cx="800" cy="57" r="5" fill="#fff"/>
        <g fill="#2B7A78"><circle cx="300" cy="158" r="17"/><circle cx="318" cy="166" r="13"/><circle cx="700" cy="160" r="16"/><circle cx="896" cy="154" r="19"/><circle cx="916" cy="166" r="13"/><circle cx="1240" cy="156" r="18"/><circle cx="1560" cy="156" r="18"/><circle cx="1925" cy="156" r="18"/></g>
        <path stroke="#0B2138" stroke-width="4" d="M304 166v26M700 168v24M900 164v28M1240 166v26M1560 166v26M1925 166v26"/>
        <path fill="#0A2038" d="M0 190h2100v50H0Z"/><path fill="#38BDF8" opacity=".55" d="M0 190h2100v2.5H0Z"/>
        <path class="hero-road" d="M-80 221h2260" stroke="#FFC24B" stroke-width="3.5" stroke-dasharray="36 28"/>
        <g class="hero-truck">
            <ellipse cx="500" cy="209" rx="122" ry="5" fill="#000" opacity=".35"/>
            <path fill="#0F2B46" stroke="#38BDF8" d="M392 186h216v9H392Z"/>
            <rect x="388" y="96" width="152" height="92" rx="6" fill="#fff"/><path fill="#F97316" d="M388 170h152v9H388Z"/>
            <image href="<?= base_url('assets/img/logo/logo.webp') ?>" x="402" y="104" width="124" height="60"/>
            <path fill="#38BDF8" d="M546 192v-66h34a12 12 0 0 1 11 7l13 27 10 5a8 8 0 0 1 4 7v20Z"/><path fill="#0F2B46" d="M558 136h20a5 5 0 0 1 5 3l9 21h-34Z"/><path fill="#FFC24B" d="M610 172h8v9h-8Z"/>
            <g class="hero-wheel"><circle cx="424" cy="194" r="14" fill="#06141F"/><circle cx="424" cy="194" r="6" fill="#DCE4EC"/><path stroke="#06141F" stroke-width="2" d="M418 194h12M424 188v12"/></g>
            <g class="hero-wheel"><circle cx="582" cy="194" r="14" fill="#06141F"/><circle cx="582" cy="194" r="6" fill="#DCE4EC"/><path stroke="#06141F" stroke-width="2" d="M576 194h12M582 188v12"/></g>
        </g>
    </svg>
    <div class="container">
        <div class="row gy-5">
            <div class="col-lg-7">
                <h1>Relocation and Logistics Services in Mumbai</h1>
                <p class="lead">We shift homes and offices, and we move goods for shops, factories and exporters. Our office is in Koparkhairane, Navi Mumbai, and trucks go from here to the rest of India.</p>
                <div class="d-flex flex-wrap gap-3 my-4">
                    <?php if (site('phone')): ?>
                    <a href="<?= tel_link() ?>" class="btn btn-light"><?= icon('telephone-fill') . ' Call ' . esc(site('phone')) ?></a>
                    <?php endif ?>
                    <a href="<?= site_url('cost-calculator') ?>" class="btn btn-outline-light"><?= icon('calculator') ?> Estimate my cost</a>
                </div>
                <?php if ($facts): ?>
                <ul class="trust list-unstyled mb-0">
                    <?php foreach ($facts as $label => $value): ?>
                    <li><strong><?= esc($value) . (str_starts_with($label, 'Google') ? icon('star-fill') : '') ?></strong><?= esc($label) ?></li>
                    <?php endforeach ?>
                </ul>
                <?php endif ?>
            </div>
            <div class="col-lg-5"><?= view('Modules\Contacts\Views\quoteform', ['source' => 'Home page']) ?></div>
        </div>
    </div>
</div>
