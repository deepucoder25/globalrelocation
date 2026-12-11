<div class="pagehead text-white">
    <div class="container">
        <div class="row gy-4 gx-lg-5 align-items-center">
            <div class="col-lg-9">
                <?= breadcrumb($crumbs) ?>
                <h1>Relocation and logistics guides</h1>
                <p class="lead mb-0">Longer articles on questions that come up during surveys and on moving day.</p>
            </div>
        </div>
    </div>
</div>

<?= view('Modules\Blog\Views\latest_posts', ['heading' => 'Latest guides', 'class' => 'section', 'posts' => $posts]) ?>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">Where to start</h2>
        <div class="panel prose">
            <p>If you have just given notice on your flat, start with the <a href="<?= site_url('moving-checklist') ?>">moving checklist</a>. It is ordered by week, so you can see at once what is urgent and what can wait.</p>
            <p>If you are collecting quotes, read the guide on choosing packers and movers in Mumbai, and keep the <a href="<?= site_url('packers-and-movers-charges') ?>">charges page</a> open next to the quotes. Together they take twenty minutes and can save you from the most expensive mistake in this process, which is picking a price instead of a company.</p>
            <p>If you have decided to pack yourself, go to the article on kitchens first. Everything else in a home is easier.</p>
            <p>And if you are coming from another state with a car, the article about the no objection certificate and road tax is worth reading before you leave. It is much harder to get papers from an RTO that is 1,500 km away.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head"><h2>Topics we write about</h2></div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('currency-rupee', 'icon-lg') ?><h3><a href="<?= site_url('packers-and-movers-charges') ?>" class="stretched-link">Money</a></h3></div>
                    <p class="mb-0">What moves cost, why quotes differ, which extras are fair, how deposits and GST work.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('box-seam', 'icon-lg') ?><h3><a href="<?= site_url('moving-tips') ?>" class="stretched-link">Packing</a></h3></div>
                    <p class="mb-0">Materials, methods and the small mistakes that break things.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('car-front', 'icon-lg') ?><h3><a href="<?= site_url('services/car-transport') ?>" class="stretched-link">Vehicles</a></h3></div>
                    <p class="mb-0">Transport by carrier, papers for another state and preparation.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('building', 'icon-lg') ?><h3><a href="<?= site_url('city/navi-mumbai') ?>" class="stretched-link">Navi Mumbai</a></h3></div>
                    <p class="mb-0">Society rules, lifts and what is different from node to node.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('signpost-split', 'icon-lg') ?><h3><a href="<?= site_url('city') ?>" class="stretched-link">Other cities</a></h3></div>
                    <p class="mb-0">What to expect in Pune, Ahmedabad and Hyderabad.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('shield-check', 'icon-lg') ?><h3><a href="<?= site_url('transit-insurance') ?>" class="stretched-link">Protection</a></h3></div>
                    <p class="mb-0">Insurance, claims and how to avoid dishonest movers.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">How these articles are written</h2>
        <div class="panel prose">
            <p>The topics come from real questions. When the same one is asked often enough, it deserves a proper answer that people can find at eleven at night, when the office is closed and the packing has not started.</p>
            <p>We keep to a few rules. Prices are given as ranges with the conditions behind them, because a single number without context helps nobody. When a rule comes from a government office, we name the office and the form, and we ask you to check the current version, since fees and procedures change. If something can be done cheaper without us, the article says so.</p>
            <p>We also correct old articles. If a form number, a fee or a road rule has changed and you notice it before we do, please tell us so that the next reader gets it right.</p>
            <p>You will not find lists of "top ten movers" here. Such lists are usually advertising, and we are a moving company ourselves, so we would not be a neutral judge.</p>
            <p>The articles are general advice. Your building, your furniture and your dates may need something different. If you are unsure, send us a question.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head"><h2>Short answers for people in a hurry</h2></div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>How many cartons for a 2 BHK?</strong> Between 35 and 55. Take more small ones than large ones.</div></li>
            <li><?= icon('check2') ?><div><strong>Cheapest days to move?</strong> Tuesday to Thursday, between the 5th and the 25th.</div></li>
            <li><?= icon('check2') ?><div><strong>When do I empty the fridge?</strong> The evening before, with the door left open overnight.</div></li>
            <li><?= icon('check2') ?><div><strong>What goes into the truck last?</strong> The first-night box, the toolkit and cleaning things.</div></li>
            <li><?= icon('check2') ?><div><strong>Can my bike go with the furniture?</strong> Yes, on a dedicated truck. See <a href="<?= site_url('services/bike-transport') ?>">bike transport</a>.</div></li>
            <li><?= icon('check2') ?><div><strong>What do I sign?</strong> The item list at loading and the delivery copy after checking. Never sign a blank page.</div></li>
            <li><?= icon('check2') ?><div><strong>Who books the lift?</strong> You do, at both buildings. Ask for the padding to be put up.</div></li>
            <li><?= icon('check2') ?><div><strong>What if the new flat is late?</strong> Ask about a day on the truck, or <a href="<?= site_url('services/storage') ?>">storage</a> by the month.</div></li>
        </ul>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="row gy-4 gx-lg-5">
            <div class="col-lg-6"><div class="frame"><?= img('state/bandra-worli-sea-link-mumbai', 'Bandra-Worli Sea Link in Mumbai with the sea below', 'photo') ?></div></div>
            <div class="col-lg-6 prose py-lg-4">
                <h2>Moving in Mumbai: a short calendar</h2>
                <p><strong>January to March</strong> is dry and the most comfortable time. Crews are available except at month end.</p>
                <p><strong>April and May</strong> are hot and busy. Schools close and transfers happen. Book two weeks ahead and start early in the day.</p>
                <p><strong>June to September</strong> is the monsoon. You need covers, morning slots and a spare date. Some roads flood, and the ghats towards Pune and Nashik slow down.</p>
                <p><strong>October and November</strong> hold the festivals. Many crew members go home for Diwali and Chhath, so fewer teams work in those weeks. Ganesh Chaturthi, in August or September, also closes many roads in the evenings.</p>
                <p><strong>December</strong> is quiet until the last week, when everybody calls at once.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">A few words we use often</h2>
        <div class="panel prose">
            <p><strong>Survey:</strong> a look at your goods before the price is fixed, on video or at home. <strong>Consignment note:</strong> the transport document that names the sender, the receiver and the vehicle, also called LR or GR. <strong>Part load:</strong> your goods share a truck with those of others. <strong>Dedicated truck:</strong> only your goods are on board.</p>
            <p><strong>Long carry:</strong> a charge when the truck cannot park near the entrance. <strong>Declared value:</strong> what you say your goods are worth for insurance. <strong>NOC:</strong> the no objection certificate, issued by a housing society for a move or by an RTO for a vehicle. The two have nothing to do with each other except the name.</p>
            <p><strong>Detention:</strong> waiting time of a truck beyond the free period. If one of these appears in a quote and you are not sure what it means there, ask before you sign.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">Suggest a topic</h2>
        <div class="panel prose">
            <p>Is there something about moving that you could not find an answer to? Tell us through the <a href="<?= site_url('contact') ?>">contact page</a>. We are interested in awkward, specific questions: how to get a hospital bed up a spiral staircase, whether an aquarium can be moved with the fish, what to do with a piano nobody in the new building wants to hear.</p>
            <p>Customers who have just moved are our best source. If you learned something the hard way, others will be glad to read it, and we are happy to mention that the idea came from you.</p>
        </div>
    </div>
</section>
