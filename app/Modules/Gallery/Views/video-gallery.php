<div class="pagehead text-white">
    <div class="container">
        <div class="row gy-4 gx-lg-5 align-items-center">
            <div class="col-lg-9">
                <?= breadcrumb($crumbs) ?>
                <h1>Video gallery</h1>
                <p class="lead mb-0">Moving is easier to understand when you see it. This page also shows how to film your own home for a quick quote.</p>
            </div>
        </div>
    </div>
</div>

<?php if ($videos): // Admin > Video Gallery. Click karne par hi player load hota hai ?>
<section class="section">
    <div class="container">
        <div class="section-head"><h2>Watch our videos</h2></div>
        <div class="row g-4">
            <?php foreach ($videos as $i => $video): ?>
            <div class="col-md-6">
                <button type="button" class="video w-100" data-video="<?= esc($video->video_url) ?>" aria-label="Play video <?= $i + 1 ?>">
                    <img src="https://i.ytimg.com/vi/<?= esc(basename((string) parse_url($video->video_url, PHP_URL_PATH))) ?>/hqdefault.jpg" alt="Moving video <?= $i + 1 ?>" width="480" height="270" loading="lazy"><?= icon('play-fill') ?>
                </button>
            </div>
            <?php endforeach ?>
        </div>
    </div>
</section>
<?php endif ?>

<section class="section">
    <div class="container">
        <h2 class="mb-4">The most useful video is the one you make</h2>
        <div class="panel prose">
            <p>A two minute recording of your home tells a mover more than a long phone call. It shows how full the cupboards are, how wide the staircase is and whether the balcony has ten flower pots or forty.</p>
            <p>You can do it live on a video call or record it and send the file. The live call is better if you have questions. A recording is better if you are busy during office hours or if the signal in your building is weak.</p>
            <p>Either way, the aim is the same. We need to estimate the volume, the number of cartons, the crew and the truck, so that the written price does not have to change on moving day.</p>
        </div>
    </div>
</section>

<section class="section navy">
    <div class="container">
        <div class="section-head"><h2>How to film your home in two minutes</h2></div>
        <ol class="steps list-unstyled mb-0">
            <li><?= icon('house-door') ?><h3>Start at the main door</h3><p class="mb-0">Show the entrance, the passage and the lift or staircase.</p></li>
            <li><?= icon('camera') ?><h3>Go room by room</h3><p class="mb-0">Stand in a corner, turn slowly and say what is going and what is staying.</p></li>
            <li><?= icon('search') ?><h3>Open things</h3><p class="mb-0">Wardrobes, kitchen cabinets, lofts and the store room. Two seconds each is enough.</p></li>
            <li><?= icon('tools') ?><h3>Show the difficult items</h3><p class="mb-0">Large TV, glass cabinet, hydraulic bed, piano, gym machine. Mention any existing damage.</p></li>
            <li><?= icon('truck') ?><h3>Finish outside</h3><p class="mb-0">The gate, the lane and the spot where a truck could stand.</p></li>
        </ol>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Live call, recording or home visit?</h2>
            <p>All three lead to a written quote. Choose the one that fits your home and your day.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col"></th><th scope="col">Best for</th><th scope="col">Time needed</th><th scope="col">Keep in mind</th></tr></thead>
                <tbody>
                    <tr><th scope="row">Live video call</th><td>1 to 3 BHK flats</td><td>10 to 15 minutes</td><td>Needs a steady connection</td></tr>
                    <tr><th scope="row">Recorded video</th><td>Small homes, busy schedules</td><td>3 minutes to record</td><td class="wrap">We may call back with questions</td></tr>
                    <tr><th scope="row">Home visit</th><td>Villas, offices, antiques</td><td>30 to 45 minutes</td><td>Needs an appointment</td></tr>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>After any of these you receive a list of items with the quote. Check it carefully. Whatever is missing from the list is missing from the price.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row gy-4 gx-lg-5">
            <div class="col-lg-6"><div class="frame"><?= img('loading-and-unloading-services', 'Warehouse worker moving stacked cartons with a forklift', 'photo') ?></div></div>
            <div class="col-lg-6 prose py-lg-4">
                <h2>What to look for in a mover's videos</h2>
                <p>Promotional clips are cut to look good. Watch the details that nobody thought of editing.</p>
                <p>See how people lift. A trained person bends the knees and keeps the load close. Two people carrying a fridge should talk to each other. Watch what happens at corners and door frames: is there any padding?</p>
                <p>Look at how a carton is closed. Tape should run along the seam and over the edges on both sides. One short strip in the middle opens under weight.</p>
                <p>Notice the sound. If there is only music, you cannot hear whether things rattle. And look at the speed. A kitchen that is packed in thirty seconds of fast-forward may have taken three hours, which is how long it should take.</p>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Film these on moving day</h2>
            <p>Short clips with the date on your phone are strong evidence if you have to make a claim.</p>
        </div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>Appliances while they run.</strong> The TV switched on, the washing machine turning, the fridge light working.</div></li>
            <li><?= icon('check2') ?><div><strong>Furniture before wrapping.</strong> Walk once around each large piece.</div></li>
            <li><?= icon('check2') ?><div><strong>The numbered cartons.</strong> Pan slowly so that the numbers are readable.</div></li>
            <li><?= icon('check2') ?><div><strong>The loaded truck.</strong> Include the number plate and the moment the door is closed.</div></li>
            <li><?= icon('check2') ?><div><strong>The truck at arrival.</strong> Film the door being opened, before anything is taken out.</div></li>
            <li><?= icon('check2') ?><div><strong>Fragile cartons being opened.</strong> One continuous clip for each, without a cut.</div></li>
        </ul>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">Recording without getting in the way</h2>
        <div class="panel prose">
            <p>You are welcome to film our crew at work in your home. We only ask for two things. Do not stand on the stairs or in a doorway while something heavy is being carried, and ask before you show a person's face in a public post.</p>
            <p>If you would like to share a clip with us for this page, send it through the <a href="<?= site_url('contact') ?>">contact page</a>. We publish videos only with permission, and we leave out addresses and family pictures. What we do with personal data is explained in our <a href="<?= site_url('privacy') ?>">privacy policy</a>.</p>
            <p>For evidence, quality is less important than completeness. A shaky video that shows the whole television working is worth more than a beautiful picture of its packing.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head"><h2>Topics for our videos</h2></div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('box-seam', 'icon-lg') ?><h3>Packing a kitchen</h3></div>
                    <p class="mb-0">Plates on edge, glasses filled with paper and how a full carton is tested.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('tools', 'icon-lg') ?><h3>Opening a bed</h3></div>
                    <p class="mb-0">Which screws come out first and where they are kept.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('bicycle', 'icon-lg') ?><h3>Wrapping a bike</h3></div>
                    <p class="mb-0">Soft layer, hard layer and the way belts are tied.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('truck', 'icon-lg') ?><h3>Building a truck load</h3></div>
                    <p class="mb-0">From the fridge at the cabin wall to the first-night box at the door.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">From video to written price</h2>
        <div class="panel prose">
            <p>After we have seen your home, a planner writes down every large item and estimates the cartons for each room. The list goes into the quote together with floors, distances and dates. If something was not visible, we ask.</p>
            <p>You can compare the result with the range from the <a href="<?= site_url('cost-calculator') ?>">cost calculator</a>. If the quote is higher, the list will usually show why: a second wardrobe, a treadmill, or a truck that has to park a hundred metres away.</p>
            <p>Not ready for a survey? Read <a href="<?= site_url('how-it-works') ?>">how it works</a> or look at the <a href="<?= site_url('photo-gallery') ?>">photo gallery</a> first. The <a href="<?= site_url('moving-checklist') ?>">moving checklist</a> tells you when a survey should happen, which is about three to four weeks before an intercity move and one to two weeks before a local one.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Questions about video surveys</h2>
            <p>Tap a question to read the answer. Not answered here? <a href="<?= site_url('contact') ?>">Send us your question</a>.</p>
        </div>
        <div class="row gx-3">
            <div class="col-lg-6">
                <details class="faq" name="faq" open>
                    <summary>Is the video survey free?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes, and it does not oblige you to book.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Which app do you use?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>A normal video call from your phone. Tell us which app you prefer.</p></div>
                </details>
            </div>
            <div class="col-lg-6">
                <details class="faq" name="faq">
                    <summary>What if my house is untidy?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>It does not matter. We are counting furniture. Please do not clean up for us, because hidden things are missing from the list.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Do you store my recording?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Only until the move and any claim period are over. You can ask us to delete it earlier.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Will the price change if I forget to show something?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>A few extra cartons make no difference. Large items that were not shown can change the price, and the crew leader tells you the amount before loading them.</p></div>
                </details>
            </div>
        </div>
    </div>
</section>
