<?php $rates = config('Rates') ?>
<div class="pagehead text-white">
    <div class="container">
        <div class="row gy-4 gx-lg-5 align-items-center">
            <div class="col-lg-7">
                <?= breadcrumb($crumbs) ?>
                <h1>Where we work</h1>
                <p class="lead mb-0">One office in Koparkhairane, pickups across Navi Mumbai, Mumbai and Thane, and deliveries to cities all over India.</p>
            </div>
            <div class="col-lg-5"><div class="frame"><?= img('state/csmt-building-mumbai', 'Chhatrapati Shivaji Maharaj Terminus building in Mumbai', 'photo', false) ?></div></div>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>City and route pages</h2>
            <p>Each page has its own prices, distances and things to plan for.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('building', 'icon-lg') ?><h3><a href="<?= site_url('city/navi-mumbai') ?>" class="stretched-link">Packers and movers in Navi Mumbai</a></h3></div>
                    <p class="mb-0">Local shifting, node by node, with lift and stairs advice.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('building', 'icon-lg') ?><h3><a href="<?= site_url('city/mumbai') ?>" class="stretched-link">Packers and movers in Mumbai</a></h3></div>
                    <p class="mb-0">Truck hours, old buildings, and what to plan from Colaba to Borivali.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('building', 'icon-lg') ?><h3><a href="<?= site_url('city/thane') ?>" class="stretched-link">Packers and movers in Thane</a></h3></div>
                    <p class="mb-0">Ghodbunder Road towers, old Thane and the towns around it.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('truck', 'icon-lg') ?><h3><a href="<?= site_url('route/mumbai-to-nashik') ?>" class="stretched-link">Mumbai to Nashik</a></h3></div>
                    <p class="mb-0">About 160 km through Kasara ghat. Often done the same day.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('truck', 'icon-lg') ?><h3><a href="<?= site_url('route/mumbai-to-delhi') ?>" class="stretched-link">Mumbai to Delhi</a></h3></div>
                    <p class="mb-0">About 1,420 km. Four to six days with a full truck.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('truck', 'icon-lg') ?><h3><a href="<?= site_url('route/mumbai-to-pune') ?>" class="stretched-link">Mumbai to Pune</a></h3></div>
                    <p class="mb-0">About 130 km. Small homes can be shifted in a day.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('truck', 'icon-lg') ?><h3><a href="<?= site_url('route/mumbai-to-ahmedabad') ?>" class="stretched-link">Mumbai to Ahmedabad</a></h3></div>
                    <p class="mb-0">About 530 km on NH 48, with Surat and Vadodara on the way.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('truck', 'icon-lg') ?><h3><a href="<?= site_url('route/mumbai-to-hyderabad') ?>" class="stretched-link">Mumbai to Hyderabad</a></h3></div>
                    <p class="mb-0">About 690 km through Pune and Solapur.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">One office, and why we say so</h2>
        <div class="panel prose">
            <?php if (site('address')): ?>
            <p>Our address is <?= esc(site('address')) ?>. That is the only office we have listed, because it is the one you can walk into.</p>
            <?php endif ?>
            <p>You will find movers with a page for every town in India. Open a few and you will see the same text with the city name changed. Often there is no office there. The enquiry goes to a call centre, and the job is sold to a local transporter whose name you learn on moving day.</p>
            <p>We would rather be clear about it. Pickups from Navi Mumbai, Mumbai and Thane are planned from Koparkhairane. If you are in Kalyan, Bhiwandi, Panvel, Uran or Khopoli, call us. These places are close enough, and we can tell you on the phone if a vehicle is free on your date.</p>
            <p>For a pickup in another city, such as bringing your parents' house from Nagpur to Vashi, we need more notice. A truck has to be found at that end, so give us a week and a range of dates. If we can't do it well, we will say no.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Pickup areas</h2>
            <p>These are the places we get asked about most. If yours is missing, it doesn't mean we don't go there.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> Navi Mumbai</h3>
                    <p>Closest to the office, so the crew reaches early and travel cost stays low.</p>
                    <ul class="places list-unstyled mb-0"><li>Koparkhairane</li><li>Ghansoli</li><li>Rabale</li><li>Airoli</li><li>Vashi</li><li>Turbhe</li><li>Sanpada</li><li>Juinagar</li><li>Nerul</li><li>Seawoods</li><li>Belapur</li><li>Kharghar</li><li>Kamothe</li><li>Kalamboli</li><li>Panvel</li><li>Ulwe</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> Mumbai, eastern side</h3>
                    <p>Easy to reach over the Vashi or Airoli bridge if we start before the morning peak.</p>
                    <ul class="places list-unstyled mb-0"><li>Mankhurd</li><li>Govandi</li><li>Chembur</li><li>Kurla</li><li>Ghatkopar</li><li>Vikhroli</li><li>Powai</li><li>Bhandup</li><li>Mulund</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> Mumbai, western side and south</h3>
                    <p>Longer drive and more traffic limits. We keep the full day for these moves.</p>
                    <ul class="places list-unstyled mb-0"><li>Bandra</li><li>Andheri</li><li>Goregaon</li><li>Malad</li><li>Kandivali</li><li>Borivali</li><li>Dadar</li><li>Worli</li><li>Parel</li><li>Colaba</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> Thane district</h3>
                    <p>Big housing complexes in the city and godowns around Bhiwandi.</p>
                    <ul class="places list-unstyled mb-0"><li>Thane West</li><li>Majiwada</li><li>Ghodbunder Road</li><li>Kalwa</li><li>Mumbra</li><li>Dombivli</li><li>Kalyan</li><li>Bhiwandi</li></ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Cities we deliver to</h2>
            <p>Approximate road distance from Navi Mumbai and price ranges for a household move, before GST and insurance.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">City</th><th scope="col">Distance</th><th scope="col">1 BHK</th><th scope="col">2 BHK</th><th scope="col">Usual transit</th></tr></thead>
                <tbody>
                    <?php foreach (array_keys($rates->cities) as $city): ?>
                    <tr>
                        <th scope="row"><?= $city ?></th>
                        <td><?= $rates->cities[$city][0] . ' km' ?></td>
                        <td><?= $rates->intercity($rates->homes['1bhk'], $rates->cities[$city][0]) ?></td>
                        <td><?= $rates->intercity($rates->homes['2bhk'], $rates->cities[$city][0]) ?></td>
                        <td><?= $rates->cities[$city][1] ?></td>
                    </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>Going somewhere else? Enter the kilometres in the <a href="<?= site_url('cost-calculator') ?>">cost calculator</a>. Business cargo is priced by truck or by weight: see <a href="<?= site_url('services/full-truck-load') ?>">full truck load</a> and <a href="<?= site_url('services/part-load') ?>">part load</a>.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">Who unloads at the other end</h2>
        <div class="panel prose">
            <p>For Pune, Nashik and other short trips, the crew that packed your house usually travels with the truck and unloads it too.</p>
            <p>On long routes this isn't practical. Four people would spend a week on the road for three hours of work. So for Delhi or Kolkata, a local team meets the truck. Your quote says which arrangement applies. Either way, you deal with our office in Koparkhairane for delivery time, missing cartons or damage. You don't have to chase the other team.</p>
            <p>For business cargo, tell us who will unload. Many factories and dealers have their own labour. If they don't, we can add people at the destination and show the charge in the quote.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head"><h2>What to tell us when you call</h2></div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>Both addresses.</strong> The area is enough for a first price. We need the full address for the final quote.</div></li>
            <li><?= icon('check2') ?><div><strong>Floor and lift.</strong> At both ends. "3rd floor, no lift" saves a lot of confusion later.</div></li>
            <li><?= icon('check2') ?><div><strong>Big items.</strong> Bed, sofa, wardrobe, fridge, washing machine, dining table, and odd ones like a treadmill or mandir.</div></li>
            <li><?= icon('check2') ?><div><strong>For cargo: weight, size and number of packages.</strong> A photo of the stack helps.</div></li>
            <li><?= icon('check2') ?><div><strong>Date.</strong> Tell us if it can move by a day or two.</div></li>
            <li><?= icon('check2') ?><div><strong>Society or factory gate rules.</strong> Allowed hours, NOC, vehicle entry pass and lift booking.</div></li>
        </ul>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">Visiting the Koparkhairane office</h2>
        <div class="panel prose">
            <p>The office is in Sector 2A. Koparkhairane station is on the Trans-Harbour line between Thane and Vashi, and the Thane-Belapur Road runs past the node. You can show us photos of your home on your phone and go through the list across the table.</p>
            <p>It is a working office and people are often out on surveys. Call first. You can also do everything without coming: send a video of your rooms, get the quote on WhatsApp or email, and confirm from home. The map and timings are on the <a href="<?= site_url('contact') ?>">contact page</a>.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Questions about locations</h2>
            <p>Tap a question to read the answer. Not answered here? <a href="<?= site_url('contact') ?>">Send us your question</a>.</p>
        </div>
        <div class="row gx-3">
            <div class="col-lg-6">
                <details class="faq" name="faq" open>
                    <summary>Do you have an office in Mumbai city?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Our office is in Koparkhairane, Navi Mumbai. Crews travel from here for pickups in Mumbai and Thane.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Is shifting from Mumbai to Navi Mumbai a local move?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes. It is priced as a local move. Toll, if any, and the longer drive are included in the quote.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Can you bring my goods to Mumbai from another city?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Often, yes. It depends on getting a truck near you, so give us about a week and a range of dates.</p></div>
                </details>
            </div>
            <div class="col-lg-6">
                <details class="faq" name="faq">
                    <summary>Do you deliver to small towns?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes, if a truck can reach. If the road is narrow, the last part is done with a smaller vehicle and the cost is added to the quote.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Do you deliver outside India?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes. See <a href="<?= site_url('services/international') ?>">international shifting</a> for household goods and <a href="<?= site_url('services/import-export') ?>">import and export</a> for business cargo.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Do you pick up from MIDC areas?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes. Mahape, Pawane, Rabale, Turbhe and Taloja are all near us. Please arrange the gate pass for the vehicle.</p></div>
                </details>
            </div>
        </div>
    </div>
</section>
