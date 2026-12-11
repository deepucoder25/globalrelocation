<?php
$rates = config('Rates');
[$km] = $rates->cities['Hyderabad'];
?>
<div class="pagehead text-white">
    <div class="container">
        <div class="row gy-4 gx-lg-5 align-items-center">
            <div class="col-lg-7">
                <?= breadcrumb($crumbs) ?>
                <h1>Mumbai to Hyderabad packers and movers</h1>
                <p class="lead mb-0">About 690 km through Pune and Solapur. Here are the prices, the days it takes and the papers you need for Telangana.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="<?= site_url('contact') ?>" class="btn btn-primary" data-quote>Get a quote</a>
                    <?php if (site('phone')): ?><a href="<?= tel_link() ?>" class="btn btn-outline-light"><?= icon('telephone-fill') . ' ' . esc(site('phone')) ?></a><?php endif ?>
                </div>
            </div>
            <div class="col-lg-5"><div class="frame"><?= img('state/mumbai-to-hyderabad-shifting', 'Charminar in Hyderabad seen from below against a grey sky', 'photo', false) ?></div></div>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Mumbai to Hyderabad shifting charges</h2>
            <p>Approximate prices for packing, transport, toll, loading and unloading. GST and insurance are not included.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">Load</th><th scope="col">Price range</th><th scope="col">Packing and loading time</th></tr></thead>
                <tbody>
                    <tr><th scope="row">Few items / 1 RK</th><td><?= $rates->intercity($rates->homes['few'], $km) ?></td><td>1 to 2 hours</td></tr>
                    <tr><th scope="row">1 BHK</th><td><?= $rates->intercity($rates->homes['1bhk'], $km) ?></td><td>3 to 4 hours</td></tr>
                    <tr><th scope="row">2 BHK</th><td><?= $rates->intercity($rates->homes['2bhk'], $km) ?></td><td>5 to 6 hours</td></tr>
                    <tr><th scope="row">3 BHK</th><td><?= $rates->intercity($rates->homes['3bhk'], $km) ?></td><td>7 to 9 hours</td></tr>
                    <tr><th scope="row">Bike or scooter</th><td><?= $rates->intercity($rates->vehicles['bike'], $km) ?></td><td>45 minutes</td></tr>
                    <tr><th scope="row">Car</th><td><?= $rates->intercity($rates->vehicles['car'], $km) ?></td><td>30 minutes</td></tr>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>If the bike goes in the same truck as your furniture, it costs less than the figure here. Add your floor and lift in the <a href="<?= site_url('cost-calculator') ?>">cost calculator</a>.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="row gy-4 gx-lg-5">
            <div class="col-lg-6"><div class="frame"><?= img('transit-insurance-goods-truck', 'Goods truck with a tarpaulin cover on a hill road', 'photo') ?></div></div>
            <div class="col-lg-6 prose py-lg-4">
                <h2>The route and the time it takes</h2>
                <p>The truck climbs the ghat to Pune, then follows NH 65 through Indapur and Solapur. After Solapur it passes Umarga and Zaheerabad and enters Hyderabad from the west, near Patancheru. That helps if you are moving to Kondapur or Gachibowli, because those areas come first.</p>
                <p>Driving time is about 16 to 20 hours for a loaded truck. Add rest, food and a possible wait at the city limits, and delivery on the third day is normal. The road after Pune is mostly flat and wide. The ghat is the slow part, so we prefer to cross it at night.</p>
                <p>A shared truck takes longer, usually five to eight days. It stops at a godown and may drop goods in Pune or Solapur first.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Where we deliver in Hyderabad</h2>
            <p>Ask your new society about weekday and weekend rules. Do it before you fix the loading date.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> West</h3>
                    <p>First stop from the Solapur side. Big communities with gate entry and lift slots.</p>
                    <ul class="places list-unstyled mb-0"><li>Gachibowli</li><li>Kondapur</li><li>Madhapur</li><li>HITEC City</li><li>Miyapur</li><li>Kukatpally</li><li>Nallagandla</li><li>Tellapur</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> Central</h3>
                    <p>Busy roads and low basements. The truck stands outside and goods are carried in.</p>
                    <ul class="places list-unstyled mb-0"><li>Banjara Hills</li><li>Jubilee Hills</li><li>Ameerpet</li><li>Begumpet</li><li>Somajiguda</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> South and east</h3>
                    <p>On the other side of the city. The Outer Ring Road saves time.</p>
                    <ul class="places list-unstyled mb-0"><li>Attapur</li><li>Shamshabad</li><li>LB Nagar</li><li>Dilsukhnagar</li><li>Uppal</li><li>Nagole</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> North and Secunderabad</h3>
                    <p>Some cantonment roads have their own hours for trucks.</p>
                    <ul class="places list-unstyled mb-0"><li>Secunderabad</li><li>Alwal</li><li>Kompally</li><li>Malkajgiri</li><li>Sainikpuri</li></ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">Full truck or shared truck?</h2>
        <div class="panel prose">
            <p>For a 2BHK or bigger, take a full truck. Your goods are lifted only twice and you know the day.</p>
            <p>For a 1BHK it depends on the date. Say you join on Monday and the landlord gives the keys on Saturday. Then a shared truck with a range of four days will trouble you. But if you are staying in a company guest house for two weeks, the cheaper option is fine.</p>
            <p>For a single room or a few items, sharing is almost always right. You pay for the space. Make sure each carton has your name and phone number on two sides, and count the packages when they are loaded.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>What to keep with you, not in the truck</h2>
            <p>Your goods will be away for two nights at least.</p>
        </div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>Papers:</strong> offer letter, ID, school transfer certificate, rent agreement and bank files.</div></li>
            <li><?= icon('check2') ?><div><strong>Medicines,</strong> and the prescription for each.</div></li>
            <li><?= icon('check2') ?><div><strong>Two or three sets of clothes,</strong> and one bedsheet per person.</div></li>
            <li><?= icon('check2') ?><div><strong>Laptop, chargers and an extension board.</strong> You will need them on the first evening.</div></li>
            <li><?= icon('check2') ?><div><strong>A steel glass, a kettle and some dry food.</strong> It saves you from ordering tea at midnight.</div></li>
            <li><?= icon('check2') ?><div><strong>Cash and jewellery.</strong> We don't carry these.</div></li>
        </ul>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">Taking a car or bike to Telangana</h2>
        <div class="panel prose">
            <p>You can drive a Maharashtra vehicle in Hyderabad with its present number. If it stays there for more than 12 months, the law asks you to register it in Telangana and pay road tax there. For that you need an NOC from your own RTO, for example Vashi if it is a Navi Mumbai number.</p>
            <p>Apply before you shift. If there is a loan on the vehicle, the bank's letter is needed as well. Road tax in Telangana for a newer car isn't small. For an old car, check the amount first and then decide if it is worth sending.</p>
            <p>You can read about packing and carrier types on the <a href="<?= site_url('services/car-transport') ?>">car transport</a> and <a href="<?= site_url('services/bike-transport') ?>">bike transport</a> pages.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">Old flats, new flats and the things that don't fit</h2>
        <div class="panel prose">
            <p>Homes in Mumbai are small, and furniture is often made to fit them: a wall bed, a folding table, a wardrobe cut to the exact height of the room. In a bigger flat in Hyderabad, some of it looks odd or can't be fixed to the wall.</p>
            <p>Before you pay to move a custom wardrobe, ask the carpenter if it can be opened and fitted again. If not, sell it with the flat or give it to the next tenant. On the other side, if you are going to a furnished flat, get a list from the owner. People have arrived with a second fridge and no place to keep it.</p>
            <p>If you can't decide yet, leave a few pieces in <a href="<?= site_url('services/storage') ?>">storage</a> and send them later.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Mumbai to Hyderabad shifting questions</h2>
            <p>Tap a question to read the answer. Not answered here? <a href="<?= site_url('contact') ?>">Send us your question</a>.</p>
        </div>
        <div class="row gx-3">
            <div class="col-lg-6">
                <details class="faq" name="faq" open>
                    <summary>How much does 2BHK shifting from Mumbai to Hyderabad cost?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>About <?= $rates->intercity($rates->homes['2bhk'], $km) ?> before GST. A 1BHK is about <?= $rates->intercity($rates->homes['1bhk'], $km) ?>.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>How long does it take?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Two to three days by full truck after loading. Five to eight days if the truck is shared.</p></div>
                </details>
            </div>
            <div class="col-lg-6">
                <details class="faq" name="faq">
                    <summary>Will I get the truck number?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes, after loading. It is also on your LR copy. Call the office if you want to know where the truck is.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Who unloads the goods in Hyderabad?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Usually a local team that meets the truck. They also fit the beds. The quote tells you what is included.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Do you move office goods on this route?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes. See <a href="<?= site_url('services/office-relocation') ?>">office relocation</a> for desks and computers, or <a href="<?= site_url('services/full-truck-load') ?>">full truck load</a> for stock.</p></div>
                </details>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head"><h2>Services for this route</h2></div>
        <?= view('Modules\Services\Views\service_cards', ['only' => ['intercity-shifting', 'car-transport', 'bike-transport', 'storage', 'part-load']]) ?>
    </div>
</section>
