<?php $rates = config('Rates') ?>
<div class="pagehead text-white">
    <div class="container">
        <div class="row gy-4 gx-lg-5 align-items-center">
            <div class="col-lg-7">
                <?= breadcrumb($crumbs) ?>
                <h1>Intercity shifting from Mumbai</h1>
                <p class="lead mb-0">Moving to another state is mostly a question of three choices: which truck, which packing and which date. This page helps you make them.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="<?= site_url('contact') ?>" class="btn btn-primary" data-quote>Get a quote</a>
                    <?php if (site('phone')): ?><a href="<?= tel_link() ?>" class="btn btn-outline-light"><?= icon('telephone-fill') . ' ' . esc(site('phone')) ?></a><?php endif ?>
                </div>
            </div>
            <div class="col-lg-5"><div class="frame"><?= img('intercity-shifting-services', 'Night view of a multi-lane highway used by long-distance trucks', 'photo', false) ?></div></div>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Intercity charges from Mumbai</h2>
            <p>Door to door, with packing, loading, toll and unloading. GST and insurance are extra.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">Home size</th><th scope="col">Pune (130 km)</th><th scope="col">Hyderabad (690 km)</th><th scope="col">Delhi (1,420 km)</th><th scope="col">Kolkata (1,900 km)</th></tr></thead>
                <tbody>
                    <?php foreach ($rates->homeRows(['Pune', 'Hyderabad', 'Delhi', 'Kolkata'], false) as $row): ?>
                    <tr><th scope="row"><?= $row[0] ?></th><td><?= $row[1] ?></td><td><?= $row[2] ?></td><td><?= $row[3] ?></td><td><?= $row[4] ?></td></tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>For distances not shown here, enter the kilometres in the <a href="<?= site_url('cost-calculator') ?>">cost calculator</a>. We have separate pages for <a href="<?= site_url('route/mumbai-to-pune') ?>">Pune</a>, <a href="<?= site_url('route/mumbai-to-nashik') ?>">Nashik</a>, <a href="<?= site_url('route/mumbai-to-delhi') ?>">Delhi</a>, <a href="<?= site_url('route/mumbai-to-ahmedabad') ?>">Ahmedabad</a> and <a href="<?= site_url('route/mumbai-to-hyderabad') ?>">Hyderabad</a>.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Dedicated truck or part load?</h2>
            <p>This is the decision that changes your bill the most.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col"></th><th scope="col">Dedicated truck</th><th scope="col">Part load</th></tr></thead>
                <tbody>
                    <tr><th scope="row">Who else is on board</th><td class="wrap">Nobody. The truck carries only your goods.</td><td>One or more other households</td></tr>
                    <tr><th scope="row">Delivery date</th><td>Known within a day</td><td>A window of three to five days</td></tr>
                    <tr><th scope="row">Handling</th><td>Loaded once, unloaded once</td><td>May be shifted at a hub</td></tr>
                    <tr><th scope="row">Suits</th><td>2 BHK and larger, fixed dates</td><td>1 RK, 1 BHK, flexible dates</td></tr>
                    <tr><th scope="row">Cost</th><td>Higher</td><td class="wrap">Lower, you pay for the space used</td></tr>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>If you choose part load, ask how your goods are separated from the others. We number every carton, keep each household behind its own partition and give you the list. If goods will change trucks on the way, the quote must say so.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row gy-4 gx-lg-5">
            <div class="col-lg-6"><div class="frame"><?= img('packing-and-unpacking-services', 'Person closing a small carton on a glass table with packing paper beside it', 'photo') ?></div></div>
            <div class="col-lg-6 prose py-lg-4">
                <h2>Packing for distance</h2>
                <p>A local move asks the packing to survive one hour. An intercity move asks it to survive two to six days of vibration, heat and one or two rounds of rain.</p>
                <p>We use five-layer cartons for kitchen and fragile items because they hold their shape under a stack. Wooden furniture gets a soft layer against the polish and a stiff layer outside. Appliances are tied to the side rails of the truck. Nothing heavy sits above cabin height.</p>
                <p>Wooden crates are worth the money for stone tops, large mirrors, chandeliers, aquariums and televisions above 55 inches. For normal furniture they add weight without much benefit. We quote crates per item, so you can take one for the mirror and skip it for the rest.</p>
            </div>
        </div>
    </div>
</section>

<section class="section navy">
    <div class="container">
        <div class="section-head"><h2>A timeline that works</h2></div>
        <ol class="steps list-unstyled mb-0">
            <li><?= icon('currency-rupee') ?><h3>Three weeks before</h3><p class="mb-0">Get two or three written quotes on the same item list. Start selling what you will not take.</p></li>
            <li><?= icon('calendar-check') ?><h3>Ten days before</h3><p class="mb-0">Confirm the mover and date. Apply for vehicle papers and school transfer certificates.</p></li>
            <li><?= icon('box-seam') ?><h3>Three days before</h3><p class="mb-0">Pack personal bags. Finish food in the fridge. Tell your bank and delivery apps the new address.</p></li>
            <li><?= icon('truck') ?><h3>Loading day</h3><p class="mb-0">Check the numbered list, note the truck number and keep the signed copy.</p></li>
            <li><?= icon('house-door') ?><h3>Delivery day</h3><p class="mb-0">Be there or send someone. Open fragile cartons before the crew leaves.</p></li>
        </ol>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Papers for an interstate household move</h2>
            <p>Household goods do not need much paperwork, but a missing page can hold a truck at a check post.</p>
        </div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>Item list with approximate values.</strong> Prepared by us and signed by you.</div></li>
            <li><?= icon('check2') ?><div><strong>Declaration of used personal goods.</strong> It states that the items are not for sale.</div></li>
            <li><?= icon('check2') ?><div><strong>Copy of your photo ID.</strong> One copy travels with the driver.</div></li>
            <li><?= icon('check2') ?><div><strong>Consignment note.</strong> Also called the LR or GR. It names the sender, the receiver, the truck and the goods. Keep your copy until every claim period is over.</div></li>
            <li><?= icon('check2') ?><div><strong>Bills for new items.</strong> Anything unused and in a sealed box may need its invoice, and above the value limit an e-way bill.</div></li>
            <li><?= icon('check2') ?><div><strong>Vehicle RC and insurance.</strong> Only if a bike or car is going along. The owner's consent is needed if it is not in your name.</div></li>
        </ul>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">What you should know about delivery dates</h2>
        <div class="panel prose">
            <p>No honest mover can promise an hour for a truck that has to cross three states. What you can ask for is a date range, the truck number, the driver's phone number and a person in the office who answers.</p>
            <p>Plan your own travel around the last day of the range. If the window is Thursday to Saturday, do not schedule the landlord's handover for Thursday morning. Carry bedding, a change of clothes, a kettle and basic utensils. A family that can manage for two nights without its cartons rarely remembers a delay a month later.</p>
            <p>Delays have ordinary causes: a breakdown, heavy rain, a closed ghat road, or a city entry ban that starts an hour before the truck arrives. When one happens, you should hear it from us before you have to ask.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">Moving to Mumbai from another city</h2>
        <div class="panel prose">
            <p>We also bring households into Mumbai, Navi Mumbai and Thane. These jobs depend on finding a truck near you, so they need more notice than a move going out. Give us a range of about a week. We will tell you if we can do it, or if a mover in your own city will serve you better.</p>
            <p>Before you send a full load, measure the new flat. A sofa set that looked normal in Nagpur or Jaipur may take up the whole hall here. Ask the owner for the lift size and the width of the main door too.</p>
            <p>If you are bringing a vehicle to Maharashtra for the long term, read our blog post on <a href="<?= site_url('blog/moving-your-car-to-mumbai-noc-road-tax-registration') ?>">moving a car to Mumbai</a> before you leave. The no objection certificate has to come from your current RTO, and that is much simpler while you still live there.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Intercity shifting questions</h2>
            <p>Tap a question to read the answer. Not answered here? <a href="<?= site_url('contact') ?>">Send us your question</a>.</p>
        </div>
        <div class="row gx-3">
            <div class="col-lg-6">
                <details class="faq" name="faq" open>
                    <summary>How far in advance should I book an intercity move?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Ten days to two weeks. For month end or the May and June school holidays, three weeks.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Will my goods be moved from one truck to another?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Not with a dedicated truck. With part load it can happen at a hub, and we tell you before you book.</p></div>
                </details>
            </div>
            <div class="col-lg-6">
                <details class="faq" name="faq">
                    <summary>Can I track the truck?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>You get the vehicle number and the driver's contact, and you can call our office for an update at any time during working hours.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Is insurance required?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>It is optional, and for long routes we recommend it. The <a href="<?= site_url('transit-insurance') ?>">transit insurance</a> page shows what it covers and what it leaves out.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>How is the payment split?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Usually a booking amount, a larger part after loading and the rest at delivery. The exact split is written in the quote before you pay anything.</p></div>
                </details>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head"><h2>Add to your intercity move</h2></div>
        <?= view('Modules\Services\Views\service_cards', ['only' => ['car-transport', 'bike-transport', 'packing-unpacking', 'loading-unloading', 'storage']]) ?>
    </div>
</section>
