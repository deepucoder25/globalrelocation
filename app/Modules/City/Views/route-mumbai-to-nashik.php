<?php
$rates = config('Rates');
[$km] = $rates->cities['Nashik'];
?>
<div class="pagehead text-white">
    <div class="container">
        <div class="row gy-4 gx-lg-5 align-items-center">
            <div class="col-lg-7">
                <?= breadcrumb($crumbs) ?>
                <h1>Mumbai to Nashik packers and movers</h1>
                <p class="lead mb-0">About 160 km from Navi Mumbai by NH 160. For a 1BHK, you can have morning tea in Mumbai and sleep in your own bed in Nashik.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="<?= site_url('contact') ?>" class="btn btn-primary" data-quote>Get a quote</a>
                    <?php if (site('phone')): ?><a href="<?= tel_link() ?>" class="btn btn-outline-light"><?= icon('telephone-fill') . ' ' . esc(site('phone')) ?></a><?php endif ?>
                </div>
            </div>
            <div class="col-lg-5"><div class="frame"><?= img('trucks-on-highway', 'Trucks moving on a highway in daylight', 'photo', false) ?></div></div>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Mumbai to Nashik shifting charges</h2>
            <p>Approximate prices with packing material, crew, vehicle, toll, loading and unloading.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">Load</th><th scope="col">Price range</th><th scope="col">Same day?</th></tr></thead>
                <tbody>
                    <tr><th scope="row">Few items / 1 RK</th><td><?= $rates->intercity($rates->homes['few'], $km) ?></td><td>Yes</td></tr>
                    <tr><th scope="row">1 BHK</th><td><?= $rates->intercity($rates->homes['1bhk'], $km) ?></td><td>Yes</td></tr>
                    <tr><th scope="row">2 BHK</th><td><?= $rates->intercity($rates->homes['2bhk'], $km) ?></td><td>Yes, if we start by 8 am</td></tr>
                    <tr><th scope="row">3 BHK</th><td><?= $rates->intercity($rates->homes['3bhk'], $km) ?></td><td>Better over two days</td></tr>
                    <tr><th scope="row">Bike or scooter</th><td><?= $rates->intercity($rates->vehicles['bike'], $km) ?></td><td class="wrap">With the furniture it costs less</td></tr>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>GST and insurance are not included. For stairs at both ends, check the <a href="<?= site_url('cost-calculator') ?>">calculator</a>.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">The road through Kasara</h2>
        <div class="panel prose">
            <p>From Navi Mumbai and Thane, the truck takes the Nashik highway at Majiwada, then Bhiwandi bypass, Shahapur, Kasara ghat and Igatpuri. The Samruddhi Mahamarg also runs near Igatpuri and Bhiwandi. Whether a truck uses it depends on the toll and where you live.</p>
            <p>Two places take time. The first is the stretch from Thane to Bhiwandi and Padgha, where godown trucks join all day. The second is Kasara ghat. In July and August there is fog, rain and sometimes a landslide, and trucks go down to walking speed.</p>
            <p>A loaded truck needs four to five hours. We like to be out of Thane by 1 pm. Leave at 4 and you are in the evening traffic at Bhiwandi, and the unloading will start at 10 at night.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Where we deliver in Nashik</h2>
            <p>Most buildings are lower than in Mumbai. Roads are wider, except in the old city.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> Gangapur Road and College Road</h3>
                    <p>Popular with families. Parking is easy in the side roads.</p>
                    <ul class="places list-unstyled mb-0"><li>Gangapur Road</li><li>College Road</li><li>Anandwalli</li><li>Savarkar Nagar</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> Indira Nagar and Pathardi</h3>
                    <p>Near the highway from Mumbai, so the truck reaches here first.</p>
                    <ul class="places list-unstyled mb-0"><li>Indira Nagar</li><li>Pathardi Phata</li><li>Wadala</li><li>Govind Nagar</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> CIDCO and Ambad</h3>
                    <p>Row houses and factory housing. Good for small trucks.</p>
                    <ul class="places list-unstyled mb-0"><li>CIDCO</li><li>Ambad</li><li>Trimurti Chowk</li><li>Satpur</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> Panchavati and old Nashik</h3>
                    <p>Narrow lanes near the ghats, and crowds on festival days.</p>
                    <ul class="places list-unstyled mb-0"><li>Panchavati</li><li>Raviwar Karanja</li><li>Dwarka</li><li>Adgaon</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> Nashik Road and Deolali</h3>
                    <p>The railway station side, 8 to 10 km from the centre.</p>
                    <ul class="places list-unstyled mb-0"><li>Nashik Road</li><li>Deolali Camp</li><li>Jail Road</li><li>Upnagar</li></ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">Who moves to Nashik, and what it means for the truck</h2>
        <div class="panel prose">
            <p>Some are retired couples selling a flat in Dombivli or Borivali and buying a bigger one near Gangapur Road. They carry thirty years of things. For them we suggest one free weekend for sorting before the survey. The loft usually decides the truck size.</p>
            <p>Some are families who keep a job in Mumbai and shift for the school and the space. They often move in two parts: main furniture first, the rest after a month. Tell us, and we will price both trips together.</p>
            <p>Then there are people joining a factory in Ambad or Satpur. One room, one bike, six cartons. A small tempo or a shared vehicle is enough, and it can go at two days' notice.</p>
            <p>A bigger flat doesn't need to be full on the first day. Take what you use. Buy the rest there.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Ways to bring the price down</h2>
            <p>On a short route, hours matter more than kilometres.</p>
        </div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>Pack clothes, books and toys yourself.</strong> We drop empty cartons a few days before if you ask at booking.</div></li>
            <li><?= icon('check2') ?><div><strong>Keep both lifts or stairs clear.</strong> Waiting is the most expensive thing on this trip.</div></li>
            <li><?= icon('check2') ?><div><strong>Choose a weekday.</strong> The highway is full of weekend cars on Friday evening and Saturday morning.</div></li>
            <li><?= icon('check2') ?><div><strong>Share a truck.</strong> If you have half a truck and three free days, ask about <a href="<?= site_url('services/part-load') ?>">part load</a>.</div></li>
            <li><?= icon('check2') ?><div><strong>Send the bike with the furniture.</strong> You pay for wrapping and space, not for a separate trip.</div></li>
        </ul>
    </div>
</section>

<section class="section navy">
    <div class="container">
        <div class="section-head"><h2>A same-day move, hour by hour</h2></div>
        <ol class="steps list-unstyled mb-0">
            <li><?= icon('people') ?><h3>7:30 am</h3><p class="mb-0">Crew reaches your home. Kitchen packing starts.</p></li>
            <li><?= icon('tools') ?><h3>10:30 am</h3><p class="mb-0">Furniture is opened and wrapped.</p></li>
            <li><?= icon('clipboard-check') ?><h3>12:30 pm</h3><p class="mb-0">Truck is loaded. You sign the list and take the LR copy.</p></li>
            <li><?= icon('truck') ?><h3>5:30 pm</h3><p class="mb-0">Truck reaches Nashik. The same crew unloads.</p></li>
            <li><?= icon('house-door') ?><h3>8 pm</h3><p class="mb-0">Beds are ready. You check fragile items and sign.</p></li>
        </ol>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="row gy-4 gx-lg-5">
            <div class="col-lg-6"><div class="frame"><?= img('packing-and-unpacking-services', 'Person closing a small carton on a glass table', 'photo') ?></div></div>
            <div class="col-lg-6 prose py-lg-4">
                <h2>Packing for a short but rough ride</h2>
                <p>People think that 160 km needs less packing. The ghat and the speed breakers don't agree. Glass, the TV and the mandir get the same layers as they would for Delhi.</p>
                <p>Where you can save is on soft things. Pillows, blankets and clothes can go in clean bags. Plastic tubs with lids are fine for kitchen steel. Plants can travel on this route if they are loaded last and unloaded first. Water them the day before and not in the morning.</p>
                <p>Open the cartons with milk, oil or pickle the same evening. One leaking jar can spoil a full box of clothes by the next day.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">Goods for Ambad, Satpur and Sinnar</h2>
        <div class="panel prose">
            <p>Factories in Nashik send and receive parts from Mumbai, Thane and the port every day. We handle single trips with a <a href="<?= site_url('services/full-truck-load') ?>">full truck</a> and smaller lots by part load. If you have a fixed weekly run, a monthly rate under <a href="<?= site_url('services/business-logistics') ?>">business logistics</a> is easier than asking for a price each time.</p>
            <p>Grapes, onions and other fresh produce need a ventilated or cooled vehicle and people who do this every season. We don't take those loads.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Mumbai to Nashik shifting questions</h2>
            <p>Tap a question to read the answer. Not answered here? <a href="<?= site_url('contact') ?>">Send us your question</a>.</p>
        </div>
        <div class="row gx-3">
            <div class="col-lg-6">
                <details class="faq" name="faq" open>
                    <summary>How much does it cost to shift a 1BHK to Nashik?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>About <?= $rates->intercity($rates->homes['1bhk'], $km) ?> before GST. A 2BHK is about <?= $rates->intercity($rates->homes['2bhk'], $km) ?>.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Will the same crew unload in Nashik?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes, in most cases. They go with the truck.</p></div>
                </details>
            </div>
            <div class="col-lg-6">
                <details class="faq" name="faq">
                    <summary>Do I have to change my vehicle number?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>No. It is the same state, so the number stays. Only the address on the RC should be updated.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Is Saturday a good day?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>It is a popular day, and that is the problem. The highway is slow and societies are strict. Take Tuesday to Thursday if you can.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Can you bring goods from Nashik to Mumbai?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes. Give us three or four days, so that a truck going back can be planned for you.</p></div>
                </details>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head"><h2>Services for this route</h2></div>
        <?= view('Modules\Services\Views\service_cards', ['only' => ['intercity-shifting', 'home-shifting', 'bike-transport', 'part-load', 'packing-unpacking']]) ?>
    </div>
</section>
