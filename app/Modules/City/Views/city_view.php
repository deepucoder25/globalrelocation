<?php
// Har shehar ka page isi ek design me banta hai. Zyada text city_content.php me hai; rates table, steps aur FAQ yahin hain.
// $cityName, $stateName, $stateSlug, $nearbyCities controller se aate hain.
$rates = config('Rates');
$trip  = $rates->cities[$cityName] ?? null; // Rates.php me shehar ho to [km, din], tab Navi Mumbai se price bhi dikhta hai
include __DIR__ . '/city_content.php'; // $city, $heroLead aur $htmlcontent ... $htmlcontent9
include __DIR__ . '/city_map.php';     // $mapcontent
// Banner ke neeche wale aankde (Site.php me jo khali hoga wo nahi dikhega), slider jaise hi
$facts = array_filter([
    'Google rating' . (site('googleReviews') ? ', ' . site('googleReviews') . ' reviews' : '') => site('googleRating'),
    'happy clients'   => site('happyClients'),
    'year we started' => site('startYear'),
]);
?>
<?php // Upar ka banner: home page ke slider jaisa hi HTML, bas text is shehar ka ($city, $heroLead city_content.php se) ?>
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
            <image href="<?= base_url('assets/img/logo/logo.png') ?>" x="402" y="104" width="124" height="60"/>
            <path fill="#38BDF8" d="M546 192v-66h34a12 12 0 0 1 11 7l13 27 10 5a8 8 0 0 1 4 7v20Z"/><path fill="#0F2B46" d="M558 136h20a5 5 0 0 1 5 3l9 21h-34Z"/><path fill="#FFC24B" d="M610 172h8v9h-8Z"/>
            <g class="hero-wheel"><circle cx="424" cy="194" r="14" fill="#06141F"/><circle cx="424" cy="194" r="6" fill="#DCE4EC"/><path stroke="#06141F" stroke-width="2" d="M418 194h12M424 188v12"/></g>
            <g class="hero-wheel"><circle cx="582" cy="194" r="14" fill="#06141F"/><circle cx="582" cy="194" r="6" fill="#DCE4EC"/><path stroke="#06141F" stroke-width="2" d="M576 194h12M582 188v12"/></g>
        </g>
    </svg>
    <div class="container">
        <div class="row gy-5">
            <div class="col-lg-7">
                <?= breadcrumb($crumbs ?? []) ?>
                <h1>Packers and movers in <?= $city ?></h1>
                <p class="lead"><?= $heroLead ?></p>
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
            <div class="col-lg-5"><?= view('Modules\Contacts\Views\quoteform', ['source' => 'City page ' . $cityName, 'moveFrom' => $cityName]) ?></div>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="row gy-5 gx-lg-5 align-items-start">
            <div class="col-lg-7"><?= $htmlcontent ?></div>
            <div class="col-lg-5"><div class="frame frame-fit"><?= img('packing-and-unpacking-services', 'Carton being tied with string before a home move in ' . $cityName, 'photo', false) ?></div></div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Packers and movers rates in <?= $city ?></h2>
            <p>Approximate, with packing material, labour and vehicle. <?= $trip ? 'The From Navi Mumbai column is for a move from Navi Mumbai or Mumbai, about ' . $trip[0] . ' km by road.' : 'A local move means within ' . $city . ' and the areas next to it.' ?></p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">Home size</th><th scope="col">Crew</th><th scope="col">Local move</th><?php if ($trip): ?><th scope="col">From Navi Mumbai</th><?php endif ?><th scope="col">Goes near the higher figure when</th></tr></thead>
                <tbody>
                    <?php foreach ([
                        'few'  => ['2 people', 'The room is upstairs with no lift'],
                        '1bhk' => ['3 people', 'There is no lift, or the truck parks far away'],
                        '2bhk' => ['4 people', 'You move at month end or across the whole city'],
                        '3bhk' => ['5 to 6 people', 'There is a lot of glass, art or custom furniture'],
                        '4bhk' => ['6 to 8 people', 'Packing has to start the day before'],
                    ] as $home => [$crew, $higher]): ?>
                    <tr>
                        <th scope="row"><?= esc($rates->homes[$home]['label']) ?></th>
                        <td><?= $crew ?></td>
                        <td><?= $rates->range($rates->homes[$home]['local']) ?></td>
                        <?php if ($trip): ?><td><?= $rates->intercity($rates->homes[$home], $trip[0]) ?></td><?php endif ?>
                        <td class="wrap"><?= $higher ?></td>
                    </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>GST and insurance are separate<?= $trip ? ', and so are tolls on the highway' : '' ?>. A small flat with full lofts and box beds can hold as much as a bigger home, so we price by your item list and not only by the BHK.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row gy-4 gx-lg-5 flex-lg-row-reverse">
            <div class="col-lg-6"><div class="frame"><?= img('trucks-on-highway', 'Goods trucks on a highway', 'photo') ?></div></div>
            <div class="col-lg-6 prose py-lg-4"><?= $htmlcontent1 ?></div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container"><?= $htmlcontent2 ?></div>
</section>

<section class="section">
    <div class="container"><?= $htmlcontent3 ?></div>
</section>

<section class="section navy">
    <div class="container">
        <div class="section-head"><h2>How we plan a move in <?= $city ?></h2></div>
        <ol class="steps list-unstyled mb-0">
            <li><?= icon('camera') ?><h3>Video of the home</h3><p class="mb-0">Show us the loft, the box beds and the staircase, not only the rooms.</p></li>
            <li><?= icon('geo-alt-fill') ?><h3>Photo of the gate and lane</h3><p class="mb-0">We decide the vehicle and the parking spot from it.</p></li>
            <li><?= icon('file-earmark-text') ?><h3>Society permission</h3><p class="mb-0">You get the letter and the lift time. We send crew names and the vehicle number.</p></li>
            <li><?= icon('box-seam') ?><h3>Packing</h3><p class="mb-0">In a small flat, we finish one room and move its cartons out before starting the next.</p></li>
            <li><?= icon('truck') ?><h3>Drive in the gap</h3><p class="mb-0">Between the two peaks, or early in the morning.</p></li>
            <li><?= icon('clipboard-check') ?><h3>Set up and sign</h3><p class="mb-0">Beds are fitted first, so you can sleep. Then you check the list.</p></li>
        </ol>
    </div>
</section>

<section class="section bg-light">
    <div class="container"><?= $htmlcontent4 ?></div>
</section>

<section class="section">
    <div class="container"><?= $htmlcontent5 ?></div>
</section>

<section class="section bg-light">
    <div class="container"><?= $htmlcontent6 ?></div>
</section>

<section class="section">
    <div class="container"><?= $htmlcontent7 ?></div>
</section>

<section class="section bg-light">
    <div class="container"><?= $htmlcontent8 ?></div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2><?= $city ?> shifting questions</h2>
            <p>Tap a question to read the answer. Not answered here? <a href="<?= site_url('contact') ?>">Send us your question</a>.</p>
        </div>
        <div class="row gx-3">
            <div class="col-lg-6">
                <details class="faq" name="faq" open>
                    <summary>What do packers and movers cost in <?= $city ?>?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>For a local move, roughly <?= $rates->range($rates->homes['1bhk']['local']) ?> for a 1BHK and <?= $rates->range($rates->homes['2bhk']['local']) ?> for a 2BHK, before GST.<?= $trip ? ' From Navi Mumbai, about ' . $rates->intercity($rates->homes['2bhk'], $trip[0]) . ' for a 2BHK.' : '' ?> Stairs, distance to the truck and the date decide the rest.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Your office is in Navi Mumbai. Do I pay extra for <?= $city ?>?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p><?= $trip ? 'The drive is already part of the price in the table above. There is no separate travel charge on top.' : 'No separate travel charge. A longer drive puts the job nearer the higher figure, because the day is longer.' ?></p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Can you shift at night?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes, if both societies agree. Many don't allow noise or lift use after 9 pm. Independent shops and offices are easier.</p></div>
                </details>
            </div>
            <div class="col-lg-6">
                <details class="faq" name="faq">
                    <summary>My building has no lift. Is it a problem?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>No, but tell us the floor. It needs more people and time, and a fridge or steel cupboard is charged for the stairs.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Can I book only a tempo and two helpers?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes. See <a href="<?= site_url('loading-unloading') ?>">loading and unloading</a>. You pack everything yourself, and we carry and drive.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Do you move pianos, safes or large idols?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Often, yes. Send photos with the size and the approximate weight. We check the stairs before saying yes.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>How many days before should I call?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>A week is comfortable<?= $trip ? ', ten days for a move from Navi Mumbai' : '' ?>. For the last weekend of a month, two weeks.</p></div>
                </details>
            </div>
        </div>
    </div>
</section>

<?php if ($nearbyCities): ?>
<section class="section bg-light">
    <div class="container">
        <?= $htmlcontent9 ?>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-2 g-md-3">
            <?php foreach ($nearbyCities as $slug => $name): ?>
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
<?php endif ?>

<?php if ($mapcontent): ?>
<section class="section">
    <div class="container"><?= $mapcontent ?></div>
</section>
<?php endif ?>
