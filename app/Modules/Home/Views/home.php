<?php $rates = config('Rates') ?>
<?= view('Modules\Template\Views\slider') ?>

<section class="section">
    <div class="container">
        <div class="row gy-4 gx-lg-5">
            <div class="col-lg-6"><div class="frame"><?= img('state/mumbai-city-skyline', 'Mumbai skyline with towers above trees and low buildings', 'photo') ?></div></div>
            <div class="col-lg-6 prose py-lg-4">
                <h2>Relocation or logistics: which one do you need?</h2>
                <p>People use both words for the same truck, but the work is different.</p>
                <p><strong>Relocation is moving a place.</strong> It could be your 2BHK in Vashi, an office in Belapur or the car you want to send to Delhi. The goods are used, every item is a different shape, and most of the time goes into packing. You are paying for hands and care as much as for diesel.</p>
                <p><strong>Logistics is moving stock.</strong> Forty cartons for a dealer in Pune, a machine from Rabale MIDC, or an export shipment going to the port at Nhava Sheva. The goods are usually packed already. What matters is the right truck, correct papers and a delivery that the receiver can plan for.</p>
                <?php if (site('startYear')): ?>
                <p><?= esc(site('company3')) ?> does both, and has done since <?= esc(site('startYear')) ?>. Tell us what is moving, from where, and by when. If you pick the wrong service on the form, we will sort it out on the call.</p>
                <?php endif ?>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Relocation services</h2>
            <p>For families, students, offices and vehicle owners. You can book the full move or just one part, such as packing or loading.</p>
        </div>
        <?= view('Modules\Services\Views\service_cards', ['only' => ['home-shifting', 'intercity-shifting', 'office-relocation', 'car-transport', 'bike-transport']]) ?>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Logistics services</h2>
            <p>For shops, factories, online sellers and traders. Take a full truck, share one, or ship to another country. <a href="<?= site_url('services') ?>">See all services</a>.</p>
        </div>
        <?= view('Modules\Services\Views\service_cards', ['only' => ['full-truck-load', 'part-load', 'import-export', 'business-logistics', 'international']]) ?>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>House shifting charges from Mumbai and Navi Mumbai</h2>
            <p>These are approximate. They include packing material, labour, truck, loading and unloading for a normal household. GST and transit insurance are extra.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">Home size</th><th scope="col">Within the city</th><th scope="col">To Pune</th><th scope="col">To Ahmedabad</th><th scope="col">To Hyderabad</th></tr></thead>
                <tbody>
                    <?php foreach ($rates->homeRows(['Pune', 'Ahmedabad', 'Hyderabad']) as $row): ?>
                    <tr><th scope="row"><?= $row[0] ?></th><td><?= $row[1] ?></td><td><?= $row[2] ?></td><td><?= $row[3] ?></td><td><?= $row[4] ?></td></tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>Your own price is fixed after we see the item list. Try the <a href="<?= site_url('cost-calculator') ?>">cost calculator</a> for a quick range, or read the <a href="<?= site_url('packers-and-movers-charges') ?>">charges page</a> to see where the money goes.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">What decides the cost</h2>
        <div class="panel prose">
            <p><strong>How much you have.</strong> A 1BHK often fits in a small tempo. A furnished 3BHK needs a 14 foot truck or bigger. For business goods, we look at the weight and also at the space. Ten cartons of cushions can take more room than ten bags of cement.</p>
            <p><strong>Floors and lifts.</strong> Many older CIDCO buildings in Navi Mumbai have no lift. Carrying a fridge down from the 4th floor is slow work, so stairs are charged per floor.</p>
            <p><strong>How close the truck can stand.</strong> If the tempo waits outside the society gate, every item has to be walked to it. That needs more time or more people.</p>
            <p><strong>Distance and toll.</strong> Within the city this is a small part of the bill. On a trip to Delhi it is most of it.</p>
            <p><strong>The date.</strong> The last and first few days of the month get booked first, because that is when rent agreements end. A weekday in the middle of the month is easier, and often cheaper.</p>
            <p><strong>Extra work.</strong> Removing a split AC, opening a hydraulic bed or making a wooden crate for a glass top is listed separately in the quote. You can say no to any of it.</p>
        </div>
    </div>
</section>

<section class="section navy">
    <div class="container">
        <div class="section-head"><h2>How a job runs, from call to delivery</h2></div>
        <ol class="steps list-unstyled mb-0">
            <li><?= icon('telephone-fill') ?><h3>You call or send the form</h3><p class="mb-0">We ask for both addresses, the date and what has to move.</p></li>
            <li><?= icon('search') ?><h3>We check the goods</h3><p class="mb-0">On a video call or at your place. For cargo, the weight and carton sizes are enough.</p></li>
            <li><?= icon('currency-rupee') ?><h3>You get a written quote</h3><p class="mb-0">It shows what is included, what is extra and when to pay.</p></li>
            <li><?= icon('box-seam') ?><h3>Packing</h3><p class="mb-0">Household items are packed by our crew and numbered. Business cargo is counted.</p></li>
            <li><?= icon('truck') ?><h3>Loading and transport</h3><p class="mb-0">You keep a copy of the item list and get the vehicle number.</p></li>
            <li><?= icon('house-door') ?><h3>Delivery</h3><p class="mb-0">Count the goods, check the fragile ones and sign. Beds are fitted back before the crew leaves.</p></li>
        </ol>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>How household goods and cargo are packed</h2>
            <p>Not everything needs three layers. This is what we normally use.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('box-seam', 'icon-lg') ?><h3>Kitchen and glass</h3></div>
                    <p class="mb-0">Each plate is wrapped in paper and kept standing in a strong carton. Glasses get bubble wrap, and gaps are filled so nothing moves.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('house-door', 'icon-lg') ?><h3>Beds, sofas, wardrobes</h3></div>
                    <p class="mb-0">Foam or a blanket goes on first, then corrugated sheet, then stretch film. Screws go in one pouch taped to the furniture.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('boxes', 'icon-lg') ?><h3>TV, fridge, washing machine</h3></div>
                    <p class="mb-0">Foam sheet on the screen and a hard carton over it. Empty and switch off the fridge the night before.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('bicycle', 'icon-lg') ?><h3>Bikes and cars</h3></div>
                    <p class="mb-0">We take photos before loading. Bikes are wrapped at the tank, mirrors and handle. <a href="<?= site_url('services/bike-transport') ?>">Bike transport</a> has the details.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('truck', 'icon-lg') ?><h3>Cartons and pallets</h3></div>
                    <p class="mb-0">Cartons are taped and strapped. Heavy ones go at the bottom. For shared trucks, write the receiver's name on two sides.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('file-earmark-text', 'icon-lg') ?><h3>Please carry these yourself</h3></div>
                    <p class="mb-0">Cash, gold, passports, property papers and medicines. We don't load them, and you shouldn't hand them to any mover.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Papers: LR, GST invoice and e-way bill</h2>
            <p>A missing paper can stop a truck on the road. You don't need all of these for every job.</p>
        </div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>LR or bilty.</strong> The consignment note with the sender, receiver, vehicle number and goods. Every intercity load has one. Keep your copy until you have checked the goods.</div></li>
            <li><?= icon('check2') ?><div><strong>Item list.</strong> For a house move. It has the item, its condition and an approximate value, and you sign it.</div></li>
            <li><?= icon('check2') ?><div><strong>GST invoice or delivery challan.</strong> Business goods travel with one of these. An invoice is for a sale. A challan is for stock going to your own branch or a machine going for repair.</div></li>
            <li><?= icon('check2') ?><div><strong>E-way bill.</strong> Generally needed when goods are worth more than ₹50,000. Used household goods are normally exempt, but carry the signed list. Limits inside a state can differ, so ask your accountant.</div></li>
            <li><?= icon('check2') ?><div><strong>Shipping papers.</strong> Exports and imports also need an IEC, a packing list and customs filing. <a href="<?= site_url('services/import-export') ?>">Import and export</a> explains who prepares what.</div></li>
            <li><?= icon('check2') ?><div><strong>RC, insurance and PUC.</strong> Copies are needed if a car or bike is going on the truck.</div></li>
        </ul>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="row gy-4 gx-lg-5 flex-lg-row-reverse">
            <div class="col-lg-6"><div class="frame"><?= img('state/mumbai-road-and-skyline', 'View of the Mumbai skyline from the sea link road', 'photo') ?></div></div>
            <div class="col-lg-6 prose py-lg-4">
                <h2>Truck timings, society lifts and gate rules</h2>
                <p>A truck can't enter Mumbai at any hour it likes. From 1 February 2026, the traffic police barred heavy vehicles in the morning and evening peak, 8 to 11 am and 5 to 9 pm, with tighter night-only hours for South Mumbai. <a href="https://www.moneylife.in/article/mumbai-traffic-rules-tightened-from-1st-february-heavy-vehicles-barred-in-peak-hours-parking-curbs-enforced/79546.html" target="_blank" rel="noopener">Moneylife has the details</a>. Navi Mumbai and Thane have their own traffic police and their own orders. These rules change, so we check them again when we fix your time.</p>
                <p>For a local move, we prefer to start early. If the tempo is loaded before lunch, it can usually reach the other side of the creek before the evening rush.</p>
                <p>Then there is the society. Most ask for a letter from the owner or an NOC, a day's notice and lift permission. Some take a deposit. Some don't allow shifting on Sundays or after 6 pm. Ask your society office at least three days before, and tell us what they said. Please check the lift size too. A king-size mattress often has to go by the stairs.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Where we work</h2>
            <p>Pickup is mostly from Navi Mumbai, Mumbai and Thane. Delivery can be in any city a truck can reach. <a href="<?= site_url('city') ?>">See all locations</a>.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> Navi Mumbai</h3>
                    <p>Our own side of the creek. Small jobs and short-notice moves are easiest here. <a href="<?= site_url('city/navi-mumbai') ?>">More about Navi Mumbai</a>.</p>
                    <ul class="places list-unstyled mb-0"><li>Koparkhairane</li><li>Ghansoli</li><li>Vashi</li><li>Airoli</li><li>Sanpada</li><li>Nerul</li><li>Seawoods</li><li>Belapur</li><li>Kharghar</li><li>Panvel</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> Mumbai</h3>
                    <p>Narrow lanes and little parking in many parts. We often use a smaller tempo and make the timing fit the traffic rules. <a href="<?= site_url('city/mumbai') ?>">More about Mumbai</a>.</p>
                    <ul class="places list-unstyled mb-0"><li>Chembur</li><li>Ghatkopar</li><li>Powai</li><li>Mulund</li><li>Andheri</li><li>Goregaon</li><li>Borivali</li><li>Bandra</li><li>Dadar</li><li>Worli</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> Thane and nearby</h3>
                    <p>Large complexes with service lifts and gate passes. Ghodbunder Road needs an early start. <a href="<?= site_url('city/thane') ?>">More about Thane</a>.</p>
                    <ul class="places list-unstyled mb-0"><li>Thane West</li><li>Ghodbunder Road</li><li>Kalwa</li><li>Dombivli</li><li>Kalyan</li><li>Bhiwandi</li></ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box h-100">
                    <h3><?= icon('geo-alt-fill') ?> MIDC and market areas</h3>
                    <p>Factory dispatch, godown pickup and dealer supply.</p>
                    <ul class="places list-unstyled mb-0"><li>Turbhe</li><li>Pawane</li><li>Mahape</li><li>Rabale</li><li>Taloja</li><li>APMC Vashi</li></ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Distance, vehicle transport cost and transit time</h2>
            <p>Road distance from Navi Mumbai, rounded. Car and bike prices are approximate and before GST.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">Destination</th><th scope="col">Distance</th><th scope="col">Bike</th><th scope="col">Car</th><th scope="col">Transit by truck</th></tr></thead>
                <tbody>
                    <?php foreach ($rates->vehicleRows(['Pune', 'Surat', 'Ahmedabad', 'Goa', 'Hyderabad', 'Chennai', 'Delhi', 'Kolkata']) as $row): ?>
                    <tr><th scope="row"><?= $row[0] ?></th><td><?= $row[1] ?></td><td><?= $row[2] ?></td><td><?= $row[3] ?></td><td><?= $row[4] ?></td></tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>The days are counted after the truck leaves. Shared trucks take longer. Route pages: <a href="<?= site_url('route/mumbai-to-pune') ?>">Mumbai to Pune</a>, <a href="<?= site_url('route/mumbai-to-nashik') ?>">Mumbai to Nashik</a>, <a href="<?= site_url('route/mumbai-to-delhi') ?>">Mumbai to Delhi</a>, <a href="<?= site_url('route/mumbai-to-ahmedabad') ?>">Mumbai to Ahmedabad</a>, <a href="<?= site_url('route/mumbai-to-hyderabad') ?>">Mumbai to Hyderabad</a>.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Check these before you pay an advance</h2>
            <p>The common trick is simple. You get a very low price on the phone, pay an advance, and the bill goes up once your goods are on the truck. Ask these questions to every mover, including us.</p>
        </div>
        <ul class="ticks list-unstyled mb-0">
            <?php if (site('address')): ?>
            <li><?= icon('check2') ?><div><strong>Can I visit the office?</strong> The address on the quote should be a real one. Ours is <?= esc(site('address')) ?>.</div></li>
            <?php endif ?>
            <li><?= icon('check2') ?><div><strong>Is the item list in the quote?</strong> A total on WhatsApp isn't enough. The floor, lift and extra work should be written too.</div></li>
            <li><?= icon('check2') ?><div><strong>Whose name is on the UPI or bank account?</strong> It should match the company on the bill.</div></li>
            <li><?= icon('check2') ?><div><strong>How much is the advance?</strong> Be careful if someone wants most of the money before packing.</div></li>
            <li><?= icon('check2') ?><div><strong>What if something breaks?</strong> Ask about insurance and the time limit for a claim before loading, not after.</div></li>
        </ul>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">If goods are late or damaged</h2>
        <div class="panel prose">
            <p>Trucks break down. Ghats get blocked in the rain. When your load is delayed, you should get a call with the reason and a new time. For an intercity move, keep two days of clothes, chargers, medicines and school papers with you.</p>
            <p>Damage needs to be written down. Open the fragile cartons while the crew is still there. If a table has a new scratch or a carton is wet, write it on the delivery copy before signing, take photos and tell us the same day.</p>
            <p>Transit insurance is optional. If you take it, the claim goes to the insurer with the item list and photos. If you don't, our responsibility is limited to what the <a href="<?= site_url('terms') ?>">terms</a> say. Read <a href="<?= site_url('transit-insurance') ?>">how transit insurance works</a> before you decide, mainly if you are sending a new TV, a machine or stock.</p>
        </div>
    </div>
</section>

<?= view('Modules\Reviews\Views\latest_reviews', ['heading' => 'What customers wrote', 'class' => 'section']) ?>

<?= view('Modules\Blog\Views\latest_posts', ['heading' => 'Guides before you move', 'class' => 'section']) ?>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Relocation and logistics questions</h2>
            <p>Tap a question to read the answer. Not answered here? <a href="<?= site_url('contact') ?>">Send us your question</a>.</p>
        </div>
        <div class="row gx-3">
            <div class="col-lg-6">
                <details class="faq" name="faq" open>
                    <summary>What is the difference between relocation and logistics?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Relocation means shifting a home, office or personal vehicle, with packing. Logistics means moving business goods, by full truck, part load or as an import or export shipment.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>How much does house shifting cost in Mumbai?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Plan for about <?= $rates->range($rates->homes['1bhk']['local']) ?> for a 1BHK and <?= $rates->range($rates->homes['2bhk']['local']) ?> for a 2BHK within the city, before GST. Stairs, long carrying and month-end dates push it up.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>How early should I book?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>A week is fine for a local move. Take two weeks for another city. A truck for business goods can often be arranged in one to three days.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Can I send only a few things?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes. A student's bed, table and ten cartons can go in a small tempo, or by <a href="<?= site_url('services/part-load') ?>">part load</a> to another city.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Full truck or part load: which is cheaper?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Part load, if your goods take less than about half a truck and the date can move a little. Above that, compare it with a <a href="<?= site_url('services/full-truck-load') ?>">full truck</a>.</p></div>
                </details>
            </div>
            <div class="col-lg-6">
                <details class="faq" name="faq">
                    <summary>Do you handle import and export goods?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes, by sea and air, with pickup, packing and help with the papers. Start at <a href="<?= site_url('services/import-export') ?>">import and export</a>.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Can you store my goods?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes, by the month. Household goods and business stock are kept with an item list. See <a href="<?= site_url('services/storage') ?>">storage</a>.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Will I get a GST bill?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes. Tell us the company name and GSTIN while booking. GST is shown as a separate line.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>What will you not carry?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Gas cylinders, petrol, paint, acid, fireworks, cash, jewellery and anything illegal.</p></div>
                </details>
                <?php if (site('address')): ?>
                <details class="faq" name="faq">
                    <summary>Where is your office?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p><?= esc(site('address')) ?>. Please call before you come, so someone is free to sit with you. Directions are on the <a href="<?= site_url('contact') ?>">contact page</a>.</p></div>
                </details>
                <?php endif ?>
            </div>
        </div>
    </div>
</section>
