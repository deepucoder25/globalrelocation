<div class="pagehead text-white">
    <div class="container">
        <div class="row gy-4 gx-lg-5 align-items-center">
            <div class="col-lg-7">
                <?= breadcrumb($crumbs) ?>
                <h1>Contact us</h1>
                <p class="lead mb-0">Ask for a quote, change a booking or report a problem. The form reaches the same people who plan the trucks.</p>
            </div>
            <div class="col-lg-5"><div class="frame"><?= img('keys-to-new-home', 'Keys hanging in the lock of a new front door', 'photo', false) ?></div></div>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="row gy-5 gx-lg-5">
            <div class="col-lg-5 prose">
                <h2>Call, visit or write</h2>
                <p>Calling is the quickest way if you are moving within the next three days. For anything later, the form works just as well, and you can describe your items in peace.</p>
                <p>If you would like to visit, please call first. The team is often out on surveys.</p>
                <ul class="ticks one list-unstyled mt-4 mb-0">
                    <?php if (site('phone')): ?><li><?= icon('telephone-fill') ?><div><a href="<?= tel_link() ?>"><?= esc(site('phone')) ?></a></div></li><?php endif ?>
                    <?php if (site('whatsapp')): ?><li><?= icon('whatsapp') ?><div><a href="<?= wa_link() ?>"><?= esc(site('whatsapp')) ?></a></div></li><?php endif ?>
                    <?php if (site('mail')): ?><li><?= icon('envelope-fill') ?><div><a href="mailto:<?= esc(site('mail')) ?>"><?= esc(site('mail')) ?></a></div></li><?php endif ?>
                    <?php if (site('address')): ?><li><?= icon('geo-alt-fill') ?><div><?= esc(site('address')) ?></div></li><?php endif ?>
                    <?php if (site('workingHours')): ?><li><?= icon('clock') ?><div><?= esc(site('workingHours')) ?></div></li><?php endif ?>
                </ul>
            </div>
            <div class="col-lg-7"><?= view('Modules\Contacts\Views\quoteform', ['source' => 'Contact page', 'full' => true]) ?></div>
        </div>
        <?php if (site('mapEmbed')): ?><iframe src="<?= esc(site('mapEmbed')) ?>" title="Our office on Google Maps" class="map mt-5" loading="lazy"></iframe><?php endif ?>
    </div>
</section>

<section class="section navy">
    <div class="container">
        <div class="section-head"><h2>What happens after you send the form</h2></div>
        <ol class="steps list-unstyled mb-0">
            <li><?= icon('file-earmark-text') ?><h3>We read it</h3><p class="mb-0">Your request goes into our booking system with the route, the date and the service.</p></li>
            <li><?= icon('telephone-fill') ?><h3>We call</h3><p class="mb-0">A planner rings the number you gave, asks about floors and large items and answers your questions.</p></li>
            <li><?= icon('camera') ?><h3>We look</h3><p class="mb-0">On a video call or a visit, whichever suits you.</p></li>
            <li><?= icon('currency-rupee') ?><h3>You get a quote</h3><p class="mb-0">In writing, with everything that is included and excluded.</p></li>
        </ol>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Details that get you a quicker answer</h2>
            <p>You do not need all of them. Each one saves a question.</p>
        </div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>Both areas,</strong> for example "Ghansoli Sector 5 to Mulund West", and not only "Navi Mumbai to Mumbai".</div></li>
            <li><?= icon('check2') ?><div><strong>Floor and lift</strong> at each address, with a word about the size of the lift.</div></li>
            <li><?= icon('check2') ?><div><strong>Home size and large items.</strong> Two beds, one sofa, fridge, washing machine, dining table for six.</div></li>
            <li><?= icon('check2') ?><div><strong>For business goods:</strong> what it is, weight, size, number of packages and the value.</div></li>
            <li><?= icon('check2') ?><div><strong>Anything unusual.</strong> A piano, a treadmill, an aquarium, a marble table, a very large television.</div></li>
            <li><?= icon('check2') ?><div><strong>Your date,</strong> and by how many days it can move.</div></li>
            <li><?= icon('check2') ?><div><strong>Vehicle details,</strong> if a car or bike is going too.</div></li>
            <li><?= icon('check2') ?><div><strong>Society timings,</strong> if you already know them.</div></li>
            <li><?= icon('check2') ?><div><strong>A good time to call.</strong> We would rather ring when you can talk.</div></li>
        </ul>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head"><h2>Choose the right way to reach us</h2></div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('file-earmark-text', 'icon-lg') ?><h3><a href="<?= site_url('cost-calculator') ?>" class="stretched-link">New quote</a></h3></div>
                    <p class="mb-0">Use the form above. If you only want a rough figure, the calculator needs no phone number.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('calendar-check', 'icon-lg') ?><h3><a href="<?= site_url('terms') ?>" class="stretched-link">Change a booking</a></h3></div>
                    <p class="mb-0">Call with your name and moving date. Changes made two days earlier are usually free.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('shield-check', 'icon-lg') ?><h3><a href="<?= site_url('transit-insurance') ?>" class="stretched-link">Report damage</a></h3></div>
                    <p class="mb-0">Call on the same day, then send photos and the item list. The claim steps are explained here.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('chat-square-text', 'icon-lg') ?><h3><a href="<?= site_url('reviews') ?>" class="stretched-link">Give feedback</a></h3></div>
                    <p class="mb-0">Good or bad, we read it. Reviews are published once a person has checked them.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">Getting to the office in Koparkhairane</h2>
        <div class="panel prose">
            <?php if (site('address')): ?>
            <p>The office is at <?= esc(site('address')) ?>.</p>
            <?php endif ?>
            <p><strong>By train:</strong> get down at Koparkhairane. It is on the Trans-Harbour line, between Ghansoli and Turbhe on the Thane side of Vashi. From the station, take an auto and ask for Sector 2A.</p>
            <p><strong>By road:</strong> use the Thane-Belapur Road and turn in at Koparkhairane. From Mumbai you can come over the Vashi bridge or the Airoli bridge. Try to avoid 8 to 11 in the morning and 5 to 9 in the evening.</p>
            <p>Sectors and plot numbers are used here more than road names, so show the auto driver the full address. If you can't find the shop, call us and someone will guide you.</p>
            <p>Bring your lease or the floor plan of the new home if you have it, and a few photos of your rooms. With these on the table we can work out the truck size while you are here.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">Please be careful with callers who use our name</h2>
        <div class="panel prose">
            <p>Moving companies are often imitated. Somebody sees that you searched for a mover, calls you within minutes and says they are from the company you contacted. They offer a better price and ask for an advance by UPI.</p>
            <p>Our planner will know the route and the date you entered in the form. Ask the caller for these. Before you pay, compare the number and the account name with those in the written quote, and call the office if anything looks wrong.</p>
            <p>We never ask for an OTP, a UPI PIN or a screen-sharing app. Nobody needs those to move your furniture. If you have already sent money to a wrong account, call your bank and the national cyber crime helpline on 1930 at once.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">Existing customers on moving day</h2>
        <div class="panel prose">
            <p>Your first contact is the crew leader or the planner named in your quote. They know your job and can act at once. If the truck has not arrived fifteen minutes after the agreed time, call. It is usually traffic or a gate that wants one more signature, but you should not have to guess.</p>
            <p>Keep the signed quote and the item list within reach. They answer most questions about what was agreed.</p>
            <p>If something at the site worries you, say it while the work is still going on. A carton in the wrong pile or a table that needs one more layer takes a minute to fix before loading and much longer afterwards.</p>
            <p>For intercity moves, save the vehicle number and the driver's contact from the consignment note in your phone. The driver may not answer while driving. Our office can reach the vehicle for you.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">Companies, societies and other movers</h2>
        <div class="panel prose">
            <p>For offices, please send the number of desks, both addresses and the preferred weekend. We arrange a site visit before quoting. More is on the <a href="<?= site_url('services/office-relocation') ?>">office relocation</a> page.</p>
            <p>Facility managers and associations can ask us for crew names, vehicle details and documents that are needed for a gate pass. Send your move-in rules along and we will follow them.</p>
            <p>If you run a moving company in another city and need a delivery team in Mumbai or Navi Mumbai, write to us with the volume, the date and the destination.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Questions about contacting us</h2>
            <p>Tap a question to read the answer. Not answered here? <a href="<?= site_url('contact') ?>">Send us your question</a>.</p>
        </div>
        <div class="row gx-3">
            <div class="col-lg-6">
                <details class="faq" name="faq" open>
                    <summary>How soon will I get a call back?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>During working hours we try to call the same day. For a move within three days, please phone us.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Will you share my number with other movers?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>No. Enquiries stay with us. The details are in our <a href="<?= site_url('privacy') ?>">privacy policy</a>.</p></div>
                </details>
            </div>
            <div class="col-lg-6">
                <details class="faq" name="faq">
                    <summary>Can I get a quote without a call?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>You can see a range in the <a href="<?= site_url('cost-calculator') ?>">cost calculator</a>. A fixed price needs a look at your items.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Can someone else book for me?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes. Give us their name and number and tell us who decides about the price and date.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Do you speak Hindi and Marathi?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Tell us the language you prefer in the message field and we will have a suitable person call you.</p></div>
                </details>
            </div>
        </div>
    </div>
</section>
