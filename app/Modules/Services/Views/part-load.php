<?php $rates = config('Rates') ?>
<div class="pagehead text-white">
    <div class="container">
        <div class="row gy-4 gx-lg-5 align-items-center">
            <div class="col-lg-7">
                <?= breadcrumb($crumbs) ?>
                <h1>Part load transport from Mumbai</h1>
                <p class="lead mb-0">Twelve cartons do not need a truck of their own. They travel with other goods going the same way, and you pay for your share.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="<?= site_url('contact') ?>" class="btn btn-primary" data-quote>Get a quote</a>
                    <?php if (site('phone')): ?><a href="<?= tel_link() ?>" class="btn btn-outline-light"><?= icon('telephone-fill') . ' ' . esc(site('phone')) ?></a><?php endif ?>
                </div>
            </div>
            <div class="col-lg-5"><div class="frame"><?= img('cartons-handled-in-warehouse', 'Forklift carrying a pallet of sealed cartons in a warehouse', 'photo', false) ?></div></div>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <h2 class="mb-4">How part load works</h2>
        <div class="panel prose">
            <p>Your goods are picked up by a small vehicle and taken to a godown. There they are sorted by destination and loaded on a larger truck with goods from other senders. At the other end the process runs in reverse: the large truck is unloaded, and a small vehicle brings your cartons to the door.</p>
            <p>This explains both the low price and the longer time. You share the cost of the long trip with others. In return, your goods wait until the truck for that city is ready, and they are lifted several times instead of twice.</p>
            <p>Part load is right for anything from about three cartons to half a truck, when a day or two of difference does not matter. If the goods are fragile and large, or the date cannot move, compare it with a <a href="<?= site_url('services/full-truck-load') ?>">full truck load</a>. Above half a truck the two prices come close, and the direct truck is the safer choice.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head"><h2>Part load or full truck?</h2></div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">Question</th><th scope="col">Part load</th><th scope="col">Full truck</th></tr></thead>
                <tbody>
                    <tr><th scope="row">What do I pay for?</th><td>Weight or space used</td><td>The whole truck and the trip</td></tr>
                    <tr><th scope="row">Who else is on the truck?</th><td>Goods of other senders</td><td>Nobody</td></tr>
                    <tr><th scope="row">How often are goods lifted?</th><td>Several times</td><td>Twice</td></tr>
                    <tr><th scope="row">Is the delivery day fixed?</th><td>A range of days</td><td>Close to a fixed day</td></tr>
                    <tr><th scope="row">What packing is needed?</th><td>Strong cartons, straps, labels</td><td>Lighter packing can be enough</td></tr>
                    <tr><th scope="row">Best for</th><td>3 cartons to half a truck</td><td>Half a truck and above</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">Actual weight, volume weight and a worked example</h2>
        <div class="panel prose">
            <p>A truck can be full in two ways. Steel reaches the weight limit while the body is half empty. Cotton fills the body while the truck is still light. To be fair to both, transporters work out two weights and charge the higher one.</p>
            <p>The actual weight comes from the scale. The volume weight comes from the size: length x breadth x height in feet gives the cubic feet, and this is multiplied by a fixed number of kilos. The number differs between carriers, so ask which one is used.</p>
            <p>Take a carton of 60 x 45 x 45 cm. That is about 4.3 cubic feet. If the carrier counts 10 kg per cubic foot, its volume weight is 43 kg. If it holds books and weighs 48 kg on the scale, you pay for 48. If it holds cushions and weighs 9 kg, you still pay for 43. So do not ship air. A smaller carton for light goods can save more money than bargaining over the rate.</p>
            <p>There is also a minimum charge for each consignment. Pickup, papers and delivery cost about the same for one carton as for five, so sending goods together once a week is cheaper than sending one carton a day.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Usual part load time from Navi Mumbai</h2>
            <p>Counted from pickup to delivery at the door. A full truck to the same city is faster.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">City</th><th scope="col">Road distance</th><th scope="col">Part load time</th></tr></thead>
                <tbody>
                    <?php foreach (array_keys($rates->cities) as $city): ?>
                    <tr>
                        <th scope="row"><?= $city ?></th>
                        <td><?= 'about ' . $rates->cities[$city][0] . ' km' ?></td>
                        <td><?= $rates->cities[$city][0] > 1200 ? '7 to 12 days' : ($rates->cities[$city][0] > 600 ? '5 to 8 days' : '2 to 5 days') ?></td>
                    </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>For household items up to the size of a 1 RK, price ranges by city are on the <a href="<?= site_url('services/goods-transport') ?>">goods transport</a> page.</p>
        </div>
    </div>
</section>

<section class="section navy">
    <div class="container">
        <div class="section-head"><h2>From your door to theirs</h2></div>
        <ol class="steps list-unstyled mb-0">
            <li><?= icon('calculator') ?><h3>Measure</h3><p class="mb-0">Send the number of packages, with size and weight of each.</p></li>
            <li><?= icon('clipboard-check') ?><h3>Pickup</h3><p class="mb-0">We count the packages, check the packing and give you a consignment note.</p></li>
            <li><?= icon('boxes') ?><h3>Sorting</h3><p class="mb-0">Goods are grouped by destination at the godown.</p></li>
            <li><?= icon('truck') ?><h3>Long trip</h3><p class="mb-0">The shared truck leaves when the load for that city is ready.</p></li>
            <li><?= icon('house-door') ?><h3>Door delivery</h3><p class="mb-0">The receiver counts the packages and signs for them.</p></li>
        </ol>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Packing that survives a shared truck</h2>
            <p>Your carton may have somebody else's carton on top. Pack for that.</p>
        </div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>Use new five-layer cartons.</strong> A used carton has lost much of its strength, even when it looks fine.</div></li>
            <li><?= icon('check2') ?><div><strong>Keep each carton light.</strong> A carton that one person can lift is less likely to be dropped.</div></li>
            <li><?= icon('check2') ?><div><strong>Fill every gap.</strong> Press the closed lid. If it gives way, the next carton will push it in.</div></li>
            <li><?= icon('check2') ?><div><strong>Tape and then strap.</strong> Tape keeps dust out. Two plastic straps keep the carton together.</div></li>
            <li><?= icon('check2') ?><div><strong>Fix machines to a pallet</strong> with bolts or belts, and lock moving parts before that.</div></li>
            <li><?= icon('check2') ?><div><strong>Label two sides.</strong> Write sender, receiver, both phone numbers, and "3 of 12" so that a missing carton is noticed.</div></li>
            <li><?= icon('check2') ?><div><strong>Keep a photo of each package</strong> and a list of what is inside which one.</div></li>
        </ul>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="row gy-4 gx-lg-5">
            <div class="col-lg-6"><div class="frame"><?= img('packing-tips-cardboard-box', 'Closed brown carton on a table before dispatch', 'photo') ?></div></div>
            <div class="col-lg-6 prose py-lg-4">
                <h2>Papers, value and what to check at delivery</h2>
                <p>Business goods travel with a tax invoice or a delivery challan. Above ₹50,000 an e-way bill is generally needed, and for part load the vehicle number is updated when the goods move from the pickup van to the large truck. Private senders give a signed list with the description and value.</p>
                <p>Write the true value on the consignment note. If something goes wrong, the discussion starts from that figure. The legal liability of a carrier is limited, so take separate <a href="<?= site_url('transit-insurance') ?>">transit insurance</a> for anything you could not replace from your own pocket.</p>
                <p>At delivery, count first and sign second. If a carton is crushed, wet or opened, write it on the delivery copy before the vehicle leaves, take photos and call us the same day. A clean signature means the goods arrived in good order, and it is hard to argue against later.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Part load questions</h2>
            <p>Tap a question to read the answer. Not answered here? <a href="<?= site_url('contact') ?>">Send us your question</a>.</p>
        </div>
        <div class="row gx-3">
            <div class="col-lg-6">
                <details class="faq" name="faq" open>
                    <summary>What is the smallest load you take?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>One package is possible. Because of the minimum charge, a single small parcel is usually cheaper by courier.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Can I get an exact delivery date?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>No, only a range. If the date is fixed, book a <a href="<?= site_url('services/full-truck-load') ?>">full truck</a> or send the goods early and keep them in <a href="<?= site_url('services/storage') ?>">storage</a>.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Will my goods be mixed up with others?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Each package is counted and carries your labels and the consignment number. Clear labels on two sides are the best protection.</p></div>
                </details>
            </div>
            <div class="col-lg-6">
                <details class="faq" name="faq">
                    <summary>Can I send a fridge or a sofa?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes. They need a proper cover and a frame or extra cartons. We can do the packing: see <a href="<?= site_url('services/packing-unpacking') ?>">packing and unpacking</a>.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>What can I not send?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Fuel, gas, acids, alcohol, cash, jewellery, live animals and food that spoils.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Do you collect from several shops?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes, if they are in the same part of the city. Each pickup point adds a charge.</p></div>
                </details>
            </div>
        </div>
    </div>
</section>
