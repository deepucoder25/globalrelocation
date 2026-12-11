<?php $rates = config('Rates') ?>
<div class="pagehead text-white">
    <div class="container">
        <div class="row gy-4 gx-lg-5 align-items-center">
            <div class="col-lg-7">
                <?= breadcrumb($crumbs) ?>
                <h1>Home shifting services in Mumbai</h1>
                <p class="lead mb-0">For families, flatmates and anyone with more than a few cartons. We pack the house, move it and fit the beds and tables back.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="<?= site_url('contact') ?>" class="btn btn-primary" data-quote>Get a quote</a>
                    <?php if (site('phone')): ?><a href="<?= tel_link() ?>" class="btn btn-outline-light"><?= icon('telephone-fill') . ' ' . esc(site('phone')) ?></a><?php endif ?>
                </div>
            </div>
            <div class="col-lg-5"><div class="frame"><?= img('home-shifting-services', 'Bright living room with a sofa, plants and wooden floor', 'photo', false) ?></div></div>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <h2 class="mb-4">What a full home shift covers</h2>
        <div class="panel prose">
            <p>For local prices and building rules, see our pages for <a href="<?= site_url('city/mumbai') ?>">Mumbai</a>, <a href="<?= site_url('city/navi-mumbai') ?>">Navi Mumbai</a> and <a href="<?= site_url('city/thane') ?>">Thane</a>. This page is about the work itself.</p>
            <p>A home shift starts with empty cartons and ends with your bed made. Between those two points there are about a dozen separate tasks, and most disputes come from one of them not being mentioned. So here is the list we work from.</p>
            <p>The crew brings cartons, bubble wrap, stretch film, corrugated sheet and tape. They pack every room, open beds and tables, carry everything to the truck, load it in the right order, drive, unload, place items in the rooms you point to, and reassemble the furniture they opened. They also take away the packing waste they create if you ask for unpacking.</p>
            <p>What sits outside the standard job: AC removal and refitting, geyser and chimney work, wall-mounted modular units, curtain rods, electrical wiring and cleaning. We can arrange an AC technician and list the cost in the same quote. For the rest, your building electrician is usually faster and cheaper.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>How much time and how many people</h2>
            <p>These are working figures for a home with a lift and nearby parking.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">Home</th><th scope="col">Cartons</th><th scope="col">Crew</th><th scope="col">Time within the city</th><th scope="col">Local price</th></tr></thead>
                <tbody>
                    <tr><th scope="row">1 RK or PG room</th><td>8 to 15</td><td>2</td><td>3 hours</td><td><?= $rates->range($rates->homes['few']['local']) ?></td></tr>
                    <tr><th scope="row">1 BHK</th><td>20 to 30</td><td>3</td><td>5 hours</td><td><?= $rates->range($rates->homes['1bhk']['local']) ?></td></tr>
                    <tr><th scope="row">2 BHK</th><td>35 to 55</td><td>4</td><td>7 hours</td><td><?= $rates->range($rates->homes['2bhk']['local']) ?></td></tr>
                    <tr><th scope="row">3 BHK</th><td>60 to 90</td><td>5 to 6</td><td>10 hours</td><td><?= $rates->range($rates->homes['3bhk']['local']) ?></td></tr>
                    <tr><th scope="row">4 BHK or villa</th><td>100 or more</td><td>6 to 8</td><td>1 to 2 days</td><td><?= $rates->range($rates->homes['4bhk']['local']) ?></td></tr>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>Use the <a href="<?= site_url('cost-calculator') ?>">cost calculator</a> to add floors and vehicles. For another city, see <a href="<?= site_url('services/intercity-shifting') ?>">intercity shifting</a>.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head"><h2>Room by room, the way the crew packs</h2></div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('box-seam', 'icon-lg') ?><h3>Kitchen</h3></div>
                    <p class="mb-0">This takes the longest. Glass, then steel, then dry groceries in sealed bags. Oil bottles are taped and kept upright in a separate carton.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('house-door', 'icon-lg') ?><h3>Bedrooms</h3></div>
                    <p class="mb-0">Clothes can stay in suitcases. Mattresses go into full covers. Beds are opened last so you can sleep the night before.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('boxes', 'icon-lg') ?><h3>Living room</h3></div>
                    <p class="mb-0">Television first, then frames, showpieces and lamps. Sofas are wrapped in foam and film with the legs removed if possible.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('building', 'icon-lg') ?><h3>Balcony and utility</h3></div>
                    <p class="mb-0">Plants, drying stands, buckets and the washing machine. Drain the machine pipe the evening before.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('people', 'icon-lg') ?><h3>Children's room</h3></div>
                    <p class="mb-0">Keep one bag of favourite toys and school books out. It makes the first night easier for everybody.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('file-earmark-text', 'icon-lg') ?><h3>Study</h3></div>
                    <p class="mb-0">Books go in small cartons only. Cables are tied and labelled by device so your desk works the same evening.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">Small flats, narrow stairs and no lift</h2>
        <div class="panel prose">
            <p>Homes in Mumbai are compact, and so is the way out of them. In an old chawl or a four-floor building, the staircase may be less than three feet wide. A king-size bed comes down only in pieces. A double-door fridge may have to go upright on two men's belts, with a third person guiding it at each landing.</p>
            <p>Please send us a photo of the stairs and of the lift door. If a sofa went up by rope through the balcony when you bought it, it will have to come down the same way. Tell us that before the quote, because it needs more people and permission from the society.</p>
            <p>When there is no space to pack inside the flat, we use the passage or the parking area. Ask your neighbours and the watchman a day earlier. It avoids an argument at 9 in the morning.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row gy-4 gx-lg-5">
            <div class="col-lg-6"><div class="frame"><?= img('living-room-after-shifting', 'Grey sofa with cushions in a sunlit living room', 'photo') ?></div></div>
            <div class="col-lg-6 prose py-lg-4">
                <h2>Moving within the same apartment complex</h2>
                <p>A shift from tower A to tower F looks like a small job, and the truck part of it is. The labour is nearly the same. Everything still has to be packed, carried down one lift and up another.</p>
                <p>Where you save is on packing depth. For a move of 300 metres, clothes can go on hangers and cushions can be carried loose. We use trolleys in the basement if the association allows it, and skip the truck altogether. Ask for a quote that mentions trolley movement, so that you are not charged for a vehicle that only circles the block.</p>
                <p>Book the service lift for both towers. That is the only part of an internal shift that regularly goes wrong.</p>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">Senior citizens, small children and pets</h2>
        <div class="panel prose">
            <p>Homes with elderly parents need a chair, a fan and one working bathroom until the very end. Tell us and the crew will leave that room for last. Keep medicines, reports and spectacles in a bag that nobody packs.</p>
            <p>If there is a toddler, plan for a relative's house or a neighbour during loading. Doors stay open for hours and heavy items move through them.</p>
            <p>Pets should be somewhere else on the day. Dogs get anxious around strangers who are carrying their furniture away, and cats slip out of open doors. We do not transport animals. For a train or flight, the railway and airline have their own rules for carriers and health certificates.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head"><h2>Five things to finish before we arrive</h2></div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>Empty the fridge</strong> and switch it off at least eight hours earlier so the water drains.</div></li>
            <li><?= icon('check2') ?><div><strong>Set aside valuables.</strong> Cash, jewellery, passports, property papers and laptops travel with you.</div></li>
            <li><?= icon('check2') ?><div><strong>Decide what is not coming.</strong> Put it in one corner with a note. It is easy to pack the wrong pile by mistake.</div></li>
            <li><?= icon('check2') ?><div><strong>Tell the security desk</strong> the vehicle type and expected time. The number follows on the morning of the move.</div></li>
            <li><?= icon('check2') ?><div><strong>Take photos</strong> of the wiring behind the TV and the computer. It saves half an hour at the other end.</div></li>
        </ul>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">Choosing between a full service and labour only</h2>
        <div class="panel prose">
            <p>You can hire a mini truck on an app and pack the house yourself. For a studio flat with little furniture that is often the sensible choice, and we would tell you so.</p>
            <p>It stops making sense when there is glass, a large fridge, or furniture that has to be opened. App drivers are not obliged to load, and the helpers you find at the gate have no packing material and no responsibility for damage.</p>
            <p>A middle path works for many people. You pack clothes, books and toiletries over a week. We handle the kitchen, the furniture and the truck. Tell us at the survey and the price drops accordingly. If you only want the packing or only the lifting, look at <a href="<?= site_url('services/packing-unpacking') ?>">packing and unpacking</a> and <a href="<?= site_url('services/loading-unloading') ?>">loading and unloading</a>.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Home shifting questions</h2>
            <p>Tap a question to read the answer. Not answered here? <a href="<?= site_url('contact') ?>">Send us your question</a>.</p>
        </div>
        <div class="row gx-3">
            <div class="col-lg-6">
                <details class="faq" name="faq" open>
                    <summary>Do I have to buy cartons?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>No. Cartons and packing material are part of the quote. If you are packing some things yourself, we can drop empty cartons a few days earlier.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Will the crew pack clothes in the wardrobe?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes, into cartons or your own suitcases. Please remove valuables first.</p></div>
                </details>
            </div>
            <div class="col-lg-6">
                <details class="faq" name="faq">
                    <summary>Can the move happen at night?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>It depends on both societies. Many do not allow lift use for shifting after 6 or 8 pm. Independent houses are more flexible.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>What if the new house is not ready on the day?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Call us as early as you can. Goods can be held on the truck for a short time at a daily charge, or moved to <a href="<?= site_url('services/storage') ?>">storage</a>.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Do you move plants?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>For a local move, yes, at your own risk and loaded last. For another city we advise giving them away, because most do not survive two days in a closed truck.</p></div>
                </details>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head"><h2>Often booked with a home shift</h2></div>
        <?= view('Modules\Services\Views\service_cards', ['only' => ['car-transport', 'bike-transport', 'packing-unpacking', 'loading-unloading', 'storage']]) ?>
    </div>
</section>
