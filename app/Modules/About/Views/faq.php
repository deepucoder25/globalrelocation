<?php $rates = config('Rates') ?>
<div class="pagehead text-white">
    <div class="container">
        <div class="row gy-4 gx-lg-5 align-items-center">
            <div class="col-lg-9">
                <?= breadcrumb($crumbs) ?>
                <h1>Frequently asked questions</h1>
                <p class="lead mb-0">Short answers first, with links to the page that explains more.</p>
            </div>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Booking, prices, packing, delivery and claims</h2>
            <p>Tap a question to read the answer. Not answered here? <a href="<?= site_url('contact') ?>">Send us your question</a>.</p>
        </div>
        <div class="row gx-3">
            <div class="col-lg-6">
                <details class="faq" name="faq" open>
                    <summary>How do I book a move?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Send the form or call us. We do a short survey on video or at your home, send a written quote, and reserve the crew once you confirm with a booking amount.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>How many days in advance should I book?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Five to seven days for a local move, ten to fourteen for another city, three to four weeks for an office and at least eight weeks for another country.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Can you help with a last-minute move?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Sometimes. Weekdays in the middle of the month are the easiest. Call instead of using the form, so we can check crews while you are on the line.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Can I change the date after booking?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes, if a crew is free on the new date. Tell us at least two days before. The conditions are in our <a href="<?= site_url('terms') ?>">terms</a>.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>How is the price calculated?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>From the volume of your goods, the distance, floors and lift access, carrying distance, packing needs, the date and extra work such as AC removal. The <a href="<?= site_url('packers-and-movers-charges') ?>">charges page</a> explains each part.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>What does a 1 BHK move cost in Mumbai?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>About <?= $rates->range($rates->homes['1bhk']['local']) ?> within the city, before GST and insurance.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Are there hidden charges?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Everything we know about is in the quote, including what is excluded. If the job changes on the day, the crew leader tells you the extra amount before starting that work.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>How can I pay?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>By bank transfer, UPI or cash against a receipt. Please pay only to an account in the company's name. Stages and amounts are written in the quote.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Do I get a GST invoice?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes. Give us your GSTIN and company name at booking if your employer is paying or reimbursing you.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Do you bring packing material?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes. Cartons, bubble wrap, foam, corrugated sheet, stretch film and tape are part of home and office moves. What each one is for is listed under <a href="<?= site_url('services/packing-unpacking') ?>">packing and unpacking</a>.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Can I pack some things myself?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Of course. Clothes, books and toys are good choices. Please leave glass, screens and appliances to the crew, because we cannot accept responsibility for what is inside cartons we did not pack.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Will you take furniture apart?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Beds, dining tables and most wardrobes, yes, and we put them back together. Modular units fixed to walls and very old furniture are discussed at the survey.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Which items do you refuse?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Gas cylinders, petrol, paint, acids, fireworks, weapons, alcohol in quantity, cash, jewellery, livestock and anything illegal.</p></div>
                </details>
            </div>
            <div class="col-lg-6">
                <details class="faq" name="faq">
                    <summary>What should I do with the fridge and washing machine?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Empty and switch off the fridge the night before. Drain the washing machine. Wait four to six hours after delivery before you switch the fridge on.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>How long will my move take?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>A 2 BHK inside the city takes about seven hours in total. Pune can be done in a day for smaller homes. Ahmedabad and Hyderabad take two to three days, and Delhi four to six.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Can I follow the truck?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>You receive the vehicle number and driver contact for intercity trips. Our office can also check the location for you.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>What if the delivery is late?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>We inform you of the reason and the new estimate. Carry two days of essentials for any intercity move so that a delay is only an inconvenience.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Is my move insured?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Transit insurance is optional and shown as its own line in the quote. Without it, our liability is limited as stated in the terms. See <a href="<?= site_url('transit-insurance') ?>">transit insurance</a>.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>What do I do if something is broken?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Write it on the delivery copy before signing, take photos, keep the packing and inform us the same day.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Can you store my goods?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes, by the month. Rates and conditions are on the <a href="<?= site_url('services/storage') ?>">storage</a> page.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Do you move cars and bikes?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes. Cars travel on a carrier, bikes in a closed truck or with your household goods. See <a href="<?= site_url('services/car-transport') ?>">car transport</a> and <a href="<?= site_url('services/bike-transport') ?>">bike transport</a>.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Do you transport business goods?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes. Take a <a href="<?= site_url('services/full-truck-load') ?>">full truck</a> for a large load or <a href="<?= site_url('services/part-load') ?>">part load</a> for a few cartons. For regular trips, see <a href="<?= site_url('services/business-logistics') ?>">business logistics</a>.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Can you send goods abroad?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes. For business cargo, see <a href="<?= site_url('services/import-export') ?>">import and export</a>. For household goods, see <a href="<?= site_url('services/international') ?>">international shifting</a>.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Do I need an e-way bill?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>For goods sold or sent by a business, generally yes when the value is above ₹50,000. Used household goods are normally exempt, but a signed item list should travel with them.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Which cities do you work in?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Pickups in <a href="<?= site_url('city/navi-mumbai') ?>">Navi Mumbai</a>, <a href="<?= site_url('city/mumbai') ?>">Mumbai</a> and <a href="<?= site_url('city/thane') ?>">Thane</a>, and deliveries across India.</p></div>
                </details>
                <?php if (site('address')): ?>
                <details class="faq" name="faq">
                    <summary>Can I visit your office?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes. The address is <?= esc(site('address')) ?>. Call first so that a planner is free.</p></div>
                </details>
                <?php endif ?>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">Three answers people do not expect</h2>
        <div class="panel prose">
            <p><strong>Moving less is better than moving cheaper.</strong> Customers ask for a discount of a thousand rupees and then pay several thousand to transport a cot that nobody has slept on for years. Walk through your home before the survey and be strict. Every item that stays behind lowers the price and shortens the day.</p>
            <p><strong>The most careful crew is not the fastest one.</strong> If a team packs a kitchen in forty minutes, look at the cartons. Wrapping thirty plates one by one takes time. Speed is useful on the staircase and harmful in the kitchen.</p>
            <p><strong>The paperwork protects you more than the packing does.</strong> Good packing prevents most damage. When something does go wrong, the item list with your notes and signature decides the result. Spend the ten minutes.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Questions we would ask you</h2>
            <p>Have these answers ready and your call with any mover will be short and useful.</p>
        </div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>What is the earliest and the latest date that works?</strong> A window of three days gives you a better price than a single date.</div></li>
            <li><?= icon('check2') ?><div><strong>Is there a service lift, and how large is it?</strong> A lift that takes a fridge may not take a king-size mattress.</div></li>
            <li><?= icon('check2') ?><div><strong>What is the heaviest thing you own?</strong> People forget the safe, the grinder and the water-filled aquarium.</div></li>
            <li><?= icon('check2') ?><div><strong>What is the most fragile?</strong> It decides whether a crate has to be ordered.</div></li>
            <li><?= icon('check2') ?><div><strong>Are both homes ready?</strong> Painters and movers do not work well in the same room.</div></li>
            <li><?= icon('check2') ?><div><strong>Who will be there?</strong> We need one name and number at each address.</div></li>
        </ul>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head"><h2>Find the long answer</h2></div>
        <div class="row g-3">
            <div class="col-md-6 col-lg-4">
                <div class="box link h-100">
                    <h3 class="mb-1"><a href="<?= site_url('how-it-works') ?>" class="stretched-link">How it works</a><?= icon('arrow-right') ?></h3>
                    <p class="mb-0">Every stage of a move and who does what.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box link h-100">
                    <h3 class="mb-1"><a href="<?= site_url('packers-and-movers-charges') ?>" class="stretched-link">Charges</a><?= icon('arrow-right') ?></h3>
                    <p class="mb-0">Price tables, extras and GST.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box link h-100">
                    <h3 class="mb-1"><a href="<?= site_url('moving-checklist') ?>" class="stretched-link">Moving checklist</a><?= icon('arrow-right') ?></h3>
                    <p class="mb-0">Tasks by week, from notice to first night.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box link h-100">
                    <h3 class="mb-1"><a href="<?= site_url('moving-tips') ?>" class="stretched-link">Moving tips</a><?= icon('arrow-right') ?></h3>
                    <p class="mb-0">Packing methods and how to avoid scams.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box link h-100">
                    <h3 class="mb-1"><a href="<?= site_url('transit-insurance') ?>" class="stretched-link">Transit insurance</a><?= icon('arrow-right') ?></h3>
                    <p class="mb-0">Cover, exclusions and claims.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box link h-100">
                    <h3 class="mb-1"><a href="<?= site_url('cost-calculator') ?>" class="stretched-link">Cost calculator</a><?= icon('arrow-right') ?></h3>
                    <p class="mb-0">A price range without giving your number.</p>
                </div>
            </div>
        </div>
    </div>
</section>
