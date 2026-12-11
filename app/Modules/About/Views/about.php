<div class="pagehead text-white">
    <div class="container">
        <div class="row gy-4 gx-lg-5 align-items-center">
            <div class="col-lg-7">
                <?= breadcrumb($crumbs) ?>
                <h1>About <?= esc(site('company3')) ?></h1>
                <p class="lead mb-0">A relocation and logistics company in Koparkhairane, Navi Mumbai. We shift homes, offices and vehicles, and we move goods for businesses.</p>
            </div>
            <div class="col-lg-5"><div class="frame"><?= img('cartons-handled-in-warehouse', 'Forklift moving a pallet of sealed cartons in a warehouse', 'photo', false) ?></div></div>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="section-head"><h2>The company in short</h2></div>
        <div class="row g-4">
            <?php if (site('startYear')): ?>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('calendar-check', 'icon-lg') ?><h3>Working since <?= esc(site('startYear')) ?></h3></div>
                    <p class="mb-0">Home and office shifting, vehicles, storage, and transport for business goods.</p>
                </div>
            </div>
            <?php endif ?>
            <?php if (site('happyClients')): ?>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('people', 'icon-lg') ?><h3><?= esc(site('happyClients')) ?> happy clients</h3></div>
                    <p class="mb-0">Families, students, companies and people moving for the fifth time in six years.</p>
                </div>
            </div>
            <?php endif ?>
            <?php if (site('googleRating') && site('googleReviews')): ?>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('star-fill', 'icon-lg') ?><h3><?= esc(site('googleRating')) ?> on Google</h3></div>
                    <p class="mb-0">Based on <?= esc(site('googleReviews')) ?> reviews on our Google profile. Read the critical ones as well as the kind ones.</p>
                </div>
            </div>
            <?php endif ?>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('geo-alt-fill', 'icon-lg') ?><h3>Office in Koparkhairane</h3></div>
                    <p class="mb-0">A real address you can visit before you book. Details are on the <a href="<?= site_url('contact') ?>">contact page</a>.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="row gy-4 gx-lg-5">
            <div class="col-lg-6"><div class="frame"><?= img('home-shifting-services', 'Furnished living room ready for packing', 'photo') ?></div></div>
            <div class="col-lg-6 prose py-lg-4">
                <h2>What we do all day</h2>
                <p>On an ordinary Saturday one crew may be wrapping a dining table in Vashi while another waits at a gate in Kharghar for the watchman to unlock the service lift. A third is loading a bike for Pune. A truck is standing at a factory in Rabale, waiting for the last few cartons and the invoice. In the office, somebody is on a video call counting boxes in a loft in Chembur.</p>
                <p>It is physical work, and it is also a job of keeping track. Hundreds of objects that belong to one family or one company have to leave one address and reach another, in the same number and the same condition. Almost everything we have changed over the years has been about that: numbered cartons, signed lists, photos of furniture before wrapping, and one person who is responsible on site.</p>
                <p>You can see each step on <a href="<?= site_url('how-it-works') ?>">how it works</a>.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head"><h2>What you can expect from us</h2></div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>A survey before a price.</strong> We do not give a final figure for a house we have not seen.</div></li>
            <li><?= icon('check2') ?><div><strong>A quote you can compare.</strong> It names the items, the floors, the material, the vehicle and the exclusions.</div></li>
            <li><?= icon('check2') ?><div><strong>No new price at the gate.</strong> If the job has not changed, the price does not change.</div></li>
            <li><?= icon('check2') ?><div><strong>A straight answer.</strong> If a mover in another city suits you better, or if the sofa is not worth moving, we say so.</div></li>
            <li><?= icon('check2') ?><div><strong>Care with your home.</strong> Lift padding, floor sheets and corner guards are part of the job, not a favour.</div></li>
            <li><?= icon('check2') ?><div><strong>A proper bill.</strong> With GST shown separately, so you can claim it from your employer or use it in a dispute.</div></li>
        </ul>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">What we cannot promise</h2>
        <div class="panel prose">
            <p>We cannot promise that nothing will ever be scratched. Anyone who says "zero damage guaranteed" is either new or not telling the truth. What we can do is pack well, record the condition of large items before loading, and deal with a problem quickly when it happens. The <a href="<?= site_url('transit-insurance') ?>">transit insurance</a> page explains how a claim works.</p>
            <p>We cannot promise an exact hour for a truck that crosses two states. You get a date range and a phone number that is answered.</p>
            <p>And we cannot always be the cheapest. You will find lower quotes. Some of them are fine for a small load and flexible dates. Compare what is included, use the checks on our <a href="<?= site_url('moving-tips') ?>">moving tips</a> page, and choose the one that makes sense for your home.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head"><h2>The people you will meet</h2></div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('telephone-fill', 'icon-lg') ?><h3>Move planner</h3></div>
                    <p class="mb-0">Takes your call, does the survey, writes the quote and stays your contact until delivery.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('people', 'icon-lg') ?><h3>Crew leader</h3></div>
                    <p class="mb-0">In charge at your door. Checks the list with you, assigns rooms and decides how difficult items are handled.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('box-seam', 'icon-lg') ?><h3>Packers</h3></div>
                    <p class="mb-0">Work room by room. The most experienced person usually takes the kitchen.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('truck', 'icon-lg') ?><h3>Driver</h3></div>
                    <p class="mb-0">Knows entry timings and parking on both ends and stays in touch during long routes.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="row gy-4 gx-lg-5 flex-lg-row-reverse">
            <div class="col-lg-6"><div class="frame"><?= img('state/mumbai-road-and-skyline', 'Mumbai skyline seen from the road on the sea link', 'photo') ?></div></div>
            <div class="col-lg-6 prose py-lg-4">
                <h2>Why Koparkhairane</h2>
                <p>Koparkhairane is in the middle of Navi Mumbai, between Vashi and Ghansoli. The Thane-Belapur Road passes next to it. From here a truck can go to Thane and the Ahmedabad highway on one side, or to Panvel and the Pune Expressway on the other, without entering Mumbai.</p>
                <p>It also sits between two kinds of customers. The sectors are full of flats and row houses where people rent, buy and move. The MIDC areas of Mahape, Pawane and Rabale are next door, and they send goods out every day. That is why we do both relocation and logistics from one office.</p>
                <?php if (site('address')): ?>
                <p>We pick up in <a href="<?= site_url('city/navi-mumbai') ?>">Navi Mumbai</a>, Mumbai and Thane, and deliver <a href="<?= site_url('city') ?>">across India</a>. Our address is <?= esc(site('address')) ?>. Call before visiting, and someone will have time to sit down with you and your item list.</p>
                <?php endif ?>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">How we treat the crew, and why it concerns you</h2>
        <div class="panel prose">
            <p>Packing and lifting are skilled jobs, although they are rarely treated that way. A person who is exhausted or worried about wages will not take an extra minute to wrap the corner of your table.</p>
            <p>So we plan realistic days. A crew that finishes a 3 BHK at seven in the evening should not be loading another house at eight. We use belts, trolleys and gloves, because an injured back helps nobody. New members start with cartons and work next to someone experienced before they touch glass or electronics.</p>
            <p>If you want to help, keep water within reach, show them a toilet they can use, and tell the crew leader early if something worries you. Work goes better when people are comfortable asking questions.</p>
            <p>Tips are your decision. Nobody on the crew should ask for one, and the quality of the work does not depend on it. If someone does ask, please let the office know.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Check us before you book</h2>
            <p>We recommend doing this with every mover, so it is only fair to make it easy here. If any answer sounds vague, ask again before you pay anything, and get a second quote on the same item list.</p>
        </div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>Read our reviews</strong> on Google and on our <a href="<?= site_url('reviews') ?>">reviews page</a>. Look for jobs like yours.</div></li>
            <li><?= icon('check2') ?><div><strong>Visit or call the office</strong> during working hours.</div></li>
            <li><?= icon('check2') ?><div><strong>Ask for our GST certificate</strong> and compare the name with the quote and the bank account.</div></li>
            <li><?= icon('check2') ?><div><strong>Read the <a href="<?= site_url('terms') ?>">terms</a></strong> before paying, especially liability and cancellation.</div></li>
            <li><?= icon('check2') ?><div><strong>Ask for a sample item list</strong> so you can see how we record goods. Numbers on cartons should match the numbers on the list.</div></li>
            <li><?= icon('check2') ?><div><strong>Ask difficult questions.</strong> How we pack a piano, what happens if the lift fails, who pays if the truck is late.</div></li>
        </ul>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head"><h2>Get to know our work</h2></div>
        <div class="row g-3">
            <div class="col-md-6 col-lg-4">
                <div class="box link h-100">
                    <h3 class="mb-1"><a href="<?= site_url('services') ?>" class="stretched-link">Services</a><?= icon('arrow-right') ?></h3>
                    <p class="mb-0">Home, office and vehicle shifting, trucks, storage, import and export.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box link h-100">
                    <h3 class="mb-1"><a href="<?= site_url('photo-gallery') ?>" class="stretched-link">Photo gallery</a><?= icon('arrow-right') ?></h3>
                    <p class="mb-0">Pictures of packing, loading and transport.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box link h-100">
                    <h3 class="mb-1"><a href="<?= site_url('blog') ?>" class="stretched-link">Blog</a><?= icon('arrow-right') ?></h3>
                    <p class="mb-0">Guides written for people who are moving in and around Mumbai.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?= view('Modules\Reviews\Views\latest_reviews', ['heading' => 'What customers wrote', 'class' => 'section bg-light']) ?>
