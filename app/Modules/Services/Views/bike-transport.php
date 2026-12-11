<?php $rates = config('Rates') ?>
<div class="pagehead text-white">
    <div class="container">
        <div class="row gy-4 gx-lg-5 align-items-center">
            <div class="col-lg-7">
                <?= breadcrumb($crumbs) ?>
                <h1>Bike transport services in Mumbai</h1>
                <p class="lead mb-0">Scooter, commuter or Royal Enfield: how it is wrapped, what it costs to send and when the railway parcel office is the better choice.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="<?= site_url('contact') ?>" class="btn btn-primary" data-quote>Get a quote</a>
                    <?php if (site('phone')): ?><a href="<?= tel_link() ?>" class="btn btn-outline-light"><?= icon('telephone-fill') . ' ' . esc(site('phone')) ?></a><?php endif ?>
                </div>
            </div>
            <div class="col-lg-5"><div class="frame"><?= img('bike-transport-services', 'Black Royal Enfield motorcycle parked beside an Indian road', 'photo', false) ?></div></div>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Bike transport charges from Mumbai</h2>
            <p>For bikes up to 350 cc with door pickup. Larger machines need more wrapping and more space, and are priced after we know the model.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">To</th><th scope="col">Distance</th><th scope="col">Bike or scooter</th><th scope="col">Transit</th></tr></thead>
                <tbody>
                    <?php foreach (['Pune', 'Goa', 'Ahmedabad', 'Hyderabad', 'Nagpur', 'Chennai', 'Delhi', 'Kolkata'] as $city): ?>
                    <tr>
                        <th scope="row"><?= $city ?></th>
                        <td><?= $rates->cities[$city][0] . ' km' ?></td>
                        <td><?= $rates->intercity($rates->vehicles['bike'], $rates->cities[$city][0]) ?></td>
                        <td><?= $rates->cities[$city][0] > 1200 ? '7 to 10 days' : ($rates->cities[$city][0] > 600 ? '4 to 7 days' : '2 to 4 days') ?></td>
                    </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>Before GST and insurance. If the bike travels with your household goods on a dedicated truck, you mostly pay for wrapping and loading, and the transit time is that of the truck.</p>
        </div>
    </div>
</section>

<section class="section navy">
    <div class="container">
        <div class="section-head"><h2>How a bike is packed</h2></div>
        <ol class="steps list-unstyled mb-0">
            <li><?= icon('camera') ?><h3>Photos and fuel</h3><p class="mb-0">We photograph the bike and note scratches. Petrol is brought down to the reserve level.</p></li>
            <li><?= icon('shield-check') ?><h3>Soft layer</h3><p class="mb-0">Foam or bubble wrap goes around the tank, headlamp, mirrors, side panels and silencer.</p></li>
            <li><?= icon('boxes') ?><h3>Hard layer</h3><p class="mb-0">Corrugated sheet covers the parts that stick out: handlebar ends, levers, footrests and indicators.</p></li>
            <li><?= icon('box-seam') ?><h3>Outer wrap</h3><p class="mb-0">Stretch film holds everything in place and keeps dust out.</p></li>
            <li><?= icon('bicycle') ?><h3>Strapping</h3><p class="mb-0">The bike stands upright on its wheels, held by belts from four sides. The suspension is slightly compressed so it cannot bounce.</p></li>
        </ol>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Truck or train parcel?</h2>
            <p>Both work. The railway parcel service is cheaper on paper, and for some people it is the right answer.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col"></th><th scope="col">By truck with us</th><th scope="col">By train parcel</th></tr></thead>
                <tbody>
                    <tr><th scope="row">Pickup and delivery</th><td>From your door to the new door</td><td class="wrap">You take it to the station and collect it there</td></tr>
                    <tr><th scope="row">Packing</th><td>Done by the crew</td><td class="wrap">You arrange it, usually with a packer outside the parcel office</td></tr>
                    <tr><th scope="row">Fuel</th><td>Low level is fine</td><td>The tank must be empty</td></tr>
                    <tr><th scope="row">Papers</th><td>RC, insurance and ID copies</td><td class="wrap">The same copies plus the parcel form and declared value</td></tr>
                    <tr><th scope="row">Best for</th><td class="wrap">House moves and places away from a station</td><td class="wrap">A single bike between two large stations</td></tr>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>If you take the train route, reach the parcel office well before departure and keep the receipt safely. Without it the destination station will not release the bike, and storage charges begin soon after arrival.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">When sending the bike is not worth it</h2>
        <div class="panel prose">
            <p>Be practical about old vehicles. If your scooter is ten years old and worth ₹18,000, paying a third of that to send it to Delhi, then paying road tax and re-registration there, makes little sense. Sell it here and buy another at your destination.</p>
            <p>There is also the question of rules at the other end. Some cities restrict older vehicles by age and fuel type. Delhi and its neighbouring districts are the best known example. Check before you pay for transport.</p>
            <p>On the other hand, a bike you have maintained for years, or one with a long waiting period, is worth the cost of proper packing.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="row gy-4 gx-lg-5">
            <div class="col-lg-6"><div class="frame"><?= img('car-transport-services', 'Vehicle key held out for handover before transport', 'photo') ?></div></div>
            <div class="col-lg-6 prose py-lg-4">
                <h2>Electric scooters</h2>
                <p>Electric scooters need a little more thought. Lithium batteries do not like heat or deep discharge. Send the scooter with the battery at roughly half charge, switched off fully and not in a sleep mode.</p>
                <p>If the battery is removable, ask the manufacturer whether it should travel separately and in what condition. Carry the charger and both keys yourself. Make sure your account in the maker's app has the new address, because the nearest service centre may be in a different city.</p>
                <p>Tell us at booking that the vehicle is electric. It changes where we place it on the truck and what may be loaded next to it.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head"><h2>Before pickup</h2></div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>Wash and dry the bike.</strong> Wet mud under the wrap scratches paint.</div></li>
            <li><?= icon('check2') ?><div><strong>Remove accessories.</strong> Saddlebags, phone mounts, GPS units, crash guards that stick out, and the number lock.</div></li>
            <li><?= icon('check2') ?><div><strong>Keep copies ready.</strong> RC, insurance, pollution certificate and your photo ID.</div></li>
            <li><?= icon('check2') ?><div><strong>Check the tyres.</strong> A bike on flat tyres is hard to roll and unstable on the truck.</div></li>
            <li><?= icon('check2') ?><div><strong>Hand over one key.</strong> Leave the steering lock open so it can be moved in an emergency.</div></li>
            <li><?= icon('check2') ?><div><strong>Take your own photos.</strong> Include the odometer, the tank from both sides and the engine number.</div></li>
        </ul>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">At delivery</h2>
        <div class="panel prose">
            <p>Cut the wrap yourself or watch while it is cut. Blades slip. Walk around the bike with the photos open on your phone and look first at the levers, the mirrors, the tank edges and the silencer, because that is where marks appear. Write anything new on the delivery copy before signing it.</p>
            <p>The bike will have almost no petrol, so find the nearest pump before you ride far. Check brake feel and tyre pressure on the first kilometre. Chains often look dry after days in a truck and need a little lubricant.</p>
            <p>If you are staying in the new state for long, the registration rules are the same as for cars. The <a href="<?= site_url('services/car-transport') ?>">car transport</a> page explains the no objection certificate, and the new RTO will tell you its own tax rate.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">Bicycles, superbikes and more than one vehicle</h2>
        <div class="panel prose">
            <p>A bicycle usually goes with household goods. The pedals come off, the handlebar is turned in line with the frame and the derailleur gets its own foam cover. Carbon frames should go in a hard case or the original carton, since a strap pulled tight across a carbon tube can crack it.</p>
            <p>Large motorcycles above 350 cc are heavy enough to fall on somebody, so loading needs a ramp and three people. Fairings and low exhausts have to be protected separately, and we recommend a wooden base with wheel chocks for long routes. Tell us about aftermarket parts, because their value should be on the inspection sheet.</p>
            <p>Two or more bikes going to the same city cost less per vehicle. This is common among flatmates and colleagues who are transferred together. Book under one name, but fill in a separate inspection sheet for each owner, so that any claim later is between the right people.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Bike transport questions</h2>
            <p>Tap a question to read the answer. Not answered here? <a href="<?= site_url('contact') ?>">Send us your question</a>.</p>
        </div>
        <div class="row gx-3">
            <div class="col-lg-6">
                <details class="faq" name="faq" open>
                    <summary>How long does bike transport take from Mumbai to Delhi?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Seven to ten days when the bike shares a truck, and four to six days with your household goods on a full truck.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Can you pick up the bike without me?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes, if someone hands over the key, the copies and the signed inspection sheet on your behalf.</p></div>
                </details>
            </div>
            <div class="col-lg-6">
                <details class="faq" name="faq">
                    <summary>Do I need an NOC just to transport it?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>No. Copies of the RC and insurance are enough for transport. The NOC is needed when you register the bike in another state.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Can I put a helmet or riding jacket with the bike?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Pack them with your household goods. Loose items tied to the bike can rub against it and are not covered.</p></div>
                </details>
            </div>
        </div>
    </div>
</section>
