<?php $rates = config('Rates') ?>
<div class="pagehead text-white">
    <div class="container">
        <div class="row gy-4 gx-lg-5 align-items-center">
            <div class="col-lg-7">
                <?= breadcrumb($crumbs) ?>
                <h1>Packers and movers charges in Mumbai</h1>
                <p class="lead mb-0">What a move costs, what each line in a quote pays for, and which extras are fair. Use it to check our quote or anyone else's.</p>
            </div>
            <div class="col-lg-5"><div class="frame"><?= img('packers-and-movers-charges', 'Calculator, spectacles, coins and a notepad on a white table', 'photo', false) ?></div></div>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Local shifting charges in Mumbai, Navi Mumbai and Thane</h2>
            <p>Includes packing material, packing, loading, truck, unloading and basic furniture refitting. The lower figure is for light furniture, a lift and close parking.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">Home size</th><th scope="col">Price range</th><th scope="col">Usual vehicle</th><th scope="col">Crew</th></tr></thead>
                <tbody>
                    <tr><th scope="row">Few items / 1 RK</th><td><?= $rates->range($rates->homes['few']['local']) ?></td><td>Mini truck</td><td>2</td></tr>
                    <tr><th scope="row">1 BHK</th><td><?= $rates->range($rates->homes['1bhk']['local']) ?></td><td>8 foot pickup</td><td>3</td></tr>
                    <tr><th scope="row">2 BHK</th><td><?= $rates->range($rates->homes['2bhk']['local']) ?></td><td>14 foot truck</td><td>4</td></tr>
                    <tr><th scope="row">3 BHK</th><td><?= $rates->range($rates->homes['3bhk']['local']) ?></td><td>17 foot truck</td><td>5 to 6</td></tr>
                    <tr><th scope="row">4 BHK / villa</th><td><?= $rates->range($rates->homes['4bhk']['local']) ?></td><td>19 foot truck or two trips</td><td>6 to 8</td></tr>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>GST and insurance are extra. The figures are planning ranges. Your price is fixed after a survey.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Intercity shifting charges from Mumbai</h2>
            <p>The distance part of the bill grows with every kilometre, so a small home going far can cost more than a large one going near.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">Home size</th><th scope="col">Pune</th><th scope="col">Ahmedabad</th><th scope="col">Hyderabad</th><th scope="col">Chennai</th><th scope="col">Delhi</th></tr></thead>
                <tbody>
                    <?php foreach ($rates->homeRows(['Pune', 'Ahmedabad', 'Hyderabad', 'Chennai', 'Delhi'], false) as $row): ?>
                    <tr><th scope="row"><?= $row[0] ?></th><td><?= $row[1] ?></td><td><?= $row[2] ?></td><td><?= $row[3] ?></td><td><?= $row[4] ?></td><td><?= $row[5] ?></td></tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>Part load usually sits at the lower end, a dedicated truck in the upper half. See <a href="<?= site_url('services/intercity-shifting') ?>">intercity shifting</a> for the difference.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Car and bike transport charges</h2>
            <p>For vehicles in running condition with door pickup in Navi Mumbai, Mumbai or Thane.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">To</th><th scope="col">Distance</th><th scope="col">Bike or scooter</th><th scope="col">Car</th><th scope="col">Household goods transit</th></tr></thead>
                <tbody>
                    <?php foreach ($rates->vehicleRows(array_keys($rates->cities)) as $row): ?>
                    <tr><th scope="row"><?= $row[0] ?></th><td><?= $row[1] ?></td><td><?= $row[2] ?></td><td><?= $row[3] ?></td><td><?= $row[4] ?></td></tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>Vehicles on shared carriers take longer than the household truck. Transit days for vehicles are on the <a href="<?= site_url('services/car-transport') ?>">car transport</a> and <a href="<?= site_url('services/bike-transport') ?>">bike transport</a> pages.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">Where the money goes</h2>
        <div class="panel prose">
            <p>In a typical 2 BHK move inside the city, labour is usually the largest part: four people for about seven hours, with travel and food. The truck and diesel come next, then packing material. The rest covers the survey, the office, waiting time and margin.</p>
            <p>On a trip to Delhi the order changes. Freight becomes the biggest item by far.</p>
            <p>This tells you where you can save. For a local move, reduce labour: use the lift, shorten the carrying distance, pack soft items yourself. For a long move, reduce volume: each item you do not take saves space for 1,400 km.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Extra charges you may see</h2>
            <p>An extra is fair if it was discussed before moving day. These are the usual ones.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">Extra</th><th scope="col">Why it is charged</th><th scope="col">How to avoid it</th></tr></thead>
                <tbody>
                    <tr><th scope="row">Floor charge</th><td>Carrying by stairs, per floor</td><td class="wrap">Book the service lift for both homes</td></tr>
                    <tr><th scope="row">Long carry</th><td class="wrap">Truck parked far from the block</td><td class="wrap">Reserve parking near the entrance</td></tr>
                    <tr><th scope="row">Waiting</th><td class="wrap">Crew idle due to lift or gate delays</td><td>Get permissions a day before</td></tr>
                    <tr><th scope="row">AC removal and refitting</th><td class="wrap">Needs a technician and gas check</td><td>Use your own AC mechanic</td></tr>
                    <tr><th scope="row">Crating</th><td class="wrap">Carpenter and wood for one item</td><td>Keep the original TV carton</td></tr>
                    <tr><th scope="row">Small vehicle shuttle</th><td class="wrap">Large truck cannot enter the lane</td><td class="wrap">Tell us the lane width at the survey</td></tr>
                    <tr><th scope="row">Month end or weekend</th><td class="wrap">Trucks and crews are in short supply</td><td class="wrap">Choose a weekday between the 5th and the 25th</td></tr>
                    <tr><th scope="row">Storage in transit</th><td>New home not ready on arrival</td><td class="wrap">Keep one spare day between the two leases</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="row gy-4 gx-lg-5">
            <div class="col-lg-6"><div class="frame"><?= img('moving-cost-calculator', 'Person checking figures with a calculator beside a laptop', 'photo') ?></div></div>
            <div class="col-lg-6 prose py-lg-4">
                <h2>How GST appears on the bill</h2>
                <p>GST on a move depends on how the service is supplied. Pure goods transport by a registered transport agency is taxed at a lower rate than a full package that bundles packing, loading and transport. For the full package, 18 percent is the rate you will see on most bills.</p>
                <p>Ask three things. Is GST included in the quoted figure or added to it? What rate is applied? Will there be a proper tax invoice with the GSTIN and the service code? A mover who offers to "save the GST" is offering you a move without a bill, and without a bill you have no claim if something goes wrong.</p>
                <p>Tax rules change, so treat this as a guide and rely on the rate printed in your quote.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>How to read a quotation</h2>
            <p>Put two quotes side by side and look for these lines. If one is missing, ask.</p>
        </div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>Item list.</strong> Every large item by name, plus the number of cartons.</div></li>
            <li><?= icon('check2') ?><div><strong>Both addresses with floors.</strong> A quote that says only "Mumbai to Pune" can be reopened on moving day.</div></li>
            <li><?= icon('check2') ?><div><strong>Vehicle.</strong> Its size, and whether it is dedicated or shared.</div></li>
            <li><?= icon('check2') ?><div><strong>Packing material.</strong> Number of layers for cartons, and what is used for furniture.</div></li>
            <li><?= icon('check2') ?><div><strong>What is not included.</strong> A good quote has this list. A weak one leaves you to find out.</div></li>
            <li><?= icon('check2') ?><div><strong>Payment stages.</strong> How much at booking, at loading and at delivery.</div></li>
            <li><?= icon('check2') ?><div><strong>Insurance.</strong> Whether it is included, the premium and the declared value.</div></li>
            <li><?= icon('check2') ?><div><strong>Validity.</strong> Diesel and demand move prices. Two weeks is normal.</div></li>
        </ul>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">Why one quote is much lower than the others</h2>
        <div class="panel prose">
            <p>Suppose three movers look at the same 2 BHK going to Hyderabad. Two ask for around ₹25,000 and one asks for ₹14,000. The third has not found a cheaper way to buy diesel.</p>
            <p>One of these is usually true. The item list is shorter than your home. The truck is shared and nobody said so. Unloading is not included. Or the price is there to collect an advance, and a new one will be announced when your goods are on the truck. In that last case you have very little power, because the other side is holding your furniture.</p>
            <p>Ask the low bidder to write "final price, no additional charges for the listed items" on the quote. The answer tells you what you need to know. If it does happen to you, do not argue at the gate alone. Call the police control room, and the National Consumer Helpline on 1915.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head"><h2>Four ways to pay less without cutting corners</h2></div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('calendar-check', 'icon-lg') ?><h3>Move midweek, mid-month</h3></div>
                    <p class="mb-0">Crews are free and more open to a lower price.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('boxes', 'icon-lg') ?><h3>Take less</h3></div>
                    <p class="mb-0">Sell what is old or bulky. Exchange offers often take old appliances.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('box-seam', 'icon-lg') ?><h3>Pack the easy half</h3></div>
                    <p class="mb-0">Clothes, books and toys need no special skill.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('truck', 'icon-lg') ?><h3>Share the truck</h3></div>
                    <p class="mb-0">If your dates are flexible, part load can lower an intercity bill by a good margin.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Questions about charges</h2>
            <p>Tap a question to read the answer. Not answered here? <a href="<?= site_url('contact') ?>">Send us your question</a>.</p>
        </div>
        <div class="row gx-3">
            <div class="col-lg-6">
                <details class="faq" name="faq" open>
                    <summary>What is the charge for 2 BHK shifting in Mumbai?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p><?= $rates->range($rates->homes['2bhk']['local']) ?> for most homes, before GST. A heavily furnished flat on a higher floor without a lift costs more.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Is it cheaper to pack everything myself?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>It reduces the bill, because you save crew hours and material. You also take on the risk of breakage for what you packed, so leave glass and screens to the crew.</p></div>
                </details>
            </div>
            <div class="col-lg-6">
                <details class="faq" name="faq">
                    <summary>How much advance is normal?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>A small booking amount to reserve the truck. A request for half or more before packing begins deserves questions.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Do you charge by the hour?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Not for a full move. Labour-only jobs can be booked by the hour. See <a href="<?= site_url('services/loading-unloading') ?>">loading and unloading</a>.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Can the price change on moving day?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Only if the job changes: more items than listed, a broken lift, or a different address. The crew leader tells you the amount before doing the extra work.</p></div>
                </details>
            </div>
        </div>
    </div>
</section>
