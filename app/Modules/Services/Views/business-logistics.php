<div class="pagehead text-white">
    <div class="container">
        <div class="row gy-4 gx-lg-5 align-items-center">
            <div class="col-lg-7">
                <?= breadcrumb($crumbs) ?>
                <h1>Business logistics services in Navi Mumbai</h1>
                <p class="lead mb-0">For companies that move goods every week and are tired of calling a different truck driver each time.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="<?= site_url('contact') ?>" class="btn btn-primary" data-quote>Get a quote</a>
                    <?php if (site('phone')): ?><a href="<?= tel_link() ?>" class="btn btn-outline-light"><?= icon('telephone-fill') . ' ' . esc(site('phone')) ?></a><?php endif ?>
                </div>
            </div>
            <div class="col-lg-5"><div class="frame"><?= img('loading-and-unloading-services', 'Forklift driver moving strapped pallets of cartons in a warehouse', 'photo', false) ?></div></div>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <h2 class="mb-4">What business logistics means here</h2>
        <div class="panel prose">
            <p>Logistics is a large word. For most small and medium companies it comes down to four jobs: collect the goods, keep them somewhere dry, send them on the right day, and know where they are in between. We do these four jobs, one at a time or together.</p>
            <p>The difference from a single <a href="<?= site_url('services/goods-transport') ?>">goods transport</a> booking is the arrangement. You agree on the vehicle, the rate, the timings and the papers once. After that, a trip needs only a message with the date and the load. Your staff do not have to ask for prices every Monday.</p>
            <p>It is meant for companies with at least a few trips a month. If you send goods twice a year, book each trip separately. It will be simpler for you, and no more expensive.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head"><h2>Who it is for</h2></div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('box-seam', 'icon-lg') ?><h3>Online sellers</h3></div>
                    <p class="mb-0">Stock from the supplier to your godown, and bulk loads to a marketplace warehouse with a booked slot.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('building', 'icon-lg') ?><h3>Shops and showrooms</h3></div>
                    <p class="mb-0">Transfers between branches, and delivery of furniture or appliances to customers.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('tools', 'icon-lg') ?><h3>Small factories</h3></div>
                    <p class="mb-0">Raw material in, finished goods out, and machines to and from repair.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('people', 'icon-lg') ?><h3>Event companies</h3></div>
                    <p class="mb-0">Stalls, lights and furniture to the venue, with collection after the last day.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('file-earmark-text', 'icon-lg') ?><h3>Offices</h3></div>
                    <p class="mb-0">Records, old furniture and IT equipment to another branch or to storage.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('boxes', 'icon-lg') ?><h3>Distributors</h3></div>
                    <p class="mb-0">One truck with several drops in the city or in nearby towns.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Ways to book</h2>
            <p>Start with the smallest arrangement that fits. You can change it when the volume is clearer.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">Arrangement</th><th scope="col">How it is charged</th><th scope="col">Good when</th></tr></thead>
                <tbody>
                    <tr><th scope="row">Single trip</th><td>Per trip, quoted each time</td><td>You send goods now and then</td></tr>
                    <tr><th scope="row">Fixed rate per route</th><td class="wrap">Agreed rate for each trip on a list of routes</td><td class="wrap">The same routes repeat, but the days change</td></tr>
                    <tr><th scope="row">Monthly contract</th><td class="wrap">By expected trips per month and vehicle size</td><td class="wrap">A vehicle is needed on most working days</td></tr>
                    <tr><th scope="row">Storage with dispatch</th><td class="wrap">Monthly storage plus a charge for each dispatch</td><td class="wrap">Stock must wait close to your customers</td></tr>
                    <tr><th scope="row" class="wrap"><a href="<?= site_url('services/full-truck-load') ?>">Full truck</a> or <a href="<?= site_url('services/part-load') ?>">part load</a></th><td>By truck, weight or space</td><td>Goods go to other cities</td></tr>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>Rates are before GST. Ask for the free waiting time, the charge for extra kilometres and the notice period in the same paper.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="row gy-4 gx-lg-5">
            <div class="col-lg-6"><div class="frame"><?= img('storage-and-warehouse-services', 'Cartons stacked on both sides of a warehouse aisle', 'photo') ?></div></div>
            <div class="col-lg-6 prose py-lg-4">
                <h2>Keeping stock near your customers</h2>
                <p>Renting a godown for forty cartons rarely makes sense. There is a deposit, a lease, electricity, a lock and somebody who has to be there when a truck comes. Shared storage lets you pay for the floor you use and give it back when the season ends.</p>
                <p>Goods are counted when they come in and when they go out, and both counts are signed. Cartons stand on pallets. If your goods have batches or expiry dates, tell us before the first load, because it decides how the rows are built. The older batch has to be reachable without moving the new one.</p>
                <p>We store closed cartons and packed goods. We do not offer picking of single pieces, returns checking or temperature control. If you need those, a specialised warehouse is the right place, and we can do the transport to and from it. General storage conditions are on the <a href="<?= site_url('services/storage') ?>">storage page</a>.</p>
            </div>
        </div>
    </div>
</section>

<section class="section navy">
    <div class="container">
        <div class="section-head"><h2>Setting up a regular arrangement</h2></div>
        <ol class="steps list-unstyled mb-0">
            <li><?= icon('calendar-check') ?><h3>Share the pattern</h3><p class="mb-0">Trips per month, routes, weights, sizes and loading hours.</p></li>
            <li><?= icon('search') ?><h3>See the site</h3><p class="mb-0">We look at the gate, the lane and the floor where goods are kept.</p></li>
            <li><?= icon('file-earmark-text') ?><h3>Agree on rates</h3><p class="mb-0">You get a rate list with waiting time and extras written down.</p></li>
            <li><?= icon('truck') ?><h3>Run a trial</h3><p class="mb-0">Two or three trips show what was missed. Then we fix the plan.</p></li>
            <li><?= icon('clipboard-check') ?><h3>Review</h3><p class="mb-0">After a month we compare planned and actual trips and correct the vehicle size.</p></li>
        </ol>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">Where companies lose money on transport</h2>
        <div class="panel prose">
            <p>The first place is the wrong vehicle. A 14 foot truck that is one third full costs the same as a full one. Sending twice a week instead of daily, or using a pickup for the small days, often saves more than a lower rate.</p>
            <p>The second is waiting. If loading takes three hours because goods are still being billed, you pay for it in detention or in a missed entry window. Finish the papers before the truck is called.</p>
            <p>The third is damage that nobody records. When the receiver signs without counting, the loss stays with you. A simple rule helps: no signature before the count, and a photo of every damaged carton on the same day.</p>
            <p>The fourth is city timing. Heavy vehicles are kept out of Mumbai in the peak hours. A delivery to Masjid Bunder, Andheri or Thane needs a different plan in each case. Early morning or late night works better, if your receiver can open the shutter.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">Working from the Thane-Belapur belt</h2>
        <div class="panel prose">
            <p>Our office in Koparkhairane is between Mahape and Pawane MIDC. Rabale and Turbhe are a short drive away, and Taloja is on the other side of Kharghar. For a company in this belt, the vehicle doesn't have to come across the creek before it starts your work.</p>
            <p>Typical trips from here are packed goods to dealers in Mumbai and Thane, parts to Pune and Chakan, and stock between Bhiwandi godowns and shops. Traders around the APMC market in Vashi usually want a small vehicle very early, before the market lanes fill up.</p>
            <p>If your goods are going to the port at Nhava Sheva, that is a separate job with customs papers. See <a href="<?= site_url('services/import-export') ?>">import and export</a>.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>What to send us for a quote</h2>
            <p>A short message with these points gets you a useful answer. Without them, we can only guess.</p>
        </div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>What the goods are</strong> and how they are packed: cartons, bags, drums, loose or on pallets.</div></li>
            <li><?= icon('check2') ?><div><strong>Weight and size</strong> of one package, and the usual number per trip.</div></li>
            <li><?= icon('check2') ?><div><strong>Pickup and delivery points</strong> with floor, lift, dock and lane width.</div></li>
            <li><?= icon('check2') ?><div><strong>Days and hours</strong> when goods can be loaded and received.</div></li>
            <li><?= icon('check2') ?><div><strong>Value per trip,</strong> so that cover can be discussed. See <a href="<?= site_url('transit-insurance') ?>">transit insurance</a>.</div></li>
            <li><?= icon('check2') ?><div><strong>Your GSTIN</strong> and how often you want to be billed.</div></li>
        </ul>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Business logistics questions</h2>
            <p>Tap a question to read the answer. Not answered here? <a href="<?= site_url('contact') ?>">Send us your question</a>.</p>
        </div>
        <div class="row gx-3">
            <div class="col-lg-6">
                <details class="faq" name="faq" open>
                    <summary>Is there a minimum contract period?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Not for single trips. For storage, one month is the usual minimum. For a monthly contract, the period is agreed with you and written down.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Can the rate change during the contract?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Only as written in the agreement. Ask how a change in the diesel price is handled, in both directions, before you sign.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Who makes the e-way bill?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Normally you do, because you have the invoice. We give you the vehicle number in time. Above ₹50,000 in value it is generally required.</p></div>
                </details>
            </div>
            <div class="col-lg-6">
                <details class="faq" name="faq">
                    <summary>Do you supply loading labour?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes. You can book the truck alone or with a crew. See <a href="<?= site_url('services/loading-unloading') ?>">loading and unloading</a>.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Do you deliver outside Maharashtra?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes, as full truck or part load. Monthly contracts are for regular routes within Maharashtra.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Can you shift our office too?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes. That is a separate job with its own plan: <a href="<?= site_url('services/office-relocation') ?>">office relocation</a>.</p></div>
                </details>
            </div>
        </div>
    </div>
</section>
