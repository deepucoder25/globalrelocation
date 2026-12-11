<?php $rates = config('Rates') ?>
<div class="pagehead text-white">
    <div class="container">
        <div class="row gy-4 gx-lg-5 align-items-center">
            <div class="col-lg-7">
                <?= breadcrumb($crumbs) ?>
                <h1>Full truck load transport from Mumbai</h1>
                <p class="lead mb-0">One sender, one truck, one destination. Your goods are loaded once at your gate and unloaded once at the other end.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="<?= site_url('contact') ?>" class="btn btn-primary" data-quote>Get a quote</a>
                    <?php if (site('phone')): ?><a href="<?= tel_link() ?>" class="btn btn-outline-light"><?= icon('telephone-fill') . ' ' . esc(site('phone')) ?></a><?php endif ?>
                </div>
            </div>
            <div class="col-lg-5"><div class="frame"><?= img('transit-insurance-goods-truck', 'Loaded goods truck with a tarpaulin cover on a hill road', 'photo', false) ?></div></div>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <h2 class="mb-4">When a full truck makes sense</h2>
        <div class="panel prose">
            <p>A full truck load, or FTL, means the vehicle is yours for the trip. Nobody else's goods are on it, and it does not stop at a godown to collect more. You pay for the truck, not for each carton.</p>
            <p>People often think they need enough goods to fill the truck. They do not. A full truck is the better choice when the load is above half the truck, when the date is fixed, or when the goods should not be lifted more than twice. Glass panels, finished furniture, printed material for a launch and machines on a pallet all belong here, even if there is space left over.</p>
            <p>If your load is a few cartons or under about half a truck and the date is flexible, <a href="<?= site_url('services/part-load') ?>">part load transport</a> will cost less. If you are not sure, send us the weight and the three measurements of the stack. The answer is usually clear within a minute.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Choosing the truck</h2>
            <p>Body length and payload differ a little between makes. The last column shows what usually decides the choice.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">Truck</th><th scope="col">Payload</th><th scope="col">Typical load</th><th scope="col">Keep in mind</th></tr></thead>
                <tbody>
                    <tr><th scope="row">Mini truck, 7 ft</th><td>750 kg</td><td>Shop stock, one machine</td><td class="wrap">Goes into narrow lanes and most basements</td></tr>
                    <tr><th scope="row">Pickup, 8 to 9 ft</th><td>1.3 to 1.7 tonnes</td><td>Tiles, parts, paper</td><td class="wrap">Good for heavy goods that take little space</td></tr>
                    <tr><th scope="row">14 ft truck</th><td>3.5 to 4 tonnes</td><td class="wrap">Exhibition stall, furniture lot</td><td class="wrap">A common size for trips to nearby cities</td></tr>
                    <tr><th scope="row">17 to 19 ft truck</th><td>6 to 8 tonnes</td><td>Factory dispatch, drums, bags</td><td class="wrap">An open body lets a crane load from above</td></tr>
                    <tr><th scope="row">32 ft container</th><td>7 to 15 tonnes</td><td>Light cartons, white goods</td><td class="wrap">Closed and dry, but needs a wide road</td></tr>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>Open trucks are covered with a tarpaulin. For goods that cannot get damp at all, ask for a closed container body.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Distance and usual transit time from Navi Mumbai</h2>
            <p>For a truck that goes straight to the destination. Loading and unloading days are extra.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">Destination</th><th scope="col">Road distance</th><th scope="col">Usual transit</th></tr></thead>
                <tbody>
                    <?php foreach (array_keys($rates->cities) as $city): ?>
                    <tr>
                        <th scope="row"><?= $city ?></th>
                        <td><?= 'about ' . $rates->cities[$city][0] . ' km' ?></td>
                        <td><?= $rates->cities[$city][1] ?></td>
                    </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>Rain, festival traffic, checkposts and city entry timings can add a day. Ask us before booking if your date is tight.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>What the freight depends on</h2>
            <p>We do not print one rate per kilometre, because it would be wrong for most trips. These six things decide the figure.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('truck', 'icon-lg') ?><h3>Truck size and body</h3></div>
                    <p class="mb-0">A closed container costs more than an open truck of the same length.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('signpost-split', 'icon-lg') ?><h3>Route</h3></div>
                    <p class="mb-0">Cities with plenty of return goods are cheaper per kilometre than towns a truck leaves empty.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('boxes', 'icon-lg') ?><h3>Weight</h3></div>
                    <p class="mb-0">A heavy load uses more diesel, and anything above the legal payload needs a bigger truck.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('calendar-check', 'icon-lg') ?><h3>Date</h3></div>
                    <p class="mb-0">Trucks are harder to find at month end and before the big festivals.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('cash-stack', 'icon-lg') ?><h3>Tolls and entry fees</h3></div>
                    <p class="mb-0">The quote says whether they are inside the freight or paid on actuals.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('people', 'icon-lg') ?><h3>Loading labour</h3></div>
                    <p class="mb-0">You can use your own people, or add a crew from us at one end or both.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section navy">
    <div class="container">
        <div class="section-head"><h2>How a full truck booking runs</h2></div>
        <ol class="steps list-unstyled mb-0">
            <li><?= icon('telephone-fill') ?><h3>Details</h3><p class="mb-0">You send the goods, weight, size, both addresses and the date.</p></li>
            <li><?= icon('file-earmark-text') ?><h3>Quote</h3><p class="mb-0">We name the truck, the freight, the free waiting time and who loads.</p></li>
            <li><?= icon('truck') ?><h3>Placement</h3><p class="mb-0">The truck reports at your gate. You check the body and the number plate.</p></li>
            <li><?= icon('boxes') ?><h3>Loading</h3><p class="mb-0">Goods are counted in, tied and covered. Papers go to the driver.</p></li>
            <li><?= icon('clipboard-check') ?><h3>Delivery</h3><p class="mb-0">The receiver counts, signs and notes any damage.</p></li>
        </ol>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row gy-4 gx-lg-5">
            <div class="col-lg-6"><div class="frame"><?= img('goods-transport-services', 'White goods trucks parked in a line in a transport yard', 'photo') ?></div></div>
            <div class="col-lg-6 prose py-lg-4">
                <h2>Papers the driver must carry</h2>
                <p>For goods that are being sold, the driver carries a copy of the tax invoice. For goods that move without a sale, such as stock going to your own branch or a machine going for repair, a delivery challan does the job. In both cases there is a consignment note, which names the sender, the receiver and what is on the truck.</p>
                <p>An e-way bill is generally required when the value is above ₹50,000. The first part has the invoice details and the second part has the vehicle number. If the truck breaks down and the goods change vehicles, the number has to be updated before the second truck moves.</p>
                <p>The bill is valid for a limited time that depends on the distance. A truck that waits two days at your gate can run out of validity on the road, so generate it when loading is nearly finished and not days before. Your accountant can confirm the limits that apply to your goods and state.</p>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Before the truck reaches your gate</h2>
            <p>Many delays in full truck work happen while the truck is standing still. This short list prevents the usual ones.</p>
        </div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>Measure the approach.</strong> Note the width of the gate, hanging wires, low beams and where the truck can turn.</div></li>
            <li><?= icon('check2') ?><div><strong>Have the goods packed and counted.</strong> A truck that waits for the last twenty cartons is a truck you pay for.</div></li>
            <li><?= icon('check2') ?><div><strong>Decide the loading order.</strong> What comes out first must go in last, if there are two drops.</div></li>
            <li><?= icon('check2') ?><div><strong>Keep heavy goods low.</strong> Spread the weight, put light cartons on top and fill gaps so that nothing slides.</div></li>
            <li><?= icon('check2') ?><div><strong>Inspect the floor and roof.</strong> Look for nails, oil, and daylight through the roof of a closed body.</div></li>
            <li><?= icon('check2') ?><div><strong>Give the receiver the driver's number</strong> and tell them how many people they need for unloading.</div></li>
        </ul>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">Waiting time, and how to avoid paying for it</h2>
        <div class="panel prose">
            <p>A full truck quote includes some free time for loading and unloading. After that, a detention charge applies for the extra hours or days. The truck and driver could have been on the next trip, and that is what you pay for.</p>
            <p>Two things cause most of it. The first is a warehouse that takes delivery only by appointment, and nobody booked one. The second is reaching Mumbai or another big city in the morning, when heavy vehicles have to wait outside. Both can be planned for if you tell us early.</p>
            <p>If you load in Turbhe, Pawane, Mahape, Rabale or Taloja, check the queue at your own gate too. A 32 foot container that can't turn inside the plot will block the service road, and the traffic police won't wait for your loading to finish.</p>
            <p>If the goods are valuable, think about cover before loading and not after. A transporter's own liability is limited by law, and it can be far below the price of a machine or a truckload of electronics. Our page on <a href="<?= site_url('transit-insurance') ?>">transit insurance</a> explains what to ask for. If the goods have to wait for the receiver, they can go into <a href="<?= site_url('services/storage') ?>">storage</a> first.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Full truck load questions</h2>
            <p>Tap a question to read the answer. Not answered here? <a href="<?= site_url('contact') ?>">Send us your question</a>.</p>
        </div>
        <div class="row gx-3">
            <div class="col-lg-6">
                <details class="faq" name="faq" open>
                    <summary>Can the truck make two stops?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes. Give us both addresses and the order of unloading when you ask for the quote. A second stop adds time and a charge for it.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Can I share the truck to reduce the cost?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Then it becomes part load. See <a href="<?= site_url('services/part-load') ?>">part load transport</a>, where you pay only for the space or weight you use.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>How early should I book?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>One to three days for common sizes. For a 32 foot container, or a dispatch at month end, call as early as you can.</p></div>
                </details>
            </div>
            <div class="col-lg-6">
                <details class="faq" name="faq">
                    <summary>What if I have goods coming back?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Tell us at booking. A round trip can be priced better than two single trips.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>What happens if the load is heavier than I said?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>We do not load above the payload on the registration papers. The truck has to be changed, so please give the real weight.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Can I use this for a house move?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>You can, but a house needs packing and furniture work too. <a href="<?= site_url('services/intercity-shifting') ?>">Intercity shifting</a> includes those.</p></div>
                </details>
            </div>
        </div>
    </div>
</section>
