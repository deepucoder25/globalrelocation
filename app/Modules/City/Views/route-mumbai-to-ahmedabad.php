<?php
$rates = config('Rates');
[$km] = $rates->cities['Ahmedabad'];
?>
<div class="pagehead text-white">
    <div class="container">
        <div class="row gy-4 gx-lg-5 align-items-center">
            <div class="col-lg-7">
                <?= breadcrumb($crumbs) ?>
                <h1>Mumbai to Ahmedabad packers and movers</h1>
                <p class="lead mb-0">About 530 km on NH 48, with Vapi, Surat and Vadodara on the way. A full truck normally takes two to three days, door to door.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="<?= site_url('contact') ?>" class="btn btn-primary" data-quote>Get a quote</a>
                    <?php if (site('phone')): ?><a href="<?= tel_link() ?>" class="btn btn-outline-light"><?= icon('telephone-fill') . ' ' . esc(site('phone')) ?></a><?php endif ?>
                </div>
            </div>
            <div class="col-lg-5"><div class="frame"><?= img('state/sabarmati-river-ahmedabad', 'Sabarmati riverfront in Ahmedabad seen from above', 'photo', false) ?></div></div>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Mumbai to Ahmedabad shifting charges</h2>
            <p>Approximate prices with packing, toll, loading and unloading. GST and insurance are extra.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">Load</th><th scope="col">Full truck or share</th><th scope="col">Price range</th></tr></thead>
                <tbody>
                    <tr><th scope="row">Few items / 1 RK</th><td>Shared truck</td><td><?= $rates->intercity($rates->homes['few'], $km) ?></td></tr>
                    <tr><th scope="row">1 BHK</th><td>Either one</td><td><?= $rates->intercity($rates->homes['1bhk'], $km) ?></td></tr>
                    <tr><th scope="row">2 BHK</th><td>Full truck is better</td><td><?= $rates->intercity($rates->homes['2bhk'], $km) ?></td></tr>
                    <tr><th scope="row">3 BHK</th><td>Full truck</td><td><?= $rates->intercity($rates->homes['3bhk'], $km) ?></td></tr>
                    <tr><th scope="row">Bike or scooter</th><td>With goods or shared</td><td><?= $rates->intercity($rates->vehicles['bike'], $km) ?></td></tr>
                    <tr><th scope="row">Car</th><td>On a car carrier</td><td><?= $rates->intercity($rates->vehicles['car'], $km) ?></td></tr>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>The lower figure is for light furniture and easy access. Your final price comes after we see the list on video or at home.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">How the two to three days are spent</h2>
        <div class="panel prose">
            <p>Day one goes into packing and loading. The truck usually leaves in the evening. It goes through Ghodbunder Road or the Bhiwandi side to NH 48, then past Manor, Vapi, Surat, Bharuch and Vadodara.</p>
            <p>This is one of the busiest truck roads in the country. Road work and long queues near Vasai, Surat and the river bridges at Bharuch are common. A driver who says he will finish it in nine hours is thinking of a car. With rest stops, a loaded truck takes 12 to 16 hours.</p>
            <p>So the goods reach on day two or on the morning of day three. If it is a shared truck with drops in Surat or Vadodara, give it three to six days. We tell you the expected range when you book, and you can call the office for the truck's position.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head"><h2>Where we deliver in Ahmedabad and nearby</h2></div>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> West Ahmedabad</h3>
                    <p>New towers and wide roads. Ask the society about move-in hours.</p>
                    <ul class="places list-unstyled mb-0"><li>Bopal</li><li>South Bopal</li><li>Satellite</li><li>Prahlad Nagar</li><li>Thaltej</li><li>Bodakdev</li><li>Vejalpur</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> North and Gandhinagar side</h3>
                    <p>Easy for bigger trucks from the SG Highway.</p>
                    <ul class="places list-unstyled mb-0"><li>Gota</li><li>Chandkheda</li><li>Motera</li><li>GIFT City</li><li>Gandhinagar</li><li>Sargasan</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> Central and old city</h3>
                    <p>Pols and narrow lanes. Goods are moved to a small vehicle or a handcart for the last part.</p>
                    <ul class="places list-unstyled mb-0"><li>Navrangpura</li><li>Ellisbridge</li><li>Paldi</li><li>Maninagar</li><li>Kalupur</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> East and industrial areas</h3>
                    <p>Factories, godowns and workers' housing.</p>
                    <ul class="places list-unstyled mb-0"><li>Naroda</li><li>Odhav</li><li>Vatva</li><li>Nikol</li><li>Vastral</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> Cities on the way</h3>
                    <p>Delivery is possible on the same trip.</p>
                    <ul class="places list-unstyled mb-0"><li>Vapi</li><li>Valsad</li><li>Surat</li><li>Bharuch</li><li>Ankleshwar</li><li>Vadodara</li><li>Anand</li></ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="row gy-4 gx-lg-5">
            <div class="col-lg-6"><div class="frame"><?= img('packing-and-unpacking-services', 'Person closing a small carton on a glass table', 'photo') ?></div></div>
            <div class="col-lg-6 prose py-lg-4">
                <h2>Packing for heat and dust</h2>
                <p>From April to June it is very hot inside a closed truck. Candles, lipsticks and some glues melt. Aerosol cans are not safe. Keep these out of the cartons. If a medicine needs a fridge, carry it in a small ice box yourself.</p>
                <p>Dust is the other thing. We tape all the edges of a carton, not just the middle. The TV and the computer get a sealed cover inside the box.</p>
                <p>If you have a wooden mandir, a marble top or a glass dining table, ask for a wooden crate. It costs extra, but these pieces don't survive a bad pothole with only bubble wrap around them.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Papers for Gujarat</h2>
            <p>You are crossing a state border, so keep copies ready one day before loading.</p>
        </div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>Signed item list</strong> with a line saying these are used household goods and not for sale.</div></li>
            <li><?= icon('check2') ?><div><strong>Photo ID copy</strong> of the person whose goods are moving.</div></li>
            <li><?= icon('check2') ?><div><strong>LR copy.</strong> Check the name, both addresses and the vehicle number before the truck leaves.</div></li>
            <li><?= icon('check2') ?><div><strong>Bills for new items.</strong> A sealed AC or TV may need its invoice with it.</div></li>
            <li><?= icon('check2') ?><div><strong>Vehicle papers.</strong> RC, insurance and PUC copies for a car or bike.</div></li>
            <li><?= icon('check2') ?><div><strong>NOC, if you will stay.</strong> A vehicle kept in Gujarat for more than 12 months needs a new registration there. Ask for the NOC at your RTO before you leave Mumbai. It is a hard job from 500 km away.</div></li>
        </ul>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">Does it make sense to take everything?</h2>
        <div class="panel prose">
            <p>On this route, a 2BHK moves for roughly the price of one good fridge or a bit more. So taking most of your furniture is fine. But be honest about the weak pieces. A particle board wardrobe that has been opened twice before may not stand straight a third time. Old coolers, broken chairs and steel racks take up space and you pay for each foot.</p>
            <p>Make three lists: take, sell, give away. Do it a week before the survey. Your price will come from the first list only.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">Cargo from Navi Mumbai to Gujarat</h2>
        <div class="panel prose">
            <p>This road also carries a lot of business goods: textiles, chemicals, medicines, machine parts and paper. From Turbhe, Taloja or Bhiwandi, a <a href="<?= site_url('services/full-truck-load') ?>">full truck</a> can be loaded in the evening and reach Surat the next morning. Smaller lots go by <a href="<?= site_url('services/part-load') ?>">part load</a> and take longer.</p>
            <p>We don't carry fuel, acids or gas. Some other chemicals need a special vehicle and a trained driver. Send us the product name and the safety sheet first, and we will tell you if we can take it.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Mumbai to Ahmedabad shifting questions</h2>
            <p>Tap a question to read the answer. Not answered here? <a href="<?= site_url('contact') ?>">Send us your question</a>.</p>
        </div>
        <div class="row gx-3">
            <div class="col-lg-6">
                <details class="faq" name="faq" open>
                    <summary>What does a 1BHK move from Mumbai to Ahmedabad cost?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>About <?= $rates->intercity($rates->homes['1bhk'], $km) ?> before GST, depending on the furniture, floor and date.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>How many days does it take?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Two to three days with a full truck, including packing. Three to six days with a shared truck.</p></div>
                </details>
            </div>
            <div class="col-lg-6">
                <details class="faq" name="faq">
                    <summary>Can you deliver in Surat or Vadodara?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes. Both are on the way, and the price is based on the shorter distance.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Should I send my car by carrier?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>You can drive it in a day. A carrier is useful if nobody is free to drive, or if you are travelling by train with the family. See <a href="<?= site_url('services/car-transport') ?>">car transport</a>.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Will the same crew come to Ahmedabad?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>For a full truck, sometimes. Often a local team unloads. Your quote will mention it.</p></div>
                </details>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head"><h2>Services for this route</h2></div>
        <?= view('Modules\Services\Views\service_cards', ['only' => ['intercity-shifting', 'packing-unpacking', 'car-transport', 'bike-transport', 'full-truck-load']]) ?>
    </div>
</section>
