<div class="pagehead text-white">
    <div class="container">
        <div class="row gy-4 gx-lg-5 align-items-center">
            <div class="col-lg-9">
                <?= breadcrumb($crumbs) ?>
                <h1>Customer reviews</h1>
                <p class="lead mb-0">Written by people who moved with us. If you are one of them, add yours below.</p>
            </div>
        </div>
    </div>
</div>

<?= view('Modules\Reviews\Views\latest_reviews', ['heading' => 'What customers wrote', 'class' => 'section', 'reviews' => $reviews, 'more' => $more]) ?>

<section class="section">
    <div class="container">
        <div class="row gy-4 gx-lg-5">
            <div class="col-lg-5 prose">
                <h2>Write a review</h2>
                <p>Tell the next family what they should know. Useful reviews mention the route, the size of the home, what was handled well and what was not.</p>
                <p>Our team reads each review before it appears, to keep out spam and private details. We publish critical reviews too.</p>
                <p>If you have an open problem, such as a damaged item or a wrong bill, please also <a href="<?= site_url('contact') ?>">contact us</a> directly. A claim has time limits and should not wait for a review to be read.</p>
            </div>
            <div class="col-lg-7"><?= view('Modules\Reviews\Views\reviewform') ?></div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">Our rating on Google</h2>
        <div class="panel prose">
            <?php if (site('googleRating') && site('googleReviews')): ?>
            <p>We have a rating of <?= esc(site('googleRating')) ?> on Google from <?= esc(site('googleReviews')) ?> reviews. Google reviews are written from personal accounts and we cannot edit or delete them, so they are a good place to check what you read here.</p>
            <?php endif ?>
            <p>Sort them by newest first. A company can change within a year, with a new crew or a new manager, and a review from last month tells you more than one from 2019. Then search the reviews for words that matter to you, such as "piano", "Pune" or "damage".</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head"><h2>How we handle the reviews on this page</h2></div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>One person, one review.</strong> The email address is used to check this. It is never shown.</div></li>
            <li><?= icon('check2') ?><div><strong>Read by a person.</strong> Someone in our office approves each review. It normally takes a working day or two.</div></li>
            <li><?= icon('check2') ?><div><strong>No rewriting.</strong> We do not correct opinions. Phone numbers, flat numbers and names of crew members may be removed.</div></li>
            <li><?= icon('check2') ?><div><strong>No rewards.</strong> We do not offer discounts or gifts in exchange for five stars.</div></li>
            <li><?= icon('check2') ?><div><strong>Replies in public.</strong> When a complaint is fair, we say what we did about it.</div></li>
            <li><?= icon('check2') ?><div><strong>Removal on request.</strong> You can ask us to take your own review down at any time.</div></li>
        </ul>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="row gy-4 gx-lg-5">
            <div class="col-lg-6"><div class="frame"><?= img('living-room-after-shifting', 'Settled living room with a sofa after a house move', 'photo') ?></div></div>
            <div class="col-lg-6 prose py-lg-4">
                <h2>How to write a review that helps someone</h2>
                <p>"Good service" is kind, but it does not help a stranger who has to choose between three movers. Think back to what you wanted to know before you booked.</p>
                <p>Did the final bill match the quote? Did the crew arrive on time? Was anything broken, and what happened then? How did they handle the one thing you were worried about, such as your grandmother's cupboard or the new television? Would you book the same company for your parents?</p>
                <p>Three or four honest sentences are enough. A photo of wrapped furniture or a full truck says a lot as well. Please leave out house numbers and documents, and ask before you show other people.</p>
                <p>A mixed review is often the most believable one. If the packing was excellent and the truck came an hour late, write both. And if you are not sure how something will look in a few weeks, wait. A review written after the last carton has been opened is usually more accurate than one written on the evening of the move.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Reading reviews of any moving company</h2>
            <p>Ratings can be bought. These patterns help you tell real experience from filler.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">What you see</th><th scope="col">What it often means</th></tr></thead>
                <tbody>
                    <tr><th scope="row" class="wrap">Many five-star reviews within a few days</th><td class="wrap">A campaign, or purchased reviews</td></tr>
                    <tr><th scope="row">Short praise with no details</th><td class="wrap">Little value, even if it is real</td></tr>
                    <tr><th scope="row" class="wrap">Names of areas, items and crew members</th><td>Probably a real move</td></tr>
                    <tr><th scope="row" class="wrap">Complaints about a higher price after loading</th><td class="wrap">The most serious warning. Look for more than one</td></tr>
                    <tr><th scope="row" class="wrap">Company replies that are calm and specific</th><td class="wrap">Somebody takes problems seriously</td></tr>
                    <tr><th scope="row">No negative reviews at all</th><td class="wrap">Unusual for any company that handles furniture every day</td></tr>
                    <tr><th scope="row" class="wrap">Same text under different names</th><td>Copied. Leave the page</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">When a move does not go well</h2>
        <div class="panel prose">
            <p>It happens to every company that has carried enough furniture: a scratch, a late truck, a misunderstanding about what was included. The useful question is what comes next.</p>
            <p>If you had a bad experience with us, we would like to hear it before the rest of the internet does, though you are free to tell both. Call the planner named in your quote or send the form on the <a href="<?= site_url('contact') ?>">contact page</a> with your moving date. Have the item list and photos ready. The way claims are handled is described under <a href="<?= site_url('transit-insurance') ?>">transit insurance</a>.</p>
            <p>A fair complaint has three parts: what was agreed, what happened and what you would like us to do. With these on the table, most problems can be settled in one or two calls. If you disagree with our answer, ask for it in writing, so you can show it to the insurer or to a consumer forum.</p>
            <p>Complaints have led to practical changes in how movers work. Numbered cartons, signed lists and photographs before wrapping all exist because, at some point, a customer and a crew remembered the same table differently.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head"><h2>Before you decide on a mover</h2></div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('search', 'icon-lg') ?><h3>Compare like with like</h3></div>
                    <p class="mb-0">Read reviews for the same type of job. Praise for a one-room move says little about a villa.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('file-earmark-text', 'icon-lg') ?><h3>Ask for the quote in writing</h3></div>
                    <p class="mb-0">Reviews describe other people's moves. The quote describes yours. See <a href="<?= site_url('packers-and-movers-charges') ?>">charges</a>.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('geo-alt-fill', 'icon-lg') ?><h3>Visit the office</h3></div>
                    <p class="mb-0">Five minutes there can tell you more than fifty comments.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('telephone-fill', 'icon-lg') ?><h3>Trust the phone call</h3></div>
                    <p class="mb-0">If nobody listens before you have paid, nobody will listen afterwards.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Questions about reviews</h2>
            <p>Tap a question to read the answer. Not answered here? <a href="<?= site_url('contact') ?>">Send us your question</a>.</p>
        </div>
        <div class="row gx-3">
            <div class="col-lg-6">
                <details class="faq" name="faq" open>
                    <summary>Why is my review not visible yet?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>It is waiting to be checked. If it has been more than three working days, contact us and we will look for it.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Can I post anonymously?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>We need a name and an email address. You may use your first name only, and the email is not published.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Can I change my review later?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes. Write to us from the same email address with the new text.</p></div>
                </details>
            </div>
            <div class="col-lg-6">
                <details class="faq" name="faq">
                    <summary>Do you delete negative reviews?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>No, unless they contain abuse, private data, or concern a different company.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Where else can I leave a review?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>On our Google profile. It is the place where most people look first.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Can I ask a past customer about you?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Ask the planner. If a customer with a similar move has agreed to take calls, we will put you in touch. We do not hand out numbers without permission.</p></div>
                </details>
            </div>
        </div>
    </div>
</section>
