<?php $rates = config('Rates') ?>
<div class="pagehead text-white">
    <div class="container">
        <div class="row gy-4 gx-lg-5 align-items-center">
            <div class="col-lg-7">
                <?= breadcrumb($crumbs) ?>
                <h1>Goods transport services in Mumbai</h1>
                <p class="lead mb-0">For shop stock, machines, exhibition material or one sofa that has to reach Nashik. Choose the right vehicle and you stop paying for air.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="<?= site_url('contact') ?>" class="btn btn-primary" data-quote>Get a quote</a>
                    <?php if (site('phone')): ?><a href="<?= tel_link() ?>" class="btn btn-outline-light"><?= icon('telephone-fill') . ' ' . esc(site('phone')) ?></a><?php endif ?>
                </div>
            </div>
            <div class="col-lg-5"><div class="frame"><?= img('goods-transport-services', 'Line of white trucks parked in a yard on a sunny day', 'photo', false) ?></div></div>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Vehicle sizes and what fits in them</h2>
            <p>Capacities vary a little by make and body. Use these to work out which vehicle to ask for.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">Vehicle</th><th scope="col">Load area</th><th scope="col">Payload</th><th scope="col">Good for</th></tr></thead>
                <tbody>
                    <tr><th scope="row">Three-wheeler</th><td>5 to 6 ft</td><td>about 500 kg</td><td class="wrap">A fridge, a few cartons, shop deliveries</td></tr>
                    <tr><th scope="row">Mini truck (Ace type)</th><td>7 ft</td><td>750 kg</td><td class="wrap">1 RK, a cot and mattress, small stock</td></tr>
                    <tr><th scope="row">Pickup (Bolero type)</th><td>8 to 9 ft</td><td>1.3 to 1.7 tonnes</td><td>1 BHK, machinery parts, tiles</td></tr>
                    <tr><th scope="row">14 foot truck</th><td>14 ft</td><td>3.5 to 4 tonnes</td><td class="wrap">2 BHK, exhibition stalls, furniture lots</td></tr>
                    <tr><th scope="row">17 to 19 foot truck</th><td>17 to 19 ft</td><td>6 to 8 tonnes</td><td>3 BHK, factory goods</td></tr>
                    <tr><th scope="row">32 foot container</th><td>32 ft</td><td>7 to 15 tonnes</td><td class="wrap">Large villas, bulk stock, light bulky cargo</td></tr>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>Check both volume and weight. Pillows fill a truck long before they reach its payload. Floor tiles do the opposite.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">Part load, full load and how each is charged</h2>
        <div class="panel prose">
            <p>With a full truck you pay for the vehicle and the trip, whether you fill it or not. It goes directly from your door to the destination. This is right for large loads, fixed dates and goods that should not be handled twice. More on this: <a href="<?= site_url('services/full-truck-load') ?>">full truck load</a>.</p>
            <p>With part load you pay for the space or the weight you use. The truck collects from several senders, so it takes longer and goods may pass through a godown. It suits anything from three cartons up to about half a truck. More on this: <a href="<?= site_url('services/part-load') ?>">part load transport</a>.</p>
            <p>Transporters compare actual weight with volumetric weight and charge the higher one. A large but light item, such as a foam mattress, is billed by its size. Measure length, breadth and height before you ask for a price, because "one sofa" can mean anything between 25 and 90 cubic feet.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Indicative part load charges for small consignments</h2>
            <p>For household items up to the size of a 1 RK, with pickup in Navi Mumbai, Mumbai or Thane and delivery at the other end.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">To</th><th scope="col">Distance</th><th scope="col">Price range</th><th scope="col">Transit</th></tr></thead>
                <tbody>
                    <?php foreach (['Pune', 'Nashik', 'Surat', 'Ahmedabad', 'Hyderabad', 'Chennai', 'Delhi', 'Kolkata'] as $city): ?>
                    <tr>
                        <th scope="row"><?= $city ?></th>
                        <td><?= $rates->cities[$city][0] . ' km' ?></td>
                        <td><?= $rates->intercity($rates->homes['few'], $rates->cities[$city][0]) ?></td>
                        <td><?= $rates->cities[$city][0] > 1200 ? '7 to 12 days' : ($rates->cities[$city][0] > 600 ? '5 to 8 days' : '2 to 5 days') ?></td>
                    </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>Commercial goods are priced by weight, packing and the value declared, so send us the details for a separate quote.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="row gy-4 gx-lg-5 flex-lg-row-reverse">
            <div class="col-lg-6"><div class="frame"><?= img('transit-insurance-goods-truck', 'Indian goods truck covered with a tarpaulin on a hill road', 'photo') ?></div></div>
            <div class="col-lg-6 prose py-lg-4">
                <h2>Papers for commercial goods</h2>
                <p>A truck carrying goods for sale needs a tax invoice or a delivery challan, and the transporter's consignment note. When the value is above ₹50,000, an e-way bill is generally required for interstate movement. Either the sender, the receiver or the transporter generates it on the government portal, and the vehicle number has to be updated if the goods change trucks.</p>
                <p>Limits for movement within a state can differ, so ask your accountant about the current position in Maharashtra. An e-way bill is valid for a fixed time based on distance, and it must be extended if the truck is delayed.</p>
                <p>If you are a private person sending a used item, a signed declaration with the description and value is normally enough. Do not describe new goods as used to avoid paperwork. The driver is stopped, the truck is held, and the penalty usually costs more than the tax.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Pack for a godown, not for your living room</h2>
            <p>Part load goods are lifted several times by people who do not know what is inside.</p>
        </div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>Use a new five-layer carton</strong> and tape all the joints, not only the middle one.</div></li>
            <li><?= icon('check2') ?><div><strong>Strap heavy cartons</strong> with plastic belts so there is something to hold.</div></li>
            <li><?= icon('check2') ?><div><strong>Palletise machines.</strong> A pallet lets a forklift do the lifting and keeps the base dry.</div></li>
            <li><?= icon('check2') ?><div><strong>Put two labels on each package</strong> with names, phone numbers and "1 of 6" style counts.</div></li>
            <li><?= icon('check2') ?><div><strong>Cover for rain.</strong> Even in a closed truck, goods get wet while they are being loaded.</div></li>
            <li><?= icon('check2') ?><div><strong>Photograph everything</strong> with the labels visible, before pickup.</div></li>
        </ul>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head"><h2>Loads we are often asked to carry</h2></div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('boxes', 'icon-lg') ?><h3>Shop and e-commerce stock</h3></div>
                    <p class="mb-0">Regular runs within the city or a one-time transfer between godowns.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('tools', 'icon-lg') ?><h3>Small machines</h3></div>
                    <p class="mb-0">Printers, compressors, bakery ovens and tailoring units, fixed to a pallet.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('building', 'icon-lg') ?><h3>Exhibition material</h3></div>
                    <p class="mb-0">Timed delivery to the venue, and collection on the last night.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('house-door', 'icon-lg') ?><h3>Furniture from a shop</h3></div>
                    <p class="mb-0">Pickup from the seller, delivery to your floor and assembly if needed.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('file-earmark-text', 'icon-lg') ?><h3>Office records</h3></div>
                    <p class="mb-0">Sealed cartons to a branch or to storage.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('people', 'icon-lg') ?><h3>Events and weddings</h3></div>
                    <p class="mb-0">Gifts, vessels and decor that have to reach another town by a set date.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">Truck entry timings in Mumbai and Navi Mumbai</h2>
        <div class="panel prose">
            <p>Heavy vehicles can't enter Mumbai in the morning and evening peak. Since 1 February 2026 the barred hours have been 8 to 11 am and 5 to 9 pm, and South Mumbai is limited to the night for heavy vehicles. Navi Mumbai and Thane issue their own orders. We check what applies on your date before we send a truck.</p>
            <p>For a factory in Rabale or Taloja, this is only a question of dispatch time. For a shop in Crawford Market or Masjid Bunder, it decides the vehicle. A 14 foot truck can stay in Navi Mumbai while two small tempos carry the goods in.</p>
            <p>Tell us about the loading point in detail: the width of the lane, height limits, dock timings, and whether a security gate needs the driver's licence in advance. Ten minutes on the phone saves hours of waiting, and waiting is charged after a free period in this business.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">What we do not transport</h2>
        <div class="panel prose">
            <p>Explosives, fuel, gas, acids, alcohol, tobacco without permits, livestock, currency, and anything that is illegal to possess or sell. Perishable food needs a temperature-controlled vehicle, which is a different trade, and we will tell you so.</p>
            <p>For high-value goods, declare the true value and take cover for it. A carrier's own liability under the law is limited and depends on what was declared. The <a href="<?= site_url('transit-insurance') ?>">transit insurance</a> page goes into this. If you are moving a full house instead of goods, the <a href="<?= site_url('services/home-shifting') ?>">home shifting</a> service includes packing and furniture work and is usually better value than hiring a truck alone.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Goods transport questions</h2>
            <p>Tap a question to read the answer. Not answered here? <a href="<?= site_url('contact') ?>">Send us your question</a>.</p>
        </div>
        <div class="row gx-3">
            <div class="col-lg-6">
                <details class="faq" name="faq" open>
                    <summary>Can I send a single item to another city?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes, as part load. A packed sofa, fridge or treadmill can go this way. There is a minimum charge, because pickup costs the same for one item or five.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Do you provide labour for loading?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes. You can book the truck alone or with a crew. See <a href="<?= site_url('services/loading-unloading') ?>">loading and unloading</a>.</p></div>
                </details>
            </div>
            <div class="col-lg-6">
                <details class="faq" name="faq">
                    <summary>How do I follow my consignment?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Use the consignment note number and call our office. For full trucks you also receive the driver's contact.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Do you offer monthly contracts?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>For regular routes within Maharashtra, yes. Share the expected trips per month and the vehicle size. See <a href="<?= site_url('services/business-logistics') ?>">business logistics</a>.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Who pays for waiting and detention?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>The free time is written in the quote. After that the hourly or daily rate applies, and it is paid by whoever caused the wait.</p></div>
                </details>
            </div>
        </div>
    </div>
</section>
