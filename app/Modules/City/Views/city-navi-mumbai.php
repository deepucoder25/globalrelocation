<?php $rates = config('Rates') ?>
<div class="pagehead text-white">
    <div class="container">
        <div class="row gy-4 gx-lg-5 align-items-center">
            <div class="col-lg-7">
                <?= breadcrumb($crumbs) ?>
                <h1>Packers and movers in Navi Mumbai</h1>
                <p class="lead mb-0">Our office is in Sector 2A, Koparkhairane. We shift homes between the nodes, across the creek to Mumbai and Thane, and out to other cities.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="<?= site_url('contact') ?>" class="btn btn-primary" data-quote>Get a quote</a>
                    <?php if (site('phone')): ?><a href="<?= tel_link() ?>" class="btn btn-outline-light"><?= icon('telephone-fill') . ' ' . esc(site('phone')) ?></a><?php endif ?>
                </div>
            </div>
            <div class="col-lg-5"><div class="frame"><?= img('home-shifting-services', 'Living room with a sofa, plants and wooden floor', 'photo', false) ?></div></div>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Check the price of your move</h2>
            <p>You see the range at once. We don't ask for your phone number here.</p>
        </div>
        <?= view('Modules\Guides\Views\calculator') ?>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>House shifting charges in Navi Mumbai</h2>
            <p>Approximate prices with packing material, crew and vehicle. A local move means within Navi Mumbai, Mumbai and Thane. GST and insurance are extra.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">Home size</th><th scope="col">Local move</th><th scope="col">To Pune</th><th scope="col">To Nashik</th></tr></thead>
                <tbody>
                    <?php foreach ($rates->homeRows(['Pune', 'Nashik']) as $row): ?>
                    <tr><th scope="row"><?= $row[0] ?></th><td><?= $row[1] ?></td><td><?= $row[2] ?></td><td><?= $row[3] ?></td></tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>A move inside Koparkhairane or to Ghansoli is usually near the lower number. Kharghar to Borivali is near the higher one. The <a href="<?= site_url('packers-and-movers-charges') ?>">charges page</a> explains every extra.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">What we look at before giving a price</h2>
        <div class="panel prose">
            <p>Navi Mumbai was planned in nodes and sectors, and the homes differ a lot between them. A row house in Koparkhairane, a 4th floor CIDCO flat in Nerul and a tower in Kharghar can all be "2BHK" on paper. The work isn't the same.</p>
            <p>In the older low-rise buildings there is often no lift. The staircase may turn sharply, so a six-foot sofa has to be carried upright or the legs taken off. We ask you for a photo of the staircase. It takes a minute and tells us if two people can manage the fridge or if it needs four.</p>
            <p>In the towers, the lift is there but you have to book it. If three families are moving on the same Saturday, the crew waits. An early slot on a weekday is worth asking for.</p>
            <p>Row houses are the easiest to load, since the tempo can stand near the door. The trouble is usually the lane. If cars are parked on both sides, move yours the night before and leave the space for the truck.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Which vehicle will come?</h2>
            <p>We choose it from your list. If a mover names the truck before asking what you own, be careful.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">Vehicle</th><th scope="col">Usually enough for</th><th scope="col">Where it fits</th></tr></thead>
                <tbody>
                    <tr><th scope="row">Mini tempo, 7 ft</th><td>PG room, 1RK, a few items</td><td>Almost any lane and most gates</td></tr>
                    <tr><th scope="row">Pickup, 8 to 9 ft</th><td>1BHK with normal furniture</td><td class="wrap">Inner lanes of Koparkhairane and Ghansoli</td></tr>
                    <tr><th scope="row">14 ft truck</th><td>2BHK, or a light 3BHK</td><td class="wrap">Sector roads. Check the society gate for a height bar</td></tr>
                    <tr><th scope="row">17 to 19 ft truck</th><td>Full 3BHK or 4BHK</td><td class="wrap">Wide roads in Kharghar, Seawoods and Palm Beach side</td></tr>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>In a small lane, we sometimes keep the big truck on the main road and use a tempo to fill it. This shuttle is written in the quote.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Areas we cover in Navi Mumbai</h2>
            <p>With the thing we usually have to plan for in each group.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> Koparkhairane and Ghansoli</h3>
                    <p>We are based here. Row houses and low-rise blocks, tight parking in the inner lanes.</p>
                    <ul class="places list-unstyled mb-0"><li>Koparkhairane</li><li>Ghansoli</li><li>Bonkode</li><li>Talavali</li><li>Gothivali</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> Airoli and Rabale</h3>
                    <p>Office traffic on the Thane-Belapur Road in the morning and evening. Easy access to Mulund.</p>
                    <ul class="places list-unstyled mb-0"><li>Airoli</li><li>Diva Gaon</li><li>Rabale</li><li>Mindspace area</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> Vashi, Turbhe and Sanpada</h3>
                    <p>Busy markets and trucks around APMC. Early morning is best.</p>
                    <ul class="places list-unstyled mb-0"><li>Vashi</li><li>Turbhe</li><li>Sanpada</li><li>Juinagar</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> Nerul, Seawoods and Belapur</h3>
                    <p>A mix of older flats with stairs and newer towers with booked lifts.</p>
                    <ul class="places list-unstyled mb-0"><li>Nerul</li><li>Seawoods</li><li>CBD Belapur</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> Kharghar to Panvel</h3>
                    <p>High-rise societies with gate rules and deposits. A longer drive from the Vashi side.</p>
                    <ul class="places list-unstyled mb-0"><li>Kharghar</li><li>Kamothe</li><li>Kalamboli</li><li>Khanda Colony</li><li>New Panvel</li><li>Panvel</li><li>Taloja</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> Ulwe and Uran side</h3>
                    <p>Newer buildings. Check if the service lift is already working.</p>
                    <ul class="places list-unstyled mb-0"><li>Ulwe</li><li>Dronagiri</li><li>Uran</li></ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section navy">
    <div class="container">
        <div class="section-head"><h2>A normal 2BHK shifting day</h2></div>
        <ol class="steps list-unstyled mb-0">
            <li><?= icon('people') ?><h3>8 am: crew arrives</h3><p class="mb-0">They walk through the rooms with you and check the list.</p></li>
            <li><?= icon('box-seam') ?><h3>8:30: kitchen first</h3><p class="mb-0">Glass and crockery take the longest, so they start there.</p></li>
            <li><?= icon('tools') ?><h3>11 am: furniture</h3><p class="mb-0">Beds and wardrobes are opened, covered and moved near the door.</p></li>
            <li><?= icon('truck') ?><h3>12:30: loading</h3><p class="mb-0">Fridge and wardrobes first, then cartons by weight.</p></li>
            <li><?= icon('house-door') ?><h3>3 pm: new home</h3><p class="mb-0">Cartons go into the room written on them.</p></li>
            <li><?= icon('clipboard-check') ?><h3>5 pm: check and sign</h3><p class="mb-0">Beds are fitted. You check the fragile items and sign.</p></li>
        </ol>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>What the quote includes and what it doesn't</h2>
            <p>Most arguments on moving day are about the right-hand column. Read it before you pay the booking amount.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">Part of the job</th><th scope="col">Normally included</th><th scope="col">Charged separately</th></tr></thead>
                <tbody>
                    <tr><th scope="row">Packing</th><td class="wrap">Cartons, bubble wrap, corrugated sheet, film</td><td class="wrap">Wooden crate for glass tops or a big TV</td></tr>
                    <tr><th scope="row">Furniture</th><td class="wrap">Opening and fitting beds and dining tables</td><td class="wrap">Modular wardrobes, wall units, carpenter work</td></tr>
                    <tr><th scope="row">Carrying</th><td class="wrap">By lift, or the floors written in the quote</td><td class="wrap">Extra floors, long walk from gate to wing</td></tr>
                    <tr><th scope="row">Vehicle</th><td class="wrap">The truck named in the quote, with driver</td><td class="wrap">Waiting when the gate pass or lift isn't ready</td></tr>
                    <tr><th scope="row">Appliances</th><td>Packing and moving them</td><td class="wrap">AC removal and fitting, geyser, chimney</td></tr>
                    <tr><th scope="row">Society</th><td class="wrap">Crew names and vehicle number for the gate</td><td class="wrap">Deposit or shifting fee, which you pay to the society</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Gate pass, NOC and lift: ask your society</h2>
            <p>Do it a few days before. On the morning of the move, the watchman won't let a truck in because you promise to send the letter later.</p>
        </div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>Is an NOC needed?</strong> Tenants are often asked for a letter from the flat owner, and some societies want dues cleared first.</div></li>
            <li><?= icon('check2') ?><div><strong>Which hours are allowed?</strong> Many allow shifting from morning to early evening. Ask about Sundays separately.</div></li>
            <li><?= icon('check2') ?><div><strong>Is there a deposit or lift charge?</strong> Keep the receipt. You will need it to get the deposit back.</div></li>
            <li><?= icon('check2') ?><div><strong>Where can the truck stand?</strong> Inside near the wing, or outside the gate? This changes the labour.</div></li>
            <li><?= icon('check2') ?><div><strong>Is there a height bar?</strong> Many podium parkings have one. A 14 foot truck with a closed body will not pass under a low bar.</div></li>
            <li><?= icon('check2') ?><div><strong>How tall and deep is the lift?</strong> Measure it once. A double mattress needs about six and a half feet of height.</div></li>
            <li><?= icon('check2') ?><div><strong>Do they want the lift covered?</strong> Tell us. We bring sheets for the walls and the floor.</div></li>
            <li><?= icon('check2') ?><div><strong>Does the new society have the same rules?</strong> People check the old one and forget the new one.</div></li>
        </ul>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="row gy-4 gx-lg-5 flex-lg-row-reverse">
            <div class="col-lg-6"><div class="frame"><?= img('state/vashi-creek-navi-mumbai', 'Vashi creek with mangroves on both banks in Navi Mumbai', 'photo') ?></div></div>
            <div class="col-lg-6 prose py-lg-4">
                <h2>Shifting between Navi Mumbai, Mumbai and Thane</h2>
                <p>Many of these moves are about a job or a school. Someone rents near Andheri for work, then moves to Kharghar for a bigger flat. The distance is only 40 km, but the timing matters more than the distance.</p>
                <p>Mumbai limits heavy vehicles during the morning and evening peak. Smaller goods vehicles have different limits, and Thane and Navi Mumbai publish their own orders. We pick the vehicle and the start time after checking the current rule. Going from Navi Mumbai to the western suburbs, we like to load before noon. Coming the other way, the first lift slot of the day is the safest.</p>
                <p>If the goods don't fit in one small tempo, two trips may look cheaper than one bigger truck. Across the creek they usually aren't. The second trip runs into the evening traffic, and you are still carrying boxes at 11 pm.</p>
                <p>We have separate pages for <a href="<?= site_url('city/mumbai') ?>">Mumbai</a> and <a href="<?= site_url('city/thane') ?>">Thane</a>, because the buildings and roads there need a different plan.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Packing for a damp city</h2>
            <p>The creek is never far away here, and from June to September everything feels wet.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('house-door', 'icon-lg') ?><h3>Wooden furniture</h3></div>
                    <p class="mb-0">Cloth or foam first, film outside. Open it the same day, or moisture stays trapped and leaves white marks.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('boxes', 'icon-lg') ?><h3>Clothes and bedding</h3></div>
                    <p class="mb-0">Pack only when fully dry. Put a plastic liner in the carton during the rains.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('file-earmark-text', 'icon-lg') ?><h3>Books and papers</h3></div>
                    <p class="mb-0">Small cartons, never on the floor of the truck. Keep certificates with you.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('tools', 'icon-lg') ?><h3>Tools and cycles</h3></div>
                    <p class="mb-0">Wipe the metal with a little oil. Rust starts quickly near the creek.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('box-seam', 'icon-lg') ?><h3>Electronics</h3></div>
                    <p class="mb-0">A sealed cover inside the box. Let a TV or computer rest for an hour before you switch it on.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('truck', 'icon-lg') ?><h3>The walk to the truck</h3></div>
                    <p class="mb-0">This is where things get wet, not inside it. We keep a tarpaulin between the lobby and the truck.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">When to shift in Navi Mumbai</h2>
        <div class="panel prose">
            <p><strong>November to February</strong> is the easiest. It is dry, and a crew can work through the day without stopping for rain.</p>
            <p><strong>April and May</strong> are busy because of school admissions and transfers. Book two weeks ahead and start early, since it is hot by 11.</p>
            <p><strong>June to September</strong> needs a spare date. If your lane floods, tell us at booking. It is better to wait a day than to stand with a loaded truck in knee-deep water.</p>
            <p>In any month, the dates from the 28th to the 3rd go first. If your agreement lets you, shift between the 5th and the 25th on a weekday.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Choosing a mover: what to check here</h2>
            <p>Search online and you will get calls from ten companies in an hour. These questions will leave you with two or three.</p>
        </div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>Is there an office in Navi Mumbai?</strong> Ask for the address and go there, or at least look at the street view. Ours is in Koparkhairane.</div></li>
            <li><?= icon('check2') ?><div><strong>Did they ask about the floor and the gate?</strong> If not, the price will change on moving day.</div></li>
            <li><?= icon('check2') ?><div><strong>Is it their own crew?</strong> Or is the job being passed on? Ask who will be on the bill.</div></li>
            <li><?= icon('check2') ?><div><strong>Are the terms for waiting written down?</strong> A late lift slot is common in towers. Know the cost before.</div></li>
            <li><?= icon('check2') ?><div><strong>Do you get a numbered list?</strong> Count at loading, count again at delivery. Without a list, a missing carton is your word against theirs.</div></li>
        </ul>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">Cars and bikes</h2>
        <div class="panel prose">
            <p>Inside the city, drive your car and ride your bike. It costs nothing extra and you need them the next morning anyway.</p>
            <p>For another city, a bike can go in the same truck as the furniture. It is wrapped and tied standing up. A car goes on a carrier, which loads at a yard because a long trailer can't enter the sectors. Keep copies of the RC, insurance and PUC ready. Prices are on the <a href="<?= site_url('services/car-transport') ?>">car transport</a> and <a href="<?= site_url('services/bike-transport') ?>">bike transport</a> pages.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>From Navi Mumbai to other cities</h2>
            <p>Road distance is rounded. Prices are for a normal household, before GST.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">City</th><th scope="col">Distance</th><th scope="col">1 BHK</th><th scope="col">2 BHK</th><th scope="col">Truck time</th></tr></thead>
                <tbody>
                    <?php foreach (['Pune', 'Nashik', 'Surat', 'Ahmedabad', 'Goa', 'Hyderabad', 'Nagpur', 'Delhi'] as $city): ?>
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
            <p>Route guides: <a href="<?= site_url('route/mumbai-to-pune') ?>">Pune</a>, <a href="<?= site_url('route/mumbai-to-nashik') ?>">Nashik</a>, <a href="<?= site_url('route/mumbai-to-ahmedabad') ?>">Ahmedabad</a>, <a href="<?= site_url('route/mumbai-to-hyderabad') ?>">Hyderabad</a>, <a href="<?= site_url('route/mumbai-to-delhi') ?>">Delhi</a>.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">Business goods from the MIDC belt</h2>
        <div class="panel prose">
            <p>We also move cargo from Mahape, Pawane, Rabale, Turbhe and Taloja. Small lots go by <a href="<?= site_url('services/part-load') ?>">part load</a>. Bigger dispatches take a <a href="<?= site_url('services/full-truck-load') ?>">full truck</a>. If you have regular supplies to dealers in Mumbai or Pune, look at <a href="<?= site_url('services/business-logistics') ?>">business logistics</a>, where the rate is agreed for the month.</p>
            <p>For an office in Vashi, Mahape or Belapur, shifting is normally done on a weekend so that people can work on Monday. <a href="<?= site_url('services/office-relocation') ?>">Office relocation</a> explains how computers and files are handled.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>After you move: address changes to finish</h2>
            <p>Nobody enjoys this part. Do it in the first two weeks, while the papers are still in one folder.</p>
        </div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>Electricity.</strong> Look at the old bill in the new flat to see the supplier and the consumer number. Ask for a name change if you bought the flat.</div></li>
            <li><?= icon('check2') ?><div><strong>Piped gas.</strong> Book the connection or transfer early. The technician's visit can take several days.</div></li>
            <li><?= icon('check2') ?><div><strong>Rent agreement.</strong> In Maharashtra a leave and licence agreement has to be registered. Keep the copy, as banks and schools ask for it.</div></li>
            <li><?= icon('check2') ?><div><strong>Police tenant form.</strong> The owner normally submits tenant details to the police. Ask if it has been done.</div></li>
            <li><?= icon('check2') ?><div><strong>RTO.</strong> Navi Mumbai vehicles carry MH-43, and the Panvel side has MH-46. If you came from another part of Maharashtra, only the address on the RC changes.</div></li>
            <li><?= icon('check2') ?><div><strong>Aadhaar, bank and voter ID.</strong> Use the official websites. You don't need an agent.</div></li>
        </ul>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Navi Mumbai shifting questions</h2>
            <p>Tap a question to read the answer. Not answered here? <a href="<?= site_url('contact') ?>">Send us your question</a>.</p>
        </div>
        <div class="row gx-3">
            <div class="col-lg-6">
                <details class="faq" name="faq" open>
                    <summary>How much do packers and movers charge in Navi Mumbai?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>About <?= $rates->range($rates->homes['1bhk']['local']) ?> for a 1BHK, <?= $rates->range($rates->homes['2bhk']['local']) ?> for a 2BHK and <?= $rates->range($rates->homes['3bhk']['local']) ?> for a 3BHK. These are approximate and don't include GST.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Do you take small jobs inside Koparkhairane?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes. A single room, a fridge and a bed, or goods for a PG. A small tempo and two people are often enough.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Can I shift on a Sunday?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>We can work on Sundays if a crew is free. Check with both societies first, because many don't allow it.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Can I book for tomorrow?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Sometimes, for a small home on a weekday. Call instead of filling the form, so we can check right away.</p></div>
                </details>
            </div>
            <div class="col-lg-6">
                <details class="faq" name="faq">
                    <summary>Do you open and fit the AC?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>A technician can do it. Tell us at booking. Gas filling and new copper pipe, if needed, are extra.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>What if the new flat isn't ready?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>The goods can wait in <a href="<?= site_url('services/storage') ?>">storage</a> by the month. You pay for pickup, the monthly space and delivery.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Will the truck enter my society?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>It depends on the gate height and the society's rule. Send us a photo of the gate. If it can't enter, we plan more people or a smaller tempo.</p></div>
                </details>
                <?php if (site('address')): ?>
                <details class="faq" name="faq">
                    <summary>Where is your Navi Mumbai office?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p><?= esc(site('address')) ?>. Please call before coming.</p></div>
                </details>
                <?php endif ?>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head"><h2>Services in Navi Mumbai</h2></div>
        <?= view('Modules\Services\Views\service_cards', ['only' => ['home-shifting', 'packing-unpacking', 'loading-unloading', 'car-transport', 'storage']]) ?>
    </div>
</section>
