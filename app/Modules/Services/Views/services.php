<div class="pagehead text-white">
    <div class="container">
        <div class="row gy-4 gx-lg-5 align-items-center">
            <div class="col-lg-7">
                <?= breadcrumb($crumbs) ?>
                <h1>Our relocation and logistics services</h1>
                <p class="lead mb-0">House moves on one side, business goods on the other, and one team for both. Some people need all the steps of a house move, others need four men and a truck for two hours.</p>
            </div>
            <div class="col-lg-5"><div class="frame"><?= img('cartons-handled-in-warehouse', 'Cartons being moved on a forklift through a warehouse', 'photo', false) ?></div></div>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Relocation services</h2>
            <p>For homes, offices and vehicles. Each page has prices or cost factors, the steps we follow and answers to common questions.</p>
        </div>
        <?= view('Modules\Services\Views\service_cards', ['group' => 'Relocation']) ?>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Logistics services</h2>
            <p>For business goods and stock: full trucks, shared trucks, storage, import and export. Shifting to another country is here too.</p>
        </div>
        <?= view('Modules\Services\Views\service_cards', ['group' => 'Logistics']) ?>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">Not sure which one applies to you?</h2>
        <div class="panel prose">
            <p>Start from the distance. If both addresses are in Mumbai, Navi Mumbai or Thane, you want <a href="<?= site_url('services/home-shifting') ?>">home shifting</a>. If one of them is in another city, read <a href="<?= site_url('services/intercity-shifting') ?>">intercity shifting</a>, because packing, papers and dates work differently there.</p>
            <p>Then think about what you can do yourself. Many people are happy to fill cartons with clothes and books, and only want help with glass and furniture. That is covered by <a href="<?= site_url('services/packing-unpacking') ?>">packing</a>. Others have a truck from their company and need hands to load it, which is <a href="<?= site_url('services/loading-unloading') ?>">loading and unloading</a>.</p>
            <p>Vehicles are always separate, even when they travel at the same time. A bike can ride with your furniture. A car goes on its own carrier.</p>
            <p>If the two dates do not meet, add <a href="<?= site_url('services/storage') ?>">storage</a>. It is cheaper than paying rent on two homes, up to a point, and the storage page shows where that point is.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Services at a glance</h2>
            <p>Booking times are what we suggest for a normal week. Month end needs longer.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">Service</th><th scope="col">Best for</th><th scope="col">Book ahead</th><th scope="col">Price depends on</th></tr></thead>
                <tbody>
                    <tr><th scope="row" class="wrap"><a href="<?= site_url('services/home-shifting') ?>">Home shifting</a></th><td>Flats, houses, villas</td><td>5 to 7 days</td><td class="wrap">Volume, floors, carrying distance</td></tr>
                    <tr><th scope="row" class="wrap"><a href="<?= site_url('services/intercity-shifting') ?>">Intercity shifting</a></th><td>Moves to another state</td><td>10 to 14 days</td><td class="wrap">Volume, distance, part or full truck</td></tr>
                    <tr><th scope="row" class="wrap"><a href="<?= site_url('services/office-relocation') ?>">Office relocation</a></th><td>Offices, clinics, shops</td><td>3 to 4 weeks</td><td class="wrap">Desks, IT equipment, night work</td></tr>
                    <tr><th scope="row" class="wrap"><a href="<?= site_url('services/car-transport') ?>">Car transport</a></th><td>Moves above 600 km</td><td>7 to 10 days</td><td class="wrap">Distance, car size, carrier type</td></tr>
                    <tr><th scope="row" class="wrap"><a href="<?= site_url('services/bike-transport') ?>">Bike transport</a></th><td>Bikes and scooters</td><td>5 to 7 days</td><td class="wrap">Distance, engine size, shared or not</td></tr>
                    <tr><th scope="row"><a href="<?= site_url('services/storage') ?>">Storage</a></th><td>Gaps between homes</td><td>3 to 5 days</td><td>Space and number of months</td></tr>
                    <tr><th scope="row" class="wrap"><a href="<?= site_url('services/international') ?>">International shifting</a></th><td>Moves abroad</td><td>8 to 10 weeks</td><td class="wrap">Cubic metres, sea or air, country</td></tr>
                    <tr><th scope="row" class="wrap"><a href="<?= site_url('services/goods-transport') ?>">Goods transport</a></th><td>Stock, machines, single items</td><td>1 to 3 days</td><td>Vehicle size, weight, distance</td></tr>
                    <tr><th scope="row" class="wrap"><a href="<?= site_url('services/full-truck-load') ?>">Full truck load</a></th><td>Large loads, fixed dates</td><td>1 to 3 days</td><td>Truck size, route, date</td></tr>
                    <tr><th scope="row" class="wrap"><a href="<?= site_url('services/part-load') ?>">Part load</a></th><td>A few cartons to half a truck</td><td>1 to 3 days</td><td>Weight or volume, distance</td></tr>
                    <tr><th scope="row" class="wrap"><a href="<?= site_url('services/business-logistics') ?>">Business logistics</a></th><td>Regular trips, stock</td><td>Before the first trip</td><td class="wrap">Trips per month, vehicle, storage</td></tr>
                    <tr><th scope="row" class="wrap"><a href="<?= site_url('services/import-export') ?>">Import and export</a></th><td>Business cargo</td><td>1 to 3 weeks</td><td class="wrap">Volume, sea or air, terms of sale</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head"><h2>What is common to every job</h2></div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('search', 'icon-lg') ?><h3>We look before we quote</h3></div>
                    <p class="mb-0">On video or in person. A price without a survey is a guess, and guesses grow on moving day.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('file-earmark-text', 'icon-lg') ?><h3>The quote is written</h3></div>
                    <p class="mb-0">It names the items, the floors, the material, the vehicle and what is not included.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('clipboard-check', 'icon-lg') ?><h3>There is a numbered list</h3></div>
                    <p class="mb-0">You sign it at loading and check it at delivery. It is the basis for any claim.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('people', 'icon-lg') ?><h3>One person is in charge</h3></div>
                    <p class="mb-0">The crew leader at your door can answer questions and make decisions.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('shield-check', 'icon-lg') ?><h3>Insurance is explained</h3></div>
                    <p class="mb-0">You choose whether to take it, after reading <a href="<?= site_url('transit-insurance') ?>">what it covers</a>.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('cash-stack', 'icon-lg') ?><h3>The payment split is fixed</h3></div>
                    <p class="mb-0">You know how much is due at booking, at loading and at delivery before you pay anything.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="row gy-4 gx-lg-5">
            <div class="col-lg-6"><div class="frame"><?= img('goods-transport-services', 'White trucks parked side by side in a transport yard', 'photo') ?></div></div>
            <div class="col-lg-6 prose py-lg-4">
                <h2>Booking two or more services together</h2>
                <p>Combining services saves money when they share a truck, a crew or a visit. A bike sent with household goods on a dedicated truck costs little more than its packing. Storage that begins on the day of your house move uses the same crew and the same packing, so you are not charged for loading twice.</p>
                <p>It does not save money when the services have nothing in common. A car on a carrier costs the same whether or not we also move your furniture, and you should be suspicious of anyone who offers it "free" with a house move. The amount is somewhere in the other figure.</p>
                <p>Ask for each service on its own line in the quote. You can then see what you are paying for and drop one without restarting the discussion. The <a href="<?= site_url('cost-calculator') ?>">cost calculator</a> lets you try combinations before you call.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">What we do not do</h2>
        <div class="panel prose">
            <p>It helps to know this early. We do not transport animals, cash, jewellery, fuel, gas cylinders or anything illegal. We do not process vehicle registration at the RTO. We do not carry out plumbing, painting, pest control or deep cleaning, though we can tell you when in the schedule they fit best: pest control and painting before the furniture arrives, cleaning one day before, and plumbing as soon as you get the keys.</p>
            <p>Electrical work is limited. The crew will unplug and place appliances, but fixing a fan, a geyser or a wall-mounted television needs an electrician. AC removal is done by a technician we can arrange at a separate charge.</p>
        </div>
    </div>
</section>

<section class="section navy">
    <div class="container">
        <div class="section-head"><h2>From first call to final signature</h2></div>
        <ol class="steps list-unstyled mb-0">
            <li><?= icon('telephone-fill') ?><h3>Talk</h3><p class="mb-0">Five minutes about the addresses, the date and the large items.</p></li>
            <li><?= icon('camera') ?><h3>Show</h3><p class="mb-0">A video call or a visit so we can count and measure.</p></li>
            <li><?= icon('clipboard-check') ?><h3>Agree</h3><p class="mb-0">You receive the quote, ask for changes and confirm with a booking amount.</p></li>
            <li><?= icon('truck') ?><h3>Move</h3><p class="mb-0">The crew arrives in the agreed slot and works through the list.</p></li>
        </ol>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Questions about our services</h2>
            <p>Tap a question to read the answer. Not answered here? <a href="<?= site_url('contact') ?>">Send us your question</a>.</p>
        </div>
        <div class="row gx-3">
            <div class="col-lg-6">
                <details class="faq" name="faq" open>
                    <summary>Can I change the service after booking?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes. Adding unpacking or storage is simple up to the day before. Adding a car or a larger truck needs more notice. The quote is revised in writing.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Do you work with housing societies and IT parks?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes. Send us the move-in rules and the contact of the facility office. We provide the vehicle number and crew names where a gate pass is needed.</p></div>
                </details>
            </div>
            <div class="col-lg-6">
                <details class="faq" name="faq">
                    <summary>Are packing materials included?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>In home, office and intercity moves, yes. For labour-only bookings they are optional.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Which areas do you cover?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p><a href="<?= site_url('city/navi-mumbai') ?>">Navi Mumbai</a>, Mumbai and Thane for pickup, and the rest of India for delivery. See <a href="<?= site_url('city') ?>">where we work</a>.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Do you give a GST invoice?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes. Share your GSTIN at booking if you need it in your company's name.</p></div>
                </details>
            </div>
        </div>
    </div>
</section>
