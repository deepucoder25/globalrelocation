<div class="pagehead text-white">
    <div class="container">
        <div class="row gy-4 gx-lg-5 align-items-center">
            <div class="col-lg-7">
                <?= breadcrumb($crumbs) ?>
                <h1>International relocation from Mumbai</h1>
                <p class="lead mb-0">A move abroad has more paperwork than packing. Start two months early and most of it becomes routine.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="<?= site_url('contact') ?>" class="btn btn-primary" data-quote>Get a quote</a>
                    <?php if (site('phone')): ?><a href="<?= tel_link() ?>" class="btn btn-outline-light"><?= icon('telephone-fill') . ' ' . esc(site('phone')) ?></a><?php endif ?>
                </div>
            </div>
            <div class="col-lg-5"><div class="frame"><?= img('international-relocation-services', 'Container ship loaded with coloured containers at sea', 'photo', false) ?></div></div>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <h2 class="mb-4">First decide what is worth shipping</h2>
        <div class="panel prose">
            <p>This page is for household goods. For business cargo, see <a href="<?= site_url('services/import-export') ?>">import and export</a>.</p>
            <p>International freight is charged by volume or weight, whichever is higher. That makes it a poor choice for furniture you could replace cheaply, and a good one for things you cannot replace at all.</p>
            <p>Ask three questions about each item. Will it work there? Indian appliances run on 230 volts, which suits the UK, the Gulf, Singapore, Australia and most of Europe, but not the United States or Canada. Will it fit? Apartments in London and Singapore are small. Would you pay for it twice? Shipping a plain study table can cost more than buying a new one.</p>
            <p>What people rarely regret sending: books, good kitchenware, children's things, clothes, musical instruments, art, and one or two pieces of furniture that mean something to them.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Sea freight and air freight compared</h2>
            <p>Transit times are port to port or airport to airport. Add time for packing, customs at both ends and local delivery.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col"></th><th scope="col">Shared container</th><th scope="col">Full container</th><th scope="col">Air freight</th></tr></thead>
                <tbody>
                    <tr><th scope="row">Typical load</th><td>Up to about 10 cubic metres</td><td class="wrap">2 BHK in a 20 foot, 3 BHK or more in a 40 foot</td><td>A few cartons up to 300 kg</td></tr>
                    <tr><th scope="row">Gulf</th><td>4 to 6 weeks</td><td>2 to 4 weeks</td><td>4 to 8 days</td></tr>
                    <tr><th scope="row">UK and Europe</th><td>8 to 12 weeks</td><td>5 to 8 weeks</td><td>5 to 10 days</td></tr>
                    <tr><th scope="row">USA and Canada</th><td>10 to 14 weeks</td><td>7 to 10 weeks</td><td>6 to 12 days</td></tr>
                    <tr><th scope="row">Australia</th><td>8 to 12 weeks</td><td>5 to 8 weeks</td><td>6 to 10 days</td></tr>
                    <tr><th scope="row">Cost level</th><td>Lowest for small loads</td><td class="wrap">Best value above half a container</td><td>Highest per kilo</td></tr>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>Shipping schedules change with port congestion and route diversions. We give you the current estimate when we quote. Many families send two weeks of essentials by air and the rest by sea.</p>
        </div>
    </div>
</section>

<section class="section navy">
    <div class="container">
        <div class="section-head"><h2>From your home to the new address</h2></div>
        <ol class="steps list-unstyled mb-0">
            <li><?= icon('search') ?><h3>Survey and volume</h3><p class="mb-0">We measure in cubic metres. A wrong estimate here changes everything that follows.</p></li>
            <li><?= icon('currency-rupee') ?><h3>Quote</h3><p class="mb-0">It separates origin work, freight, destination charges and insurance, so you can compare companies properly.</p></li>
            <li><?= icon('box-seam') ?><h3>Export packing</h3><p class="mb-0">Heavier cartons, crates for fragile pieces and treated wood with the ISPM 15 mark.</p></li>
            <li><?= icon('file-earmark-text') ?><h3>Export customs</h3><p class="mb-0">A licensed customs broker files the papers. Sea shipments from here usually leave from Nhava Sheva port.</p></li>
            <li><?= icon('globe-asia-australia') ?><h3>Transit</h3><p class="mb-0">You receive the bill of lading or airway bill number for tracking on the carrier's site.</p></li>
            <li><?= icon('house-door') ?><h3>Arrival</h3><p class="mb-0">A partner at the destination clears customs and delivers. You may have to be in the country by then.</p></li>
        </ol>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Papers you will be asked for</h2>
            <p>The list differs by country. These are the common ones.</p>
        </div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>Passport and visa copies.</strong> Including the page with your entry stamp once you arrive.</div></li>
            <li><?= icon('check2') ?><div><strong>Work permit or employment letter.</strong> It supports the claim that you are transferring your residence.</div></li>
            <li><?= icon('check2') ?><div><strong>Detailed packing list.</strong> In English, with the contents and value of each carton. "Household goods" alone is not accepted.</div></li>
            <li><?= icon('check2') ?><div><strong>Proof of address abroad.</strong> A lease or a letter from your employer.</div></li>
            <li><?= icon('check2') ?><div><strong>Invoices for new items.</strong> Goods owned for less than six months or a year may attract duty.</div></li>
            <li><?= icon('check2') ?><div><strong>Authorisation letters.</strong> They allow the customs broker at each end to act for you.</div></li>
        </ul>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head"><h2>What customs may stop</h2></div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('x-lg', 'icon-lg') ?><h3>Food and spices</h3></div>
                    <p class="mb-0">Australia and New Zealand are strict. Pickles, seeds, ghee and homemade snacks are best left at home.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('x-lg', 'icon-lg') ?><h3>Wood and cane</h3></div>
                    <p class="mb-0">Untreated wood, baskets and items with bark can be fumigated at your cost or destroyed.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('x-lg', 'icon-lg') ?><h3>Medicines</h3></div>
                    <p class="mb-0">Carry prescriptions and only the amount you need. Some common Indian medicines are controlled abroad.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('x-lg', 'icon-lg') ?><h3>Old artefacts</h3></div>
                    <p class="mb-0">Antiques over 100 years old cannot be exported from India without permission from the Archaeological Survey.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row gy-4 gx-lg-5">
            <div class="col-lg-6"><div class="frame"><?= img('cartons-handled-in-warehouse', 'Stacked export cartons being moved by forklift', 'photo') ?></div></div>
            <div class="col-lg-6 prose py-lg-4">
                <h2>What the price is made of</h2>
                <p>Quotes for international moves are hard to compare because companies leave out different parts. A complete one shows five things.</p>
                <p><strong>Origin charges:</strong> packing, trucking to the port, customs filing and terminal handling in India. <strong>Freight:</strong> the ship or the plane. <strong>Destination charges:</strong> terminal handling, customs clearance and delivery to your door. <strong>Insurance:</strong> a percentage of the declared value. <strong>Duties and taxes:</strong> paid by you, if any apply.</p>
                <p>The low quote usually stops at the destination port. Families then discover that they owe port charges before the container is released, and storage is added for every day they spend arguing. Ask for a door to door price and for a list of what is not included. If somebody refuses to write "destination charges included", you have your answer.</p>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">Insurance matters more at sea</h2>
        <div class="panel prose">
            <p>A container is lifted by crane at least four times. It may sit in the sun for days and then cross cold water, which makes moisture condense on the inside of the roof. We add drying agents and keep fabric away from the walls, but nobody can control the weather.</p>
            <p>Marine insurance covers the trip from door to door. You declare the value of your goods, item by item, and pay a percentage of it. Declare honestly. If you insure half the real value, the insurer can reduce the claim in the same proportion. The basics are the same as for a domestic move and are explained on our <a href="<?= site_url('transit-insurance') ?>">transit insurance</a> page.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">Closing the house in Mumbai</h2>
        <div class="panel prose">
            <p>The shipment is one part of leaving. Close or convert your bank accounts to non-resident status, transfer the electricity connection, return the broadband router and settle the society's dues. Sell the car or decide who will use it. Give a relative a written authority for post and tax matters.</p>
            <p>If you are not sure how long you will stay, ship less and keep the rest. Furniture can wait in our <a href="<?= site_url('services/storage') ?>">storage</a> for the first few months. Once you know the new home, decide whether to send it, sell it or bring it back into a flat here.</p>
            <p>And keep one suitcase for the first two weeks that does not depend on any container. It should have bedding, adapters, school papers, medicines with prescriptions and a saucepan.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>International moving questions</h2>
            <p>Tap a question to read the answer. Not answered here? <a href="<?= site_url('contact') ?>">Send us your question</a>.</p>
        </div>
        <div class="row gx-3">
            <div class="col-lg-6">
                <details class="faq" name="faq" open>
                    <summary>When should I start planning?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Eight to ten weeks before you fly. Four weeks is possible for air freight or a small shared load.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Can I send only ten or fifteen cartons?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes, by air or in a shared container. Below about 100 kg, an international courier or excess airline baggage may be cheaper, so compare.</p></div>
                </details>
            </div>
            <div class="col-lg-6">
                <details class="faq" name="faq">
                    <summary>Do I have to be present at customs abroad?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>In many countries you must have arrived before household goods can be cleared. Plan the sailing date around your own flight.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Will I pay import duty?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Used household goods are duty free in many countries if you are moving your residence and have owned them for a certain time. New items are often taxed.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Do you also handle moves into India?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>We can deliver and unpack in Mumbai, Navi Mumbai or Thane once goods are cleared. Clearance is done by a customs broker, and transfer of residence rules apply to you.</p></div>
                </details>
            </div>
        </div>
    </div>
</section>
