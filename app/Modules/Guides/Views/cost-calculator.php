<?= view('Modules\Template\Views\breadcrumbs', [
    'h1'   => 'Moving cost calculator',
    'lead' => 'Pick your home size and destination. The range updates as you choose, and you do not have to leave a phone number to see it.',
]) ?>

<section class="section">
    <div class="container">
        <?= view('Modules\Guides\Views\calculator') ?>
        <div class="prose note mt-4">
            <p>The range uses the same rates as our <a href="<?= site_url('packers-and-movers-charges') ?>">charges page</a>. Each floor without a lift adds ₹300 to ₹600, and extra packing adds 15 percent. A car or bike is added only for moves to another city. The lower figure is for light furniture, easy parking and a flexible date; the higher one is for a full home at month end.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Which home size should I choose?</h2>
            <p>Go by what you own and not by the number of bedrooms on the lease.</p>
        </div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>Few items / 1 RK:</strong> one cot or mattress, a small fridge, a table and up to fifteen cartons.</div></li>
            <li><?= icon('check2') ?><div><strong>1 BHK:</strong> a double bed, a two-door wardrobe, fridge, washing machine, small sofa and about 25 cartons.</div></li>
            <li><?= icon('check2') ?><div><strong>2 BHK:</strong> two beds, two wardrobes, a sofa set, dining table, TV, fridge, washing machine and 35 to 55 cartons.</div></li>
            <li><?= icon('check2') ?><div><strong>3 BHK:</strong> three beds, several wardrobes, a full living and dining set, a study and up to 90 cartons.</div></li>
            <li><?= icon('check2') ?><div><strong>4 BHK / villa:</strong> all of that plus garden furniture, gym equipment, a store room or a second living room.</div></li>
            <li><?= icon('check2') ?><div><strong>In between?</strong> A lightly furnished 2 BHK often matches the 1 BHK range. A 1 BHK that a family has lived in for ten years often matches 2 BHK.</div></li>
        </ul>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Calculator questions</h2>
            <p>Tap a question to read the answer. Not answered here? <a href="<?= site_url('contact') ?>">Send us your question</a>.</p>
        </div>
        <div class="row gx-3">
            <div class="col-lg-6">
                <details class="faq" name="faq" open>
                    <summary>Is this the final price?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>No. It is a planning range before GST and insurance. The fixed price is given in writing after a survey, usually a short video call.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>My destination is not in the list. What should I do?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Choose "Other city" and enter the road distance from Navi Mumbai. A map app will give you the number.</p></div>
                </details>
            </div>
            <div class="col-lg-6">
                <details class="faq" name="faq">
                    <summary>Why is the gap between the two numbers so wide?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Because homes of the same size differ a lot. The closer your details are to the description of the lower figure, the closer your quote will be to it.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Does the estimate include unpacking?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>It includes unloading and refitting beds and tables. Opening cartons and arranging their contents is a separate service. See <a href="<?= site_url('packing-unpacking') ?>">packing and unpacking</a>.</p></div>
                </details>
            </div>
        </div>
    </div>
</section>
