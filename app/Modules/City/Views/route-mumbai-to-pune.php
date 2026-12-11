<?php
$rates = config('Rates');
[$km] = $rates->cities['Pune'];
?>
<div class="pagehead text-white">
    <div class="container">
        <div class="row gy-4 gx-lg-5 align-items-center">
            <div class="col-lg-7">
                <?= breadcrumb($crumbs) ?>
                <h1>Mumbai to Pune packers and movers</h1>
                <p class="lead mb-0">About 130 km from our Koparkhairane office. A small home can be packed, moved and unloaded the same day if both buildings allow it.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="<?= site_url('contact') ?>" class="btn btn-primary" data-quote>Get a quote</a>
                    <?php if (site('phone')): ?><a href="<?= tel_link() ?>" class="btn btn-outline-light"><?= icon('telephone-fill') . ' ' . esc(site('phone')) ?></a><?php endif ?>
                </div>
            </div>
            <div class="col-lg-5"><div class="frame"><?= img('intercity-shifting-services', 'Multi-lane highway at night lit by street lamps', 'photo', false) ?></div></div>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Mumbai to Pune shifting charges</h2>
            <p>Approximate door to door prices with packing material, labour, toll, loading and unloading.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">Load</th><th scope="col">Price range</th><th scope="col">Can it be done in one day?</th></tr></thead>
                <tbody>
                    <tr><th scope="row">Few items / 1 RK</th><td><?= $rates->intercity($rates->homes['few'], $km) ?></td><td>Yes</td></tr>
                    <tr><th scope="row">1 BHK</th><td><?= $rates->intercity($rates->homes['1bhk'], $km) ?></td><td>Yes, with an early start</td></tr>
                    <tr><th scope="row">2 BHK</th><td><?= $rates->intercity($rates->homes['2bhk'], $km) ?></td><td class="wrap">Usually, if both lifts are booked</td></tr>
                    <tr><th scope="row">3 BHK</th><td><?= $rates->intercity($rates->homes['3bhk'], $km) ?></td><td>Plan for two days</td></tr>
                    <tr><th scope="row">Bike or scooter</th><td><?= $rates->intercity($rates->vehicles['bike'], $km) ?></td><td>Yes, with household goods</td></tr>
                    <tr><th scope="row">Car</th><td><?= $rates->intercity($rates->vehicles['car'], $km) ?></td><td>It is simpler to drive it</td></tr>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>GST and insurance are separate. The starting point is Navi Mumbai, so a pickup in Borivali or Colaba adds some distance and time. For your own floor and lift, use the <a href="<?= site_url('cost-calculator') ?>">calculator</a>.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">Same day or next day?</h2>
        <div class="panel prose">
            <p>It looks like a short trip, and it is. But the drive is only part of the day. Packing a 2BHK takes four to five hours. A loaded truck needs around four hours on the road, sometimes more. Then there are two to three hours of unloading.</p>
            <p>So a same-day move works if the crew starts at 7 or 8 am and the Pune society lets you use the lift till evening. Many close lift use for shifting at 6 pm. If that is the case, pack and load on day one and deliver the next morning. You may pay a small charge for holding the truck overnight, but you won't have your sofa sitting in a parking lot at 9 pm.</p>
            <p>For a 3BHK we suggest two days from the start. Sleep at a friend's place or keep one mattress and a fan aside.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">The road: Expressway, old highway and the ghat</h2>
        <div class="panel prose">
            <p>From Navi Mumbai, trucks go past Kalamboli and join the Mumbai-Pune Expressway or the old NH 48. Both climb the Khandala ghat near Lonavala, and that is where time gets lost. On Friday evenings, long weekends and rainy days, the traffic can stand still there.</p>
            <p>Heavy vehicles have their own lanes and speed limits on the ghat section, and the police sometimes stop them for a few hours on busy holiday weekends. If you can choose, shift on a Tuesday or a Wednesday. Try not to plan a truck on the Saturday of a long weekend.</p>
            <p>In July and August the ghat gets very heavy rain. We use a closed vehicle or a double tarpaulin, and mattresses get a full plastic cover.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Where we deliver in Pune</h2>
            <p>The western side is the easiest, because the highway comes in there.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> West Pune</h3>
                    <p>Closest to the highway. Many high-rise societies with move-in fees and lift slots.</p>
                    <ul class="places list-unstyled mb-0"><li>Hinjawadi</li><li>Wakad</li><li>Baner</li><li>Balewadi</li><li>Bavdhan</li><li>Pashan</li><li>Aundh</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> Pimpri-Chinchwad</h3>
                    <p>Housing and factories together. Wider roads, so bigger trucks are easier.</p>
                    <ul class="places list-unstyled mb-0"><li>Pimpri</li><li>Chinchwad</li><li>Ravet</li><li>Nigdi</li><li>Bhosari</li><li>Moshi</li><li>Chakan</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> East Pune</h3>
                    <p>Across the city from the highway. Add an hour or more in the evening.</p>
                    <ul class="places list-unstyled mb-0"><li>Kharadi</li><li>Viman Nagar</li><li>Wagholi</li><li>Hadapsar</li><li>Magarpatta</li><li>Koregaon Park</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> Central and south</h3>
                    <p>Old lanes in the Peths and little parking. A small tempo may be needed at the end.</p>
                    <ul class="places list-unstyled mb-0"><li>Kothrud</li><li>Shivajinagar</li><li>Deccan</li><li>Katraj</li><li>Kondhwa</li><li>Sinhagad Road</li></ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Saving money on this route</h2>
            <p>Because the distance is short, labour and packing are a bigger part of the bill than diesel.</p>
        </div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>Pack your own clothes and books.</strong> It can cut an hour or two of work. Leave the kitchen glass to us.</div></li>
            <li><?= icon('check2') ?><div><strong>Ask for a return truck.</strong> Vehicles go empty on this route often. If your date is flexible, the price may come down.</div></li>
            <li><?= icon('check2') ?><div><strong>Book lifts at both ends.</strong> Four people waiting for a lift for two hours is money you pay for nothing.</div></li>
            <li><?= icon('check2') ?><div><strong>Avoid the 30th and the 1st.</strong> Everybody's agreement ends on the same day.</div></li>
            <li><?= icon('check2') ?><div><strong>Drive the car yourself.</strong> For 150 km, a carrier makes little sense. The bike can go with the furniture.</div></li>
        </ul>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="row gy-4 gx-lg-5">
            <div class="col-lg-6"><div class="frame"><?= img('packing-tips-cardboard-box', 'Closed brown carton on a table before a move', 'photo') ?></div></div>
            <div class="col-lg-6 prose py-lg-4">
                <h2>PG rooms, students and people with a new job</h2>
                <p>Many people who shift to Pune are moving one room, not a house. If you have a bed, a table, a cooler and eight cartons, you don't need a 14 foot truck. A small tempo can do it in half a day, or the goods can share a vehicle with another load.</p>
                <p>Sharing is cheaper, but the delivery can take two or three days. Keep your laptop, certificates and a week of clothes with you.</p>
                <p>If your company is paying, ask what papers HR wants before you book. It is usually a quote, a GST invoice in the company's name and a payment receipt. Changing the name on a bill later is a nuisance for both sides.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">Business goods between Mumbai and Pune</h2>
        <div class="panel prose">
            <p>Factories in Rabale, Mahape and Taloja send parts and packed goods to Chakan, Bhosari and Ranjangaon all week. For one or two pallets, take <a href="<?= site_url('services/part-load') ?>">part load</a>. For a full dispatch, book a <a href="<?= site_url('services/full-truck-load') ?>">full truck</a> and ask for an early morning placement.</p>
            <p>If goods come back the same day, such as rejected parts or empty crates, tell us first. A round trip can be priced better than two one-way trips. When goods worth more than ₹50,000 are moving, keep the e-way bill ready before loading ends.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Mumbai to Pune shifting questions</h2>
            <p>Tap a question to read the answer. Not answered here? <a href="<?= site_url('contact') ?>">Send us your question</a>.</p>
        </div>
        <div class="row gx-3">
            <div class="col-lg-6">
                <details class="faq" name="faq" open>
                    <summary>How much does it cost to shift a 2BHK from Mumbai to Pune?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>About <?= $rates->intercity($rates->homes['2bhk'], $km) ?>, before GST. A higher floor without a lift or a month-end date can take it up.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Can the same crew unload in Pune?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>On this route, yes, in most cases. They travel with the truck.</p></div>
                </details>
            </div>
            <div class="col-lg-6">
                <details class="faq" name="faq">
                    <summary>Is toll included?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes, for the household prices on this page. The written quote will say so.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Do I need an NOC for my bike in Pune?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>No. Both cities are in Maharashtra, so the registration stays valid. You may want to update the address with the RTO.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Can I travel in the truck?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>We don't advise it. There is no safe seat for a family. A bus or train will get you there earlier.</p></div>
                </details>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head"><h2>Services people book on this route</h2></div>
        <?= view('Modules\Services\Views\service_cards', ['only' => ['intercity-shifting', 'home-shifting', 'bike-transport', 'part-load', 'storage']]) ?>
    </div>
</section>
