<?php
$rates = config('Rates');
[$km] = $rates->cities['Delhi'];
?>
<div class="pagehead text-white">
    <div class="container">
        <div class="row gy-4 gx-lg-5 align-items-center">
            <div class="col-lg-7">
                <?= breadcrumb($crumbs) ?>
                <h1>Mumbai to Delhi packers and movers</h1>
                <p class="lead mb-0">About 1,420 km by road. On a trip this long, freight is the biggest part of the bill, so what you leave behind saves real money.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="<?= site_url('contact') ?>" class="btn btn-primary" data-quote>Get a quote</a>
                    <?php if (site('phone')): ?><a href="<?= tel_link() ?>" class="btn btn-outline-light"><?= icon('telephone-fill') . ' ' . esc(site('phone')) ?></a><?php endif ?>
                </div>
            </div>
            <div class="col-lg-5"><div class="frame"><?= img('relocation-and-logistics-truck', 'Red goods truck on an open highway under a blue sky', 'photo', false) ?></div></div>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Mumbai to Delhi shifting charges</h2>
            <p>Approximate door to door prices with packing, toll, loading and unloading. GST and insurance are extra.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">Load</th><th scope="col">Price range</th><th scope="col">Better choice</th></tr></thead>
                <tbody>
                    <tr><th scope="row">Few items / 1 RK</th><td><?= $rates->intercity($rates->homes['few'], $km) ?></td><td>Shared truck</td></tr>
                    <tr><th scope="row">1 BHK</th><td><?= $rates->intercity($rates->homes['1bhk'], $km) ?></td><td class="wrap">Shared truck, if dates are flexible</td></tr>
                    <tr><th scope="row">2 BHK</th><td><?= $rates->intercity($rates->homes['2bhk'], $km) ?></td><td>Full truck</td></tr>
                    <tr><th scope="row">3 BHK</th><td><?= $rates->intercity($rates->homes['3bhk'], $km) ?></td><td>Full truck</td></tr>
                    <tr><th scope="row">Bike or scooter</th><td><?= $rates->intercity($rates->vehicles['bike'], $km) ?></td><td>With your household goods</td></tr>
                    <tr><th scope="row">Car</th><td><?= $rates->intercity($rates->vehicles['car'], $km) ?></td><td>Car carrier</td></tr>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>Use the <a href="<?= site_url('cost-calculator') ?>">cost calculator</a> to add floors. For this distance, each extra cupboard matters more than the floor you live on.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">Four to six days: what happens on the way</h2>
        <div class="panel prose">
            <p>The truck leaves in the evening after loading. It goes up NH 48 through Surat, Vadodara, Udaipur or Ratlam, and Jaipur. Some drivers take the new Delhi-Mumbai Expressway where it is open. A loaded truck covers 350 to 450 km in a day, with rest.</p>
            <p>With a full truck, four to six days is normal from loading to delivery. If somebody promises three, ask if there are two drivers.</p>
            <p>A shared truck takes seven to twelve days. It waits for other loads, stops at a godown and may drop goods in Jaipur or Gurugram first. You get a lower price and a range of dates, not one date.</p>
            <p>Carry what you need for a week. Not two nights, a full week: clothes, medicines, one set of utensils, papers, and something for the children to do.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Where we deliver in Delhi NCR</h2>
            <p>Delhi, Haryana and Uttar Pradesh have separate rules. Give us the full address, not only "Delhi".</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> South and West Delhi</h3>
                    <p>Builder floors with narrow stairs and locked colony gates at night.</p>
                    <ul class="places list-unstyled mb-0"><li>Saket</li><li>Malviya Nagar</li><li>Vasant Kunj</li><li>Dwarka</li><li>Janakpuri</li><li>Rajouri Garden</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> North and East Delhi</h3>
                    <p>Busy markets. A smaller vehicle may be needed for the last part.</p>
                    <ul class="places list-unstyled mb-0"><li>Rohini</li><li>Pitampura</li><li>Model Town</li><li>Laxmi Nagar</li><li>Mayur Vihar</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> Gurugram</h3>
                    <p>Towers with gate apps and lift slots. The truck comes in from the Jaipur side, so this is the first stop.</p>
                    <ul class="places list-unstyled mb-0"><li>DLF Phases</li><li>Golf Course Road</li><li>Sohna Road</li><li>New Gurugram</li><li>Manesar</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> Noida and Ghaziabad</h3>
                    <p>Large societies and wide roads. The truck goes around Delhi by the expressway.</p>
                    <ul class="places list-unstyled mb-0"><li>Noida</li><li>Greater Noida West</li><li>Indirapuram</li><li>Vaishali</li><li>Raj Nagar Extension</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> Faridabad</h3>
                    <p>Independent houses and new sectors.</p>
                    <ul class="places list-unstyled mb-0"><li>Faridabad</li><li>Greater Faridabad</li><li>Ballabhgarh</li></ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="row gy-4 gx-lg-5">
            <div class="col-lg-6"><div class="frame"><?= img('trucks-on-highway', 'Goods trucks on a highway in daylight', 'photo') ?></div></div>
            <div class="col-lg-6 prose py-lg-4">
                <h2>Truck entry and winter pollution rules</h2>
                <p>Trucks can't enter most of Delhi in the daytime. They come in late at night and have to be out or parked by morning. So your goods may reach the city at 6 pm and your door the next morning, often in a smaller vehicle. This isn't a delay. It is how deliveries in Delhi work.</p>
                <p>From October to January there is one more thing. When the air gets very bad, the authorities stop some trucks from entering, based on fuel type and registration. It can happen with one day's notice. If you are shifting in those months, keep two or three extra days in your plan and don't return the keys of your temporary place too early.</p>
                <p>Delivery in Gurugram or Noida isn't affected in the same way, because the truck doesn't have to cross the city.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">Check your car and bike before sending them</h2>
        <div class="panel prose">
            <p>Delhi and the NCR have age rules. Diesel vehicles older than 10 years and petrol vehicles older than 15 have faced bans and fuel restrictions there, and the rule has gone back and forth in court. Look up the present position before you pay for transport. Sending a 2014 diesel car to Dwarka can turn out to be a costly mistake.</p>
            <p>If the vehicle is fine, ask for the NOC at your RTO in Maharashtra before leaving. You need it to register in Delhi, Haryana or UP if the vehicle stays beyond 12 months. Choose the right state on the form. A Gurugram address is Haryana, not Delhi.</p>
            <p>Carrier types, papers and inspection are explained under <a href="<?= site_url('services/car-transport') ?>">car transport</a> and <a href="<?= site_url('services/bike-transport') ?>">bike transport</a>.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>What to take and what to leave</h2>
            <p>At this distance a 2BHK costs more than a good bed and a fridge together. So choose.</p>
        </div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>Take:</strong> solid wood, a good mattress, a fridge or washing machine under five years old, kitchen things, books you read.</div></li>
            <li><?= icon('check2') ?><div><strong>Leave:</strong> plywood wardrobes, old coolers, plastic chairs, steel racks, curtains cut for Mumbai windows.</div></li>
            <li><?= icon('check2') ?><div><strong>Think about:</strong> the AC. Removing, sending and fitting it can cost half the price of a new one.</div></li>
            <li><?= icon('check2') ?><div><strong>You will need:</strong> heaters, quilts and a geyser. Delhi winters surprise people who come from Mumbai. Keep space or money for them.</div></li>
            <li><?= icon('check2') ?><div><strong>Sell early.</strong> Two weeks before, not on the last evening when the buyer knows you have no choice.</div></li>
        </ul>
    </div>
</section>

<section class="section navy">
    <div class="container">
        <div class="section-head"><h2>A plan for three weeks</h2></div>
        <ol class="steps list-unstyled mb-0">
            <li><?= icon('search') ?><h3>Week one</h3><p class="mb-0">Make the list, get a video survey and compare two or three quotes.</p></li>
            <li><?= icon('calendar-check') ?><h3>Week two</h3><p class="mb-0">Book the date. Apply for NOC, school papers and the society letter.</p></li>
            <li><?= icon('box-seam') ?><h3>Last three days</h3><p class="mb-0">Sell or give away. Pack the week's bag.</p></li>
            <li><?= icon('truck') ?><h3>Loading day</h3><p class="mb-0">Check the list, take the LR copy and the truck number.</p></li>
            <li><?= icon('house-door') ?><h3>In Delhi</h3><p class="mb-0">Share the gate rules and be present to count the goods.</p></li>
        </ol>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">Business goods to Delhi</h2>
        <div class="panel prose">
            <p>This is one of the busiest cargo routes in the country, so trucks are easy to find most of the month. A <a href="<?= site_url('services/full-truck-load') ?>">full truck</a> from Bhiwandi or Taloja takes three to five days. <a href="<?= site_url('services/part-load') ?>">Part load</a> takes longer, and the delivery point is often a transport area such as Sanjay Gandhi Transport Nagar unless you ask for door delivery.</p>
            <p>If your dispatches to Delhi are regular, ask for a fixed rate for the route. The <a href="<?= site_url('services/business-logistics') ?>">business logistics</a> page shows how that works.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Mumbai to Delhi shifting questions</h2>
            <p>Tap a question to read the answer. Not answered here? <a href="<?= site_url('contact') ?>">Send us your question</a>.</p>
        </div>
        <div class="row gx-3">
            <div class="col-lg-6">
                <details class="faq" name="faq" open>
                    <summary>How much does 2BHK shifting from Mumbai to Delhi cost?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>About <?= $rates->intercity($rates->homes['2bhk'], $km) ?> before GST. A 1BHK is about <?= $rates->intercity($rates->homes['1bhk'], $km) ?>.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>How many days will it take?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Four to six days by full truck. Seven to twelve by shared truck.</p></div>
                </details>
            </div>
            <div class="col-lg-6">
                <details class="faq" name="faq">
                    <summary>Is insurance needed?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>It isn't compulsory. For 1,400 km we suggest at least the basic cover. See <a href="<?= site_url('transit-insurance') ?>">transit insurance</a>.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Can I send my goods by train?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes, as railway parcel from station to station. You arrange packing, drop and pickup yourself. It suits a bike or a few boxes, not a house.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Who unloads in Delhi?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Usually a local team that meets the truck. It is included when the quote says door to door.</p></div>
                </details>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head"><h2>Services for this route</h2></div>
        <?= view('Modules\Services\Views\service_cards', ['only' => ['intercity-shifting', 'car-transport', 'bike-transport', 'packing-unpacking', 'full-truck-load']]) ?>
    </div>
</section>
