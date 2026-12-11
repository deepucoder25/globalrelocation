<div class="pagehead text-white">
    <div class="container">
        <div class="row gy-4 gx-lg-5 align-items-center">
            <div class="col-lg-7">
                <?= breadcrumb($crumbs) ?>
                <h1>Loading and unloading services in Mumbai</h1>
                <p class="lead mb-0">You have the truck and the cartons. You need people who know how to lift a fridge on a staircase and how to fill a truck so nothing falls.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="<?= site_url('contact') ?>" class="btn btn-primary" data-quote>Get a quote</a>
                    <?php if (site('phone')): ?><a href="<?= tel_link() ?>" class="btn btn-outline-light"><?= icon('telephone-fill') . ' ' . esc(site('phone')) ?></a><?php endif ?>
                </div>
            </div>
            <div class="col-lg-5"><div class="frame"><?= img('loading-and-unloading-services', 'Worker on a forklift moving pallets of cartons in a warehouse', 'photo', false) ?></div></div>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <h2 class="mb-4">When this service makes sense</h2>
        <div class="panel prose">
            <p>Plenty of people do not need a full moving package. Perhaps your company has sent a container, a relative has lent a truck, or a furniture shop delivers only to the ground floor. Perhaps you are moving a single cupboard from the second floor to the first.</p>
            <p>Hiring two men from the corner works until something slips. They bring no belts, no blankets and no trolley, and they leave when the job gets difficult. Our crew comes with equipment, a leader you can talk to, and a fixed price for the task.</p>
            <p>We also take on the other half of a move. If goods are arriving from another city and the transporter drops them at the gate, we can meet the truck, count the cartons, carry them up and assemble the furniture.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Crew size and time</h2>
            <p>For a building with a lift and the truck within 30 metres of the entrance.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">Job</th><th scope="col">People</th><th scope="col">Loading</th><th scope="col">Unloading</th></tr></thead>
                <tbody>
                    <tr><th scope="row">Single heavy item</th><td>2 to 4</td><td>30 to 60 minutes</td><td>30 to 60 minutes</td></tr>
                    <tr><th scope="row">1 BHK</th><td>3</td><td>1.5 hours</td><td>1 hour</td></tr>
                    <tr><th scope="row">2 BHK</th><td>4</td><td>2 to 2.5 hours</td><td>1.5 to 2 hours</td></tr>
                    <tr><th scope="row">3 BHK</th><td>5 to 6</td><td>3 to 4 hours</td><td>3 hours</td></tr>
                    <tr><th scope="row">20 foot container</th><td>6</td><td>4 to 5 hours</td><td>3 to 4 hours</td></tr>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>Each floor of stairs adds roughly 20 to 30 percent to the time. Rain adds more, because every item has to be covered twice.</p>
        </div>
    </div>
</section>

<section class="section navy">
    <div class="container">
        <div class="section-head"><h2>The order in which a truck is loaded</h2></div>
        <ol class="steps list-unstyled mb-0">
            <li><?= icon('boxes') ?><h3>Base row</h3><p class="mb-0">Fridge, washing machine, almirah and other heavy items stand against the cabin wall, tied to the side rails.</p></li>
            <li><?= icon('building') ?><h3>Flat panels</h3><p class="mb-0">Bed sides, headboards and table tops stand on edge along the sides, with padding between them.</p></li>
            <li><?= icon('box-seam') ?><h3>Cartons</h3><p class="mb-0">Books and kitchen boxes at the bottom, clothes and toys on top. Every row is level before the next begins.</p></li>
            <li><?= icon('shield-check') ?><h3>Soft layer</h3><p class="mb-0">Mattresses and cushions fill the gaps and stop the stack from moving.</p></li>
            <li><?= icon('tools') ?><h3>Last in</h3><p class="mb-0">Items you need first: the tool bag, the first-night box, cleaning things and plants.</p></li>
        </ol>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row gy-4 gx-lg-5">
            <div class="col-lg-6"><div class="frame"><?= img('home-shifting-services', 'Living room with a large sofa and television unit to be moved', 'photo') ?></div></div>
            <div class="col-lg-6 prose py-lg-4">
                <h2>Stairs, balconies and tight corners</h2>
                <p>The hardest metre of any move is usually the turn on a staircase. Before lifting, the crew leader measures the item and the narrowest point. If a sofa is 210 cm long and the landing is 180 cm wide, it has to stand upright, and the ceiling has to allow that.</p>
                <p>When it does not fit, there are three options. Take off the legs, arms or doors. Lower the item from a balcony with ropes and at least four people, if the building permits it and nobody has to lean over a railing to do it. Or leave it behind. Forcing it is how walls, sofas and fingers get hurt.</p>
                <p>Newly painted homes need corner guards and floor sheets. Tell us if the flooring is wood or fresh marble and we will bring extra covers.</p>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head"><h2>Heavy items we are asked to move</h2></div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('boxes', 'icon-lg') ?><h3>Double-door fridge</h3></div>
                    <p class="mb-0">Carried upright and never tilted beyond 45 degrees. Wait four to six hours before switching it on.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('tools', 'icon-lg') ?><h3>Treadmill and gym equipment</h3></div>
                    <p class="mb-0">Folded, locked and moved on a platform trolley. Motor covers are padded.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('house-door', 'icon-lg') ?><h3>Upright piano</h3></div>
                    <p class="mb-0">Moved on a dolly by four or more people. A tuner should visit two weeks after the move.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('cash-stack', 'icon-lg') ?><h3>Safe</h3></div>
                    <p class="mb-0">Emptied first. We check the weight against the lift limit and the floor it will stand on.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('building', 'icon-lg') ?><h3>Marble or granite tops</h3></div>
                    <p class="mb-0">Carried on edge, like a sheet of glass. Laid flat, they can crack under their own weight.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('people', 'icon-lg') ?><h3>Hospital bed</h3></div>
                    <p class="mb-0">Motorised beds are opened into sections. We coordinate with the equipment vendor when it is rented.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">How the work is priced</h2>
        <div class="panel prose">
            <p>You can book by the job or by the hour. By the job suits a full house, because you know the cost before we begin. By the hour suits uncertain work, such as unloading a truck that may arrive at ten or at two.</p>
            <p>The quote considers the number of items, the weight of the largest one, floors, lift size and the distance from truck to door. It includes belts, blankets and trolleys. It does not include packing material unless you ask for it.</p>
            <p>Waiting time is the usual extra. If our crew is at the gate and the truck is stuck near Nelamangala, the clock runs after a free period that is mentioned in the quote. Share the driver's number with us and we will time the crew to the truck and not to the plan.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head"><h2>Help us finish faster</h2></div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>Book the service lift</strong> for a fixed slot and ask for the padding to be put up before we arrive.</div></li>
            <li><?= icon('check2') ?><div><strong>Clear the passage.</strong> Shoe racks, cycles and plants in the corridor slow every single trip.</div></li>
            <li><?= icon('check2') ?><div><strong>Keep the truck close.</strong> Reserve space with two chairs or cones early in the morning.</div></li>
            <li><?= icon('check2') ?><div><strong>Close and tape every carton.</strong> Open boxes cannot be stacked.</div></li>
            <li><?= icon('check2') ?><div><strong>Mark the rooms at the new place.</strong> A sheet of paper on each door saves dozens of questions.</div></li>
            <li><?= icon('check2') ?><div><strong>Have one person give directions.</strong> Three people giving three instructions moves a sofa three times.</div></li>
        </ul>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">Receiving goods from another mover</h2>
        <div class="panel prose">
            <p>If another company packed and transported your goods, take a minute before our crew starts to unload. Photograph the seal on the truck door and the way the load looks when it opens. Count the cartons as they come off and compare the number with the delivery note. Write shortages or damage on that note before you sign it.</p>
            <p>We can help you count, but the claim is between you and the company that packed the goods. Clear photos taken before unloading keep that conversation short.</p>
            <p>When everything is inside, we assemble beds and tables if the parts and screws are there. If a packet of bolts is missing, common sizes are sold at any hardware shop, and special ones should be ordered from the furniture brand.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Loading and unloading questions</h2>
            <p>Tap a question to read the answer. Not answered here? <a href="<?= site_url('contact') ?>">Send us your question</a>.</p>
        </div>
        <div class="row gx-3">
            <div class="col-lg-6">
                <details class="faq" name="faq" open>
                    <summary>Can I book only two people for two hours?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes. Two hours is the usual minimum in Navi Mumbai. For Mumbai and Thane, travel time is added.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Will you load a truck from another company?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes. We need the truck size and the arrival time. The driver should agree that a third party is loading.</p></div>
                </details>
            </div>
            <div class="col-lg-6">
                <details class="faq" name="faq">
                    <summary>Do you bring a crane or a forklift?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>We can arrange one for machines and very heavy loads. It is quoted separately and needs a site check.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Who is responsible if an item breaks?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>We are responsible for damage caused by our handling, as set out in the <a href="<?= site_url('terms') ?>">terms</a>. Items that were badly packed by someone else are noted before we begin.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Do you also provide the truck?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes. If you want one, look at <a href="<?= site_url('services/goods-transport') ?>">goods transport</a> or ask for a full <a href="<?= site_url('services/home-shifting') ?>">home shifting</a> quote and compare.</p></div>
                </details>
            </div>
        </div>
    </div>
</section>
