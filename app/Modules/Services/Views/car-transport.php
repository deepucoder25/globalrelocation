<?php $rates = config('Rates') ?>
<div class="pagehead text-white">
    <div class="container">
        <div class="row gy-4 gx-lg-5 align-items-center">
            <div class="col-lg-7">
                <?= breadcrumb($crumbs) ?>
                <h1>Car transport services in Mumbai</h1>
                <p class="lead mb-0">Send your car by carrier and save two or three days of driving. Here are the rates, the papers and the checks that protect you.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="<?= site_url('contact') ?>" class="btn btn-primary" data-quote>Get a quote</a>
                    <?php if (site('phone')): ?><a href="<?= tel_link() ?>" class="btn btn-outline-light"><?= icon('telephone-fill') . ' ' . esc(site('phone')) ?></a><?php endif ?>
                </div>
            </div>
            <div class="col-lg-5"><div class="frame"><?= img('car-transport-services', 'Hand holding out a car key', 'photo', false) ?></div></div>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Car transport charges from Mumbai</h2>
            <p>For a hatchback or sedan in running condition. SUVs take more room and sit towards the upper end or a little above it.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">To</th><th scope="col">Distance</th><th scope="col">Car</th><th scope="col">Transit on carrier</th></tr></thead>
                <tbody>
                    <?php foreach (['Goa', 'Ahmedabad', 'Hyderabad', 'Nagpur', 'Jaipur', 'Chennai', 'Delhi', 'Kolkata'] as $city): ?>
                    <tr>
                        <th scope="row"><?= $city ?></th>
                        <td><?= $rates->cities[$city][0] . ' km' ?></td>
                        <td><?= $rates->intercity($rates->vehicles['car'], $rates->cities[$city][0]) ?></td>
                        <td><?= $city === 'Delhi' || $city === 'Kolkata' ? '7 to 12 days' : ($rates->cities[$city][0] > 800 ? '5 to 8 days' : '3 to 5 days') ?></td>
                    </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>Before GST and insurance. A carrier leaves when it is full, so the dates depend on other bookings. If you need a fixed date, ask for a single-car vehicle. It costs considerably more.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">Drive it yourself or send it?</h2>
        <div class="panel prose">
            <p>For Pune, Nashik or Surat, driving is simpler. You pay for fuel and toll, and the car is with you the same day.</p>
            <p>Past 600 km the calculation changes. Take Delhi: fuel for more than 1,400 km, toll all the way, a night or two in a hotel, meals, and 1,400 km on the odometer. And you are probably shifting house in the same week. Many owners find that the carrier costs a few thousand rupees more and gives them two or three days back.</p>
            <p>Sending a car also makes sense when nobody in the family is free to drive, when the car is old and may not like a long run, or when it is going to a place you are flying to.</p>
        </div>
    </div>
</section>

<section class="section navy">
    <div class="container">
        <div class="section-head"><h2>From your gate to theirs</h2></div>
        <ol class="steps list-unstyled mb-0">
            <li><?= icon('calendar-check') ?><h3>Booking</h3><p class="mb-0">You share the model, registration number, pickup address and destination.</p></li>
            <li><?= icon('search') ?><h3>Inspection</h3><p class="mb-0">We photograph all sides, the roof, the wheels, the dashboard and the odometer. Existing scratches go on the sheet.</p></li>
            <li><?= icon('car-front') ?><h3>Loading</h3><p class="mb-0">The car is driven to the carrier point or winched onto a smaller vehicle, then strapped by the wheels.</p></li>
            <li><?= icon('truck') ?><h3>Transit</h3><p class="mb-0">The carrier moves with other cars. You receive its number and expected arrival.</p></li>
            <li><?= icon('house-door') ?><h3>Delivery</h3><p class="mb-0">The same sheet is checked with you at handover. Note any new mark before you sign.</p></li>
        </ol>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row gy-4 gx-lg-5 flex-lg-row-reverse">
            <div class="col-lg-6"><div class="frame"><?= img('goods-transport-services', 'White heavy trucks lined up in a transport yard', 'photo') ?></div></div>
            <div class="col-lg-6 prose py-lg-4">
                <h2>Open carrier or closed carrier</h2>
                <p>Most cars in India travel on long closed or semi-closed trailers that carry six to eight vehicles on two decks. They protect against stones and rain and suit almost everyone.</p>
                <p>An open carrier or flatbed is used for short distances, for single cars, and where a long trailer cannot enter. The car will need a wash on arrival and there is a small risk of stone chips on the highway.</p>
                <p>If your car has very low ground clearance, oversized wheels or a wrap, say so at booking. It may need ramps or an upper-deck slot. Long trailers cannot enter most housing areas in Mumbai, and carriers usually load from a yard outside the city. So the last few kilometres are often driven by a trained driver. Ask for the odometer reading at both ends. A difference of more than a few kilometres needs an explanation.</p>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head"><h2>Documents to hand over</h2></div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>Registration certificate,</strong> a copy. Keep the original with you.</div></li>
            <li><?= icon('check2') ?><div><strong>Valid insurance policy,</strong> a copy. Transit insurance is separate from this.</div></li>
            <li><?= icon('check2') ?><div><strong>Pollution certificate,</strong> a copy, current on the date of travel.</div></li>
            <li><?= icon('check2') ?><div><strong>Owner's photo ID.</strong> If the car belongs to someone else or a company, add a short authority letter.</div></li>
            <li><?= icon('check2') ?><div><strong>One key.</strong> Never hand over both. Keep the spare in your own bag.</div></li>
            <li><?= icon('check2') ?><div><strong>Inspection sheet.</strong> Signed by you and the driver, with photos on your phone.</div></li>
        </ul>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">Preparing the car</h2>
        <div class="panel prose">
            <p>Wash it first. Scratches hide under dust, and a clean car makes the inspection honest for both sides. Leave about a quarter tank of fuel, enough for loading and the last stretch. A full tank only adds weight and risk.</p>
            <p>Take out everything loose: perfume bottles, sunglasses, the dash camera, the FASTag if it can be removed, documents from the glovebox, and the tool bag if you value it. Household goods should not be packed in the boot. The carrier's cover is for the car, and loose items inside it are nobody's responsibility.</p>
            <p>Check tyre pressure, engine oil and the battery. A car that will not start on delivery day has to be pushed off the deck, and that is when bumpers get damaged. Switch off any alarm that reacts to movement.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">NOC and re-registration when you change state</h2>
        <div class="panel prose">
            <p>If the car will stay in another state for more than twelve months, the Motor Vehicles Act expects you to get a new registration there. The process starts here with a no objection certificate from the RTO where the car is registered, applied for on Form 28. For a Navi Mumbai number, that is the RTO at Vashi. If there is a car loan, the bank has to give its consent too.</p>
            <p>Road tax is the part people miss. You have already paid one-time tax in Maharashtra, and the new state will ask for its own. You can then apply to your old RTO for a refund of the unused part, with proof of the new registration. Rates, forms and time limits differ between states and change from time to time, so confirm with both RTOs.</p>
            <p>We transport the car. We do not process RTO papers, and you should be careful with anyone who offers to do it for an unusually small fee. For cars coming the other way, see our guide to <a href="<?= site_url('blog/moving-your-car-to-mumbai-noc-road-tax-registration') ?>">bringing a car into Mumbai</a>.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Car transport questions</h2>
            <p>Tap a question to read the answer. Not answered here? <a href="<?= site_url('contact') ?>">Send us your question</a>.</p>
        </div>
        <div class="row gx-3">
            <div class="col-lg-6">
                <details class="faq" name="faq" open>
                    <summary>How much does it cost to transport a car from Mumbai to Delhi?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Around <?= $rates->intercity($rates->vehicles['car'], $rates->cities['Delhi'][0]) ?> for a hatchback or sedan, before GST and insurance.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Will someone drive my car?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Only for loading, unloading and the short distance between your home and the carrier point. The odometer reading is noted at both ends.</p></div>
                </details>
            </div>
            <div class="col-lg-6">
                <details class="faq" name="faq">
                    <summary>Can you move a car that does not start?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes, with a winch. Tell us in advance, because it needs different equipment and more time.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Can the car and furniture go together?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>They travel on separate vehicles and may arrive on different days. Plan for a gap of two or three days.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Is the car insured during transport?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Your own policy may or may not apply on a carrier, so check with your insurer. Transit cover can be added, as explained on the <a href="<?= site_url('transit-insurance') ?>">transit insurance</a> page.</p></div>
                </details>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head"><h2>Related services</h2></div>
        <?= view('Modules\Services\Views\service_cards', ['only' => ['bike-transport', 'intercity-shifting', 'home-shifting', 'goods-transport', 'storage']]) ?>
    </div>
</section>
