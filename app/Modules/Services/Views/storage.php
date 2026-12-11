<?php $rates = config('Rates') ?>
<div class="pagehead text-white">
    <div class="container">
        <div class="row gy-4 gx-lg-5 align-items-center">
            <div class="col-lg-7">
                <?= breadcrumb($crumbs) ?>
                <h1>Household storage in Navi Mumbai</h1>
                <p class="lead mb-0">For the six weeks between two leases, the year abroad, or the renovation that was supposed to take a month.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="<?= site_url('contact') ?>" class="btn btn-primary" data-quote>Get a quote</a>
                    <?php if (site('phone')): ?><a href="<?= tel_link() ?>" class="btn btn-outline-light"><?= icon('telephone-fill') . ' ' . esc(site('phone')) ?></a><?php endif ?>
                </div>
            </div>
            <div class="col-lg-5"><div class="frame"><?= img('storage-and-warehouse-services', 'Rows of brown cartons stacked on both sides of a warehouse aisle', 'photo', false) ?></div></div>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Storage charges per month</h2>
            <p>Rates follow the space your goods take. Pickup, packing and delivery are charged once, separately from the monthly rent.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">Goods from</th><th scope="col">Monthly storage</th><th scope="col">Approximate space</th></tr></thead>
                <tbody>
                    <tr><th scope="row">Few items / 1 RK</th><td><?= $rates->range($rates->homes['few']['storage']) ?></td><td>30 to 50 sq ft</td></tr>
                    <tr><th scope="row">1 BHK</th><td><?= $rates->range($rates->homes['1bhk']['storage']) ?></td><td>50 to 80 sq ft</td></tr>
                    <tr><th scope="row">2 BHK</th><td><?= $rates->range($rates->homes['2bhk']['storage']) ?></td><td>90 to 130 sq ft</td></tr>
                    <tr><th scope="row">3 BHK</th><td><?= $rates->range($rates->homes['3bhk']['storage']) ?></td><td>150 to 200 sq ft</td></tr>
                    <tr><th scope="row">4 BHK / villa</th><td><?= $rates->range($rates->homes['4bhk']['storage']) ?></td><td>220 sq ft and above</td></tr>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>Before GST. The space is smaller than your home because goods are stacked. For stays above six months, ask for a longer-term rate.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">Who uses storage, and for how long</h2>
        <div class="panel prose">
            <p>The most common case is a gap between homes. The old lease ends on the 31st, the new flat is being painted until the 12th, and the furniture has nowhere to be. Two or three weeks of storage costs less than paying rent on both.</p>
            <p>The second case is a posting abroad. People leave for a year or two and are not sure about selling good furniture. Here it helps to do the arithmetic. If a 2 BHK is stored for two years, the total rent can exceed what the furniture is worth. Store what you would really miss, and sell the rest.</p>
            <p>Then there are renovations, estates that have to be settled between siblings, and small businesses that need a place for files, exhibition stalls or seasonal stock.</p>
        </div>
    </div>
</section>

<section class="section navy">
    <div class="container">
        <div class="section-head"><h2>How goods go in and come out</h2></div>
        <ol class="steps list-unstyled mb-0">
            <li><?= icon('search') ?><h3>Survey</h3><p class="mb-0">We list the items and estimate the space. You receive pickup, monthly and delivery charges together.</p></li>
            <li><?= icon('box-seam') ?><h3>Packing for storage</h3><p class="mb-0">Wrapping is different from a one-day move. Wood has to breathe, so we avoid sealing it in plastic.</p></li>
            <li><?= icon('clipboard-check') ?><h3>Inventory</h3><p class="mb-0">Every item gets a number and its condition is noted. You keep a signed copy.</p></li>
            <li><?= icon('boxes') ?><h3>Stacking</h3><p class="mb-0">Goods stand on pallets, away from outer walls, with your lot kept together.</p></li>
            <li><?= icon('truck') ?><h3>Release</h3><p class="mb-0">Give us notice of a few days with the delivery address. You check the same list when goods arrive.</p></li>
        </ol>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row gy-4 gx-lg-5">
            <div class="col-lg-6"><div class="frame"><?= img('cartons-handled-in-warehouse', 'Forklift lifting a pallet of sealed cartons inside a warehouse', 'photo') ?></div></div>
            <div class="col-lg-6 prose py-lg-4">
                <h2>What damages stored furniture</h2>
                <p>Four things ruin goods in storage: damp, insects, weight and dust. Each has a simple answer, and you should check for all four whichever company you choose.</p>
                <p>Damp comes from the floor and the outer walls, so goods must stand on pallets and not touch either. Insects come with food crumbs and old cardboard. We ask you to clean the kitchen items well and we do not accept open food. Weight matters because a mattress under a cupboard for six months will not recover its shape. Mattresses are stored standing or on top.</p>
                <p>Dust is the easiest one. Sofas and mattresses get a cloth or breathable cover, and cartons are sealed on all joints. From June to September the air in Mumbai is wet all day, so silica gel packets inside leather and electronics cartons are worth their small price.</p>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head"><h2>Getting your things ready for storage</h2></div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>Defrost and dry the fridge.</strong> Leave the door slightly open with a cloth tied to it. A closed wet fridge grows mould in two weeks.</div></li>
            <li><?= icon('check2') ?><div><strong>Drain the washing machine.</strong> Run an empty spin and remove water from the filter.</div></li>
            <li><?= icon('check2') ?><div><strong>Wash and dry all fabric.</strong> Curtains and bedsheets stored with stains will have them for life.</div></li>
            <li><?= icon('check2') ?><div><strong>Remove batteries</strong> from remotes, clocks and toys. They leak.</div></li>
            <li><?= icon('check2') ?><div><strong>Oil metal parts</strong> on bicycles, sewing machines and tools.</div></li>
            <li><?= icon('check2') ?><div><strong>Keep what you may need.</strong> Certificates, winter clothes and tax papers should stay with you. Reaching one carton in a stack takes time and a small charge.</div></li>
        </ul>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head"><h2>What we do not accept</h2></div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('x-lg', 'icon-lg') ?><h3>Anything that burns</h3></div>
                    <p class="mb-0">Gas cylinders, petrol, thinner, paint, fireworks and large power banks.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('x-lg', 'icon-lg') ?><h3>Food and plants</h3></div>
                    <p class="mb-0">Open grains, spices and living things attract insects and spoil.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('x-lg', 'icon-lg') ?><h3>Cash and jewellery</h3></div>
                    <p class="mb-0">Use a bank locker. No household storage policy covers them.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('x-lg', 'icon-lg') ?><h3>Original documents</h3></div>
                    <p class="mb-0">Property papers, passports and certificates should not be in a warehouse.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">Questions to ask any storage company</h2>
        <div class="panel prose">
            <p>Can I see the place? A company that cannot show you the warehouse, or at least a video with today's date, may be renting space from somebody else.</p>
            <p>Who else has access? Find out who holds the keys, whether there are cameras, and how visitors are recorded. Ask about fire extinguishers and when they were last checked.</p>
            <p>Is it insured, and for what amount? Cover for stored goods is different from transit cover. You usually have to declare a value and pay a premium. Our <a href="<?= site_url('transit-insurance') ?>">transit insurance</a> page explains the difference.</p>
            <p>What happens if I pay late? The agreement should say how much notice you get before goods can be held or disposed of. Read that clause before anything else, and give a second contact number in case you are travelling.</p>
            <p>How do you charge for part of a month? Some companies bill by the day after the first month, some charge for the full month. Both are fair if they are written down.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">Storing a vehicle</h2>
        <div class="panel prose">
            <p>Bikes and cars can be stored for shorter periods, depending on space. The vehicle should be clean, with little fuel, and the battery terminal disconnected. Tyres are inflated a little above normal because they lose air while standing.</p>
            <p>A car that stands still for more than two months needs attention: a start every few weeks, fresh fuel at the end and a battery check. If nobody can do that for you, selling the car before a long posting is often wiser.</p>
            <p>If you need the vehicle in another city rather than in a shed, compare with <a href="<?= site_url('services/car-transport') ?>">car transport</a> or <a href="<?= site_url('services/bike-transport') ?>">bike transport</a>. Sending it directly costs less than storing it and sending it later.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Storage questions</h2>
            <p>Tap a question to read the answer. Not answered here? <a href="<?= site_url('contact') ?>">Send us your question</a>.</p>
        </div>
        <div class="row gx-3">
            <div class="col-lg-6">
                <details class="faq" name="faq" open>
                    <summary>What is the minimum storage period?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>One month is the usual minimum. For a gap of a few days, ask whether the goods can stay loaded on the truck at a daily rate.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Can I visit my goods?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes, by appointment. Taking out single items is possible, and there may be a handling charge if other lots have to be moved.</p></div>
                </details>
            </div>
            <div class="col-lg-6">
                <details class="faq" name="faq">
                    <summary>Will you deliver to another city afterwards?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes. Goods leave storage and go straight onto an intercity truck. See <a href="<?= site_url('services/intercity-shifting') ?>">intercity shifting</a>.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>How do I pay while I am abroad?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>By bank transfer or online, monthly or for several months at once. You receive an invoice each time.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Do you store office files?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes, in sealed and numbered boxes. We store the boxes. We do not offer scanning or file retrieval.</p></div>
                </details>
            </div>
        </div>
    </div>
</section>
