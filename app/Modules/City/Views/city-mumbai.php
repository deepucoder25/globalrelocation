<?php $rates = config('Rates') ?>
<div class="pagehead text-white">
    <div class="container">
        <div class="row gy-4 gx-lg-5 align-items-center">
            <div class="col-lg-7">
                <?= breadcrumb($crumbs) ?>
                <h1>Packers and movers in Mumbai</h1>
                <p class="lead mb-0">Small flats, old staircases, no parking and fixed truck hours. A Mumbai move is mostly planning, and this page shows how we do it.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="<?= site_url('contact') ?>" class="btn btn-primary" data-quote>Get a quote</a>
                    <?php if (site('phone')): ?><a href="<?= tel_link() ?>" class="btn btn-outline-light"><?= icon('telephone-fill') . ' ' . esc(site('phone')) ?></a><?php endif ?>
                </div>
            </div>
            <div class="col-lg-5"><div class="frame"><?= img('state/mumbai-city-skyline', 'Mumbai skyline with towers above trees and low buildings', 'photo', false) ?></div></div>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Packers and movers rates in Mumbai</h2>
            <p>Approximate, with packing material, labour and vehicle. The same local rate applies to Thane and Navi Mumbai.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">Home size</th><th scope="col">Crew</th><th scope="col">Local move</th><th scope="col">Goes near the higher figure when</th></tr></thead>
                <tbody>
                    <tr><th scope="row">Few items / 1 RK</th><td>2 people</td><td><?= $rates->range($rates->homes['few']['local']) ?></td><td class="wrap">The room is upstairs in a chawl</td></tr>
                    <tr><th scope="row">1 BHK</th><td>3 people</td><td><?= $rates->range($rates->homes['1bhk']['local']) ?></td><td class="wrap">There is no lift, or the truck parks far away</td></tr>
                    <tr><th scope="row">2 BHK</th><td>4 people</td><td><?= $rates->range($rates->homes['2bhk']['local']) ?></td><td class="wrap">You move at month end or across the whole city</td></tr>
                    <tr><th scope="row">3 BHK</th><td>5 to 6 people</td><td><?= $rates->range($rates->homes['3bhk']['local']) ?></td><td class="wrap">There is a lot of glass, art or custom furniture</td></tr>
                    <tr><th scope="row">4 BHK or bigger</th><td>6 to 8 people</td><td><?= $rates->range($rates->homes['4bhk']['local']) ?></td><td class="wrap">Packing has to start the day before</td></tr>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>GST and insurance are separate. A 1BHK in Mumbai can hold as much as a 2BHK elsewhere, because lofts and box beds are full. So we go by the list and not by the BHK.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Work out your own range</h2>
            <p>Add the floors without a lift at both homes. In Mumbai that one number changes the result the most.</p>
        </div>
        <?= view('Modules\Guides\Views\calculator') ?>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row gy-4 gx-lg-5 flex-lg-row-reverse">
            <div class="col-lg-6"><div class="frame"><?= img('state/mumbai-road-and-skyline', 'Mumbai skyline seen from the road on the sea link', 'photo') ?></div></div>
            <div class="col-lg-6 prose py-lg-4">
                <h2>Truck timings inside Mumbai</h2>
                <p>From 1 February 2026, heavy vehicles are not allowed in the city during the morning peak, 8 to 11 am, and the evening peak, 5 to 9 pm. In South Mumbai they can come in only at night. <a href="https://www.moneylife.in/article/mumbai-traffic-rules-tightened-from-1st-february-heavy-vehicles-barred-in-peak-hours-parking-curbs-enforced/79546.html" target="_blank" rel="noopener">Moneylife has listed the rules</a>.</p>
                <p>Most local house moves use a small or medium vehicle, so they are easier to plan than a 19 foot truck. Even so, don't expect every road to be open. The <a href="https://zeenews.india.com/mobility/mumbai-coastal-road-to-open-daily-heavy-vehicles-banned-2796190.html" target="_blank" rel="noopener">Coastal Road was opened without goods vehicles</a>, so a truck from Worli to Marine Lines goes through the city like it always did.</p>
                <p>What does this mean for you? If you live in Andheri and move to Chembur, we try to load between 11 am and 4 pm, or finish before 8. For Colaba or Fort, we talk about a late evening or an early morning start. The society has to agree to that too, so ask them before you fix the date. Rules change often, and we check them again two days before the move.</p>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Areas we cover in Mumbai</h2>
            <p>The problem is different in each part of the city.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> South Mumbai</h3>
                    <p>Old buildings with cage lifts or wooden stairs, and very little parking. Night entry for heavy vehicles.</p>
                    <ul class="places list-unstyled mb-0"><li>Colaba</li><li>Fort</li><li>Marine Lines</li><li>Malabar Hill</li><li>Grant Road</li><li>Byculla</li><li>Mumbai Central</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> Central Mumbai</h3>
                    <p>Chawls beside new towers. One needs rope and hands, the other needs a booked service lift.</p>
                    <ul class="places list-unstyled mb-0"><li>Dadar</li><li>Parel</li><li>Lower Parel</li><li>Worli</li><li>Prabhadevi</li><li>Matunga</li><li>Sion</li><li>Wadala</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> Bandra to Andheri</h3>
                    <p>Bungalow lanes, three-floor walk-ups and office traffic. We park on the wider road and carry in.</p>
                    <ul class="places list-unstyled mb-0"><li>Bandra</li><li>Khar</li><li>Santacruz</li><li>Vile Parle</li><li>Juhu</li><li>Andheri East</li><li>Andheri West</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> Jogeshwari to Dahisar</h3>
                    <p>Large societies with gate registers. Link Road and SV Road are slow after 5 pm.</p>
                    <ul class="places list-unstyled mb-0"><li>Jogeshwari</li><li>Goregaon</li><li>Malad</li><li>Kandivali</li><li>Borivali</li><li>Dahisar</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> Eastern suburbs</h3>
                    <p>Closest to us by the Airoli bridge. Good for early starts.</p>
                    <ul class="places list-unstyled mb-0"><li>Kurla</li><li>Ghatkopar</li><li>Vikhroli</li><li>Powai</li><li>Bhandup</li><li>Mulund</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> Harbour side</h3>
                    <p>A short run from Vashi. Lanes near the stations are packed in the evening.</p>
                    <ul class="places list-unstyled mb-0"><li>Chembur</li><li>Govandi</li><li>Mankhurd</li><li>Trombay</li><li>Anushakti Nagar</li></ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">Chawls, walk-ups and old lifts</h2>
        <div class="panel prose">
            <p>In many buildings the lift was made for four thin people and no fridge. Some have no lift at all. Before we give a price, we ask three things: the width of the staircase, the number of turns and the size of your biggest piece.</p>
            <p>A steel Godrej cupboard is the usual trouble. It can't be opened into parts, it weighs more than 80 kg, and it has to come down standing. We use belts and four people, and cover the corners so the wall and the cupboard both survive.</p>
            <p>Sometimes a sofa came in through the window years ago, before the grill was fitted. Then it goes out the same way: the grill is opened by a fabricator and the sofa is lowered with ropes. It can be done, but it needs permission, a second team and a dry day. Often it is cheaper to leave an old sofa behind. We will tell you if we think so.</p>
            <p>In a chawl, the common passage belongs to everyone. Tell your neighbours the time. They will move their shoe racks and cycles, and the job gets over an hour earlier.</p>
        </div>
    </div>
</section>

<section class="section navy">
    <div class="container">
        <div class="section-head"><h2>How we plan a Mumbai move</h2></div>
        <ol class="steps list-unstyled mb-0">
            <li><?= icon('camera') ?><h3>Video of the home</h3><p class="mb-0">Show us the loft, the box beds and the staircase, not only the rooms.</p></li>
            <li><?= icon('geo-alt-fill') ?><h3>Photo of the gate and lane</h3><p class="mb-0">We decide the vehicle and the parking spot from it.</p></li>
            <li><?= icon('file-earmark-text') ?><h3>Society permission</h3><p class="mb-0">You get the letter and the lift time. We send crew names and the vehicle number.</p></li>
            <li><?= icon('box-seam') ?><h3>Packing</h3><p class="mb-0">In a small flat, we finish one room and move its cartons out before starting the next.</p></li>
            <li><?= icon('truck') ?><h3>Drive in the gap</h3><p class="mb-0">Between the two peaks, or early in the morning.</p></li>
            <li><?= icon('clipboard-check') ?><h3>Set up and sign</h3><p class="mb-0">Beds are fitted first, so you can sleep. Then you check the list.</p></li>
        </ol>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Packing when there is no space to pack</h2>
            <p>A 400 sq ft flat with a family inside can't hold fifty cartons. So the order of work matters.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('boxes', 'icon-lg') ?><h3>Empty the loft first</h3></div>
                    <p class="mb-0">Two days before. Half of it is usually for the bhangarwala.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('box-seam', 'icon-lg') ?><h3>Flat cartons</h3></div>
                    <p class="mb-0">We open them one by one. They don't block the passage in the morning.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('house-door', 'icon-lg') ?><h3>Box beds</h3></div>
                    <p class="mb-0">Take out what is inside before we come. A loaded box bed breaks at the joints.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('people', 'icon-lg') ?><h3>Children and elders</h3></div>
                    <p class="mb-0">Send them to a relative's place till evening. Four people with furniture need the whole floor.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('tools', 'icon-lg') ?><h3>Folding furniture</h3></div>
                    <p class="mb-0">Wall beds and folding tables are fixed with bolts. Tell us, so we carry the right tools.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('file-earmark-text', 'icon-lg') ?><h3>One bag for you</h3></div>
                    <p class="mb-0">Papers, jewellery, medicines, chargers. Keep it in your hand, not in the pile.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Common moves in and around Mumbai</h2>
            <p>The distance is short. The time is not. These are working estimates for a 2BHK, from the first carton to the last.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">From and to</th><th scope="col">Full day looks like</th><th scope="col">Plan for</th></tr></thead>
                <tbody>
                    <tr><th scope="row">Within the same suburb</th><td>7 to 8 hours</td><td>Lift booking at both ends</td></tr>
                    <tr><th scope="row">Andheri to Powai</th><td>8 to 9 hours</td><td>JVLR traffic. Load before noon</td></tr>
                    <tr><th scope="row">Borivali to Thane</th><td>8 to 10 hours</td><td class="wrap">Ghodbunder Road, so avoid the evening</td></tr>
                    <tr><th scope="row">Dadar to Navi Mumbai</th><td>8 to 10 hours</td><td class="wrap">Early loading, Vashi bridge before 5 pm</td></tr>
                    <tr><th scope="row">Colaba to the suburbs</th><td>9 to 11 hours</td><td class="wrap">Entry hours and parking near the building</td></tr>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>Going further? See <a href="<?= site_url('route/mumbai-to-pune') ?>">Mumbai to Pune</a>, <a href="<?= site_url('route/mumbai-to-nashik') ?>">Nashik</a>, <a href="<?= site_url('route/mumbai-to-ahmedabad') ?>">Ahmedabad</a>, <a href="<?= site_url('route/mumbai-to-hyderabad') ?>">Hyderabad</a> or <a href="<?= site_url('route/mumbai-to-delhi') ?>">Delhi</a>.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Costs people forget in Mumbai</h2>
            <p>Some of these are paid to others and not to us. Keep them in your budget.</p>
        </div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>Society shifting charge.</strong> Many societies take a fixed amount or a deposit for lift use.</div></li>
            <li><?= icon('check2') ?><div><strong>Parking.</strong> If the truck blocks a lane, you may have to pay for a pay-and-park slot nearby.</div></li>
            <li><?= icon('check2') ?><div><strong>AC work.</strong> Removing, fitting, gas and extra pipe. A split AC often costs more to shift than the sofa.</div></li>
            <li><?= icon('check2') ?><div><strong>Carpenter.</strong> For wardrobes fixed to the wall. Our crew opens beds and tables, not built-in units.</div></li>
            <li><?= icon('check2') ?><div><strong>Toll.</strong> Light vehicles and trucks are treated differently at the entry points. The quote says who pays.</div></li>
            <li><?= icon('check2') ?><div><strong>Two rents.</strong> One week of overlap between flats is costly here, but it can save you from a bad night. Compare it with <a href="<?= site_url('services/storage') ?>">storage</a>.</div></li>
        </ul>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">Rain, high tide and shifting</h2>
        <div class="panel prose">
            <p>From June to September, keep one spare date. On some days it rains lightly and the work goes on with a tarpaulin. On others, Hindmata, Sion, Kurla and the Andheri subway fill up and no truck moves for hours.</p>
            <p>We look at the weather department's warning on the evening before. If it is a red alert, we will call you and suggest another day. How date changes are charged is written in our <a href="<?= site_url('terms') ?>">terms</a>. If you are on the ground floor in a low area, keep the cartons on the bed or on bricks, not on the floor.</p>
            <p>Wooden furniture swells in this weather. A wardrobe door that doesn't close on the first day often closes by the third, so don't cut or plane it in a hurry.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">Offices, shops and stock</h2>
        <div class="panel prose">
            <p>For an office in Andheri, BKC or Lower Parel, the building decides the hours, and they are mostly at night or on weekends. We number the desks and computers so that Monday is a normal day. The plan is on the <a href="<?= site_url('services/office-relocation') ?>">office relocation</a> page.</p>
            <p>Shops in Crawford Market, Masjid Bunder or Dadar usually need a small vehicle and a very early start. For dealer supply and godown transfers, see <a href="<?= site_url('services/goods-transport') ?>">goods transport</a>. If the goods are for another city, choose between <a href="<?= site_url('services/part-load') ?>">part load</a> and a <a href="<?= site_url('services/full-truck-load') ?>">full truck</a>.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>After the move</h2>
            <p>Small jobs that get harder if you leave them for three months.</p>
        </div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>Electricity bill.</strong> The supplier depends on the area. In Mumbai it can be BEST, Adani, Tata Power or Mahavitaran. The old bill in the flat tells you which one.</div></li>
            <li><?= icon('check2') ?><div><strong>Gas.</strong> Piped gas needs a transfer or a new form. If you have a cylinder, take the regulator and the papers to the new agency.</div></li>
            <li><?= icon('check2') ?><div><strong>Leave and licence agreement.</strong> It must be registered. Ask for your copy with the registration number.</div></li>
            <li><?= icon('check2') ?><div><strong>Ration card, Aadhaar and voter ID.</strong> Change the address online, in that order if you need one as proof for the next.</div></li>
            <li><?= icon('check2') ?><div><strong>Society share and parking.</strong> If you bought the flat, give the transfer papers to the secretary early. Committees meet once a month.</div></li>
        </ul>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Mumbai shifting questions</h2>
            <p>Tap a question to read the answer. Not answered here? <a href="<?= site_url('contact') ?>">Send us your question</a>.</p>
        </div>
        <div class="row gx-3">
            <div class="col-lg-6">
                <details class="faq" name="faq" open>
                    <summary>What do packers and movers cost in Mumbai?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Roughly <?= $rates->range($rates->homes['1bhk']['local']) ?> for a 1BHK and <?= $rates->range($rates->homes['2bhk']['local']) ?> for a 2BHK, before GST. Stairs, distance to the truck and the date decide the rest.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Your office is in Navi Mumbai. Do I pay extra?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>No separate charge for coming to Mumbai. The travel is inside the local rate. Borivali or Colaba will be nearer the higher figure because the day is longer.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Can you shift at night?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes, if both societies agree. Many don't allow noise or lift use after 9 pm. Independent shops and offices are easier.</p></div>
                </details>
            </div>
            <div class="col-lg-6">
                <details class="faq" name="faq">
                    <summary>My building has no lift. Is it a problem?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>No, but tell us the floor. It needs more people and time, and a fridge or steel cupboard is charged for the stairs.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Can I book only a tempo and two helpers?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes. See <a href="<?= site_url('services/loading-unloading') ?>">loading and unloading</a>. You pack everything yourself, and we carry and drive.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Do you move pianos, safes or large idols?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Often, yes. Send photos with the size and the approximate weight. We check the stairs before saying yes.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>How many days before should I call?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>A week is comfortable. For the last weekend of a month, two weeks.</p></div>
                </details>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head"><h2>Services in Mumbai</h2></div>
        <?= view('Modules\Services\Views\service_cards', ['only' => ['home-shifting', 'office-relocation', 'intercity-shifting', 'bike-transport', 'storage']]) ?>
    </div>
</section>
