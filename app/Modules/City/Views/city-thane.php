<?php $rates = config('Rates') ?>
<div class="pagehead text-white">
    <div class="container">
        <div class="row gy-4 gx-lg-5 align-items-center">
            <div class="col-lg-7">
                <?= breadcrumb($crumbs) ?>
                <h1>Packers and movers in Thane</h1>
                <p class="lead mb-0">From a tower on Ghodbunder Road to a third-floor flat in Naupada. We come from Koparkhairane, just down the Thane-Belapur Road.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="<?= site_url('contact') ?>" class="btn btn-primary" data-quote>Get a quote</a>
                    <?php if (site('phone')): ?><a href="<?= tel_link() ?>" class="btn btn-outline-light"><?= icon('telephone-fill') . ' ' . esc(site('phone')) ?></a><?php endif ?>
                </div>
            </div>
            <div class="col-lg-5"><div class="frame"><?= img('living-room-after-shifting', 'Grey sofa with cushions in a sunlit living room', 'photo', false) ?></div></div>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <h2 class="mb-4">Two Thanes, two kinds of moves</h2>
        <div class="panel prose">
            <p>Thane has an old city and a new one, and a moving plan for one doesn't work in the other.</p>
            <p>Around the station, in Naupada, Charai and Uthalsar, the buildings are three or four floors high and the lanes are full of scooters. There is no gate pass to worry about. The question is where to keep the truck and how to bring a wardrobe down a narrow stair.</p>
            <p>On Ghodbunder Road, in Majiwada, Manpada, Kasarvadavali and beyond, it is the reverse. The roads inside the complex are wide and the lifts are big. But you need a slot, a form, a deposit and a vehicle number at the gate. Miss the slot and you wait till the next one.</p>
            <p>When you call, tell us the building name. We can usually guess which of the two it is, and then we ask the right questions.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Shifting charges in Thane</h2>
            <p>Approximate prices with packing, crew and vehicle. A local move means within Thane, Mumbai and Navi Mumbai. GST and insurance are extra.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">Home size</th><th scope="col">Local move</th><th scope="col">To Nashik</th><th scope="col">To Pune</th></tr></thead>
                <tbody>
                    <?php foreach ($rates->homeRows(['Nashik', 'Pune']) as $row): ?>
                    <tr><th scope="row"><?= $row[0] ?></th><td><?= $row[1] ?></td><td><?= $row[2] ?></td><td><?= $row[3] ?></td></tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>Moving from one tower to another in the same complex costs less, as a truck may not be needed. Ask for a trolley move.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Estimate your Thane move</h2>
            <p>Choose "Local" for any address in Thane, Mumbai or Navi Mumbai.</p>
        </div>
        <?= view('Modules\Guides\Views\calculator') ?>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="row gy-4 gx-lg-5">
            <div class="col-lg-6"><div class="frame"><?= img('trucks-on-highway', 'Trucks moving on a highway in daylight', 'photo') ?></div></div>
            <div class="col-lg-6 prose py-lg-4">
                <h2>Ghodbunder Road and the truck</h2>
                <p>Ghodbunder Road carries port trucks going to Gujarat, office traffic and metro work, all at once. The Thane traffic police have put <a href="https://www.freepressjournal.in/mumbai/thane-traffic-police-restricts-heavy-vehicles-during-peak-hours-to-ease-congestion-until-october-2-check-timings-restrictions-more" target="_blank" rel="noopener">peak-hour limits on heavy vehicles</a> here more than once, and the state has asked for night-only movement in the past. These orders come and go, so nobody should tell you a fixed rule without checking the date.</p>
                <p>For a house move we use a small or medium vehicle where possible. It is easier to park, and it usually isn't the kind of vehicle these orders are aimed at. We start at 8 and try to have the truck loaded by noon. If you are moving from Kasarvadavali to Mulund or Airoli, the drive is under an hour at 1 pm. At 7 pm it can take two and a half.</p>
                <p>Coming from Navi Mumbai, our crew uses the Airoli side or Kalwa. If there is road work at Kalwa or Vitawa, we leave earlier.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head"><h2>Areas we cover in Thane and around</h2></div>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> Ghodbunder Road</h3>
                    <p>Towers with service lifts, gate forms and fixed slots.</p>
                    <ul class="places list-unstyled mb-0"><li>Majiwada</li><li>Kapurbawdi</li><li>Manpada</li><li>Patlipada</li><li>Waghbil</li><li>Kasarvadavali</li><li>Ovala</li><li>Gaimukh</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> Hills side and Pokhran Road</h3>
                    <p>Big complexes with long internal roads. Ask how far the truck can go.</p>
                    <ul class="places list-unstyled mb-0"><li>Vasant Vihar</li><li>Pokhran Road 1 and 2</li><li>Vartak Nagar</li><li>Upvan</li><li>Hiranandani Estate</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> Old Thane</h3>
                    <p>Walk-up buildings and one-way lanes. A small tempo before 9 am is best.</p>
                    <ul class="places list-unstyled mb-0"><li>Naupada</li><li>Charai</li><li>Uthalsar</li><li>Panchpakhadi</li><li>Khopat</li><li>Thane East</li><li>Kopri</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> Wagle Estate</h3>
                    <p>Offices and small factories. Loading by the roadside, so timing matters.</p>
                    <ul class="places list-unstyled mb-0"><li>Wagle Estate</li><li>Kisan Nagar</li><li>Louis Wadi</li><li>Teen Haath Naka</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> Kolshet and Balkum</h3>
                    <p>New towers, some still being finished. Check if the lift is open for goods.</p>
                    <ul class="places list-unstyled mb-0"><li>Kolshet Road</li><li>Balkum</li><li>Dhokali</li><li>Saket</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> Beyond the creek</h3>
                    <p>Slow roads but short distances. We plan these as full-day jobs.</p>
                    <ul class="places list-unstyled mb-0"><li>Kalwa</li><li>Mumbra</li><li>Diva</li><li>Dombivli</li><li>Kalyan</li><li>Bhiwandi</li></ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Moving into a tower: a list for the society office</h2>
            <p>Large complexes have their own move-in form. These are the things it usually asks for.</p>
        </div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>Owner's letter or agreement copy.</strong> Tenants need the registered leave and licence agreement.</div></li>
            <li><?= icon('check2') ?><div><strong>Date and time slot.</strong> Often two slots a day, such as morning and afternoon. Take the morning one.</div></li>
            <li><?= icon('check2') ?><div><strong>Vehicle number and crew names.</strong> We send these the evening before. Some societies want ID copies of each worker.</div></li>
            <li><?= icon('check2') ?><div><strong>Deposit.</strong> It covers damage to the lift and lobby. Take photos of the lift before and after.</div></li>
            <li><?= icon('check2') ?><div><strong>Padding for the lift.</strong> Ask if the society puts it up or if we should bring it.</div></li>
            <li><?= icon('check2') ?><div><strong>Place for empty cartons.</strong> Don't leave them in the refuge area. We can take them back if you tell us.</div></li>
        </ul>
    </div>
</section>

<section class="section navy">
    <div class="container">
        <div class="section-head"><h2>What happens on the day</h2></div>
        <ol class="steps list-unstyled mb-0">
            <li><?= icon('clock') ?><h3>Arrive before the slot</h3><p class="mb-0">The crew reaches early, finishes the gate entry and checks the lift.</p></li>
            <li><?= icon('box-seam') ?><h3>Pack in order</h3><p class="mb-0">Kitchen, electronics, bedrooms, living room.</p></li>
            <li><?= icon('boxes') ?><h3>Line up, then use the lift</h3><p class="mb-0">Goods are kept ready near the door so that the slot is not wasted.</p></li>
            <li><?= icon('truck') ?><h3>Load and leave by noon</h3><p class="mb-0">Heavy items at the front, cartons above, mattresses at the side.</p></li>
            <li><?= icon('tools') ?><h3>Unload and fit</h3><p class="mb-0">Beds and dining table are put together in the new home.</p></li>
            <li><?= icon('clipboard-check') ?><h3>Count and sign</h3><p class="mb-0">You tick the numbers on the list and note any damage.</p></li>
        </ol>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">High floors: what changes above the 20th</h2>
        <div class="panel prose">
            <p>One lift trip to the 28th floor and back takes six to eight minutes with loading. A 2BHK needs about 20 to 25 trips. Do the sum and you see why a slot of three hours is tight.</p>
            <p>We keep two people at the lift and two in the flat, so nobody travels without goods. Sofas and mattresses go first, because if one doesn't fit, there is still time to think. A seven-foot sofa rarely enters a passenger lift. If the service lift is under repair on your date, shift the date. Carrying furniture down 28 floors isn't safe and we won't do it.</p>
            <p>Balcony glass and wind are the other points. Don't let anyone lift furniture over the railing on a high floor, even if a helper says he has done it before.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Reasons people move in Thane</h2>
            <p>Each has its own small problem.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('house-door', 'icon-lg') ?><h3>First own flat</h3></div>
                    <p class="mb-0">Painting and modular work run late. Keep five days between the carpenter and the truck.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('people', 'icon-lg') ?><h3>From Mumbai to a bigger home</h3></div>
                    <p class="mb-0">Your old furniture will look small. Move only what you will keep for two years.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('building', 'icon-lg') ?><h3>Job in Airoli or Mulund</h3></div>
                    <p class="mb-0">A light move, often in a hurry. A small tempo is enough for most shared flats.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('calendar-check', 'icon-lg') ?><h3>School change</h3></div>
                    <p class="mb-0">April and May are full. Book as soon as the admission is confirmed.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('boxes', 'icon-lg') ?><h3>Flat under redevelopment</h3></div>
                    <p class="mb-0">You move twice: out now and back in some years. Ask about long-term <a href="<?= site_url('services/storage') ?>">storage</a>.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('truck', 'icon-lg') ?><h3>Leaving for another city</h3></div>
                    <p class="mb-0">Nashik and Pune are day trips. For others, see <a href="<?= site_url('services/intercity-shifting') ?>">intercity shifting</a>.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">If your building is going for redevelopment</h2>
        <div class="panel prose">
            <p>Many old societies in Naupada, Panchpakhadi and Thane East are being rebuilt. All families leave within the same few weeks, and the lane fills with tempos. Book early, or pick a date in the first week after the notice, when most people are still looking for a flat.</p>
            <p>You will be in a rented home for some years, so think about what goes there. Some families store the heavy teak furniture and the extra kitchen things. Before you decide, multiply the monthly storage rate by 36. If the total is more than the furniture is worth, sell it.</p>
            <p>The builder may pay a shifting amount. Keep our GST invoice and the payment receipt, because the society office usually asks for a copy.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">Wagle Estate, Bhiwandi and business goods</h2>
        <div class="panel prose">
            <p>Small factories and offices in Wagle Estate send machines, files and finished goods every week. We handle single trips, <a href="<?= site_url('services/part-load') ?>">part loads</a> and <a href="<?= site_url('services/full-truck-load') ?>">full trucks</a>. For an office shifting to Airoli or BKC, see <a href="<?= site_url('services/office-relocation') ?>">office relocation</a>.</p>
            <p>Bhiwandi is the main godown area for this region. If your stock is kept there and your shops are in Thane or Mumbai, a fixed plan saves money: two bigger trips a week in place of one small trip a day. The <a href="<?= site_url('services/business-logistics') ?>">business logistics</a> page shows how such an arrangement is priced.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>How to compare quotes in Thane</h2>
            <p>Take three quotes for the same list. Then look for these lines.</p>
        </div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>The slot.</strong> What does the crew charge if the lift slot moves from 10 am to 2 pm?</div></li>
            <li><?= icon('check2') ?><div><strong>The walk.</strong> Is carrying from the gate to the tower included? Some complexes are 400 metres deep.</div></li>
            <li><?= icon('check2') ?><div><strong>The vehicle.</strong> Its size should be written. "One truck" means nothing.</div></li>
            <li><?= icon('check2') ?><div><strong>The people.</strong> Four people for a 2BHK is normal. Two people will take till midnight.</div></li>
            <li><?= icon('check2') ?><div><strong>The claim.</strong> How many days do you have to report damage, and to whom?</div></li>
            <li><?= icon('check2') ?><div><strong>The name.</strong> The same company name on the quote, the bill and the bank account.</div></li>
        </ul>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Thane shifting questions</h2>
            <p>Tap a question to read the answer. Not answered here? <a href="<?= site_url('contact') ?>">Send us your question</a>.</p>
        </div>
        <div class="row gx-3">
            <div class="col-lg-6">
                <details class="faq" name="faq" open>
                    <summary>How much does a 2BHK move in Thane cost?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>About <?= $rates->range($rates->homes['2bhk']['local']) ?> before GST for a local move. A high floor with a booked lift costs less than a third floor without one.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Do you serve Dombivli and Kalyan?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes. Give us two or three days more, as the crew needs the full day for it.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Can you move me within the same complex?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes, with trolleys and lifts. No truck is needed if the basement or podium is connected.</p></div>
                </details>
            </div>
            <div class="col-lg-6">
                <details class="faq" name="faq">
                    <summary>Can we shift after office hours?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Most towers stop shifting by 6 or 7 pm. Standalone buildings may allow it. Ask the society first.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Do you have an office in Thane?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>No. Our office is in Koparkhairane, Navi Mumbai, and the crew travels to Thane from there.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>What if it rains on the day?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>We carry plastic covers and a tarpaulin. If roads are flooded or there is a red alert, we fix another date with you.</p></div>
                </details>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head"><h2>Nearby pages</h2></div>
        <div class="row g-3">
            <div class="col-md-6 col-lg-4">
                <div class="box link h-100">
                    <h3 class="mb-1"><a href="<?= site_url('city/mumbai') ?>" class="stretched-link">Packers and movers in Mumbai</a><?= icon('arrow-right') ?></h3>
                    <p class="mb-0">Truck timings, old buildings and area notes.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box link h-100">
                    <h3 class="mb-1"><a href="<?= site_url('city/navi-mumbai') ?>" class="stretched-link">Packers and movers in Navi Mumbai</a><?= icon('arrow-right') ?></h3>
                    <p class="mb-0">Node by node, from Airoli to Panvel.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box link h-100">
                    <h3 class="mb-1"><a href="<?= site_url('route/mumbai-to-nashik') ?>" class="stretched-link">Mumbai to Nashik</a><?= icon('arrow-right') ?></h3>
                    <p class="mb-0">The highway starts from Thane, so this is an easy route.</p>
                </div>
            </div>
        </div>
    </div>
</section>
