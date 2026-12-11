<div class="pagehead text-white">
    <div class="container">
        <div class="row gy-4 gx-lg-5 align-items-center">
            <div class="col-lg-7">
                <?= breadcrumb($crumbs) ?>
                <h1>Transit insurance and damage claims</h1>
                <p class="lead mb-0">Most people ask about insurance after something breaks. Ten minutes now will tell you whether you need it and how to make a claim that is not rejected.</p>
            </div>
            <div class="col-lg-5"><div class="frame"><?= img('transit-insurance-goods-truck', 'Loaded Indian goods truck with a tarpaulin cover on a mountain road', 'photo', false) ?></div></div>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <h2 class="mb-4">Insurance and the mover's own liability are different things</h2>
        <div class="panel prose">
            <p>When a mover says "do not worry, everything is insured", ask which of two things they mean.</p>
            <p>The first is the mover's own responsibility. If goods are damaged by careless handling, the company compensates you up to a limit stated in its terms. Nobody sells you a policy for this. It is a promise by the company, and its value depends on the company.</p>
            <p>The second is transit insurance. Here an insurance company takes the risk for a premium. It can pay for events that are nobody's fault, such as an accident or a fire, and for amounts that a small business could not pay on its own.</p>
            <p>Our limits are written in the <a href="<?= site_url('terms') ?>">terms and conditions</a>. Insurance is optional, and if you take it, you should receive a policy or certificate number that you can verify with the insurer.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Two common types of cover</h2>
            <p>Names differ between insurers. Look at what is written in the policy and not at the label.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col"></th><th scope="col">Basic transit cover</th><th scope="col">All-risk cover</th></tr></thead>
                <tbody>
                    <tr><th scope="row" class="wrap">Accident or overturning of the truck</th><td>Covered</td><td>Covered</td></tr>
                    <tr><th scope="row">Fire, flood, lightning</th><td>Covered</td><td>Covered</td></tr>
                    <tr><th scope="row">Theft of the whole consignment</th><td>Often covered</td><td>Covered</td></tr>
                    <tr><th scope="row">Breakage of single items</th><td>Usually not covered</td><td>Covered, with conditions</td></tr>
                    <tr><th scope="row">Scratches and dents</th><td>Not covered</td><td class="wrap">Sometimes, if noted at delivery</td></tr>
                    <tr><th scope="row">Premium</th><td>Lower</td><td>Higher</td></tr>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>For a local move with ordinary furniture, many customers skip insurance and rely on careful packing. For an interstate move, at least the basic cover is worth considering. With expensive electronics, art or a car on board, ask for the wider cover.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row gy-4 gx-lg-5 flex-lg-row-reverse">
            <div class="col-lg-6"><div class="frame"><?= img('packers-and-movers-charges', 'Notepad, calculator and coins used to add up the value of household goods', 'photo') ?></div></div>
            <div class="col-lg-6 prose py-lg-4">
                <h2>Declared value, premium and a small calculation</h2>
                <p>You declare the value of your goods and pay a percentage of it. Assume the declared value is ₹4,00,000 and the rate is 2 percent. The premium would be ₹8,000, plus tax. The real rate depends on the insurer, the route and the type of cover, and you will see it in the quote before deciding.</p>
                <p>Declare what it would cost to replace the items in their present condition. A five-year-old television is not worth its purchase price.</p>
                <p>Do not go too low to save premium. If you declare half of the real value, insurers can apply the average rule and pay only half of the loss, even for a single broken item. A value list with ten or fifteen lines is enough: furniture, appliances, electronics, kitchen, clothes, others.</p>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head"><h2>What is normally not covered</h2></div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>Cash, jewellery and documents.</strong> Carry them yourself. No household policy pays for these.</div></li>
            <li><?= icon('check2') ?><div><strong>Items you packed yourself,</strong> unless the carton shows damage from outside.</div></li>
            <li><?= icon('check2') ?><div><strong>Electrical faults without visible damage.</strong> A fridge that stops cooling but has no dent is hard to claim.</div></li>
            <li><?= icon('check2') ?><div><strong>Old damage.</strong> Scratches and cracks that were noted before loading.</div></li>
            <li><?= icon('check2') ?><div><strong>Wear, rust and damp</strong> that develop slowly, especially during storage.</div></li>
            <li><?= icon('check2') ?><div><strong>Plants, food and liquids.</strong> And damage they cause to other things.</div></li>
            <li><?= icon('check2') ?><div><strong>Late delivery.</strong> Insurance pays for loss and damage, not for hotel nights.</div></li>
            <li><?= icon('check2') ?><div><strong>Goods that were never declared.</strong> If it is not on the list, it did not travel.</div></li>
        </ul>
    </div>
</section>

<section class="section navy">
    <div class="container">
        <div class="section-head"><h2>How to make a claim</h2></div>
        <ol class="steps list-unstyled mb-0">
            <li><?= icon('clipboard-check') ?><h3>Note it on the delivery copy</h3><p class="mb-0">Write the item number and the damage before you sign. "Received, carton 14 wet, TV screen cracked" is enough.</p></li>
            <li><?= icon('camera') ?><h3>Take photos</h3><p class="mb-0">The item, the carton from outside, the packing inside and the label.</p></li>
            <li><?= icon('box-seam') ?><h3>Keep everything</h3><p class="mb-0">Do not repair or throw away anything until the surveyor or our office has seen it.</p></li>
            <li><?= icon('telephone-fill') ?><h3>Inform us the same day</h3><p class="mb-0">By phone, then in writing. Policies have short time limits.</p></li>
            <li><?= icon('file-earmark-text') ?><h3>Submit the papers</h3><p class="mb-0">Claim form, quote, item list, consignment note, delivery copy, photos, repair estimate or purchase bill.</p></li>
            <li><?= icon('cash-stack') ?><h3>Survey and settlement</h3><p class="mb-0">The insurer may inspect the item. Repair is paid first, replacement if repair is not possible.</p></li>
        </ol>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">Why claims are rejected</h2>
        <div class="panel prose">
            <p>The most frequent reason is a clean signature. The customer is tired, it is eight in the evening, and the delivery copy is signed without opening a single carton. Two days later a cracked mixer appears. From the insurer's side, the goods were received in good condition.</p>
            <p>If the crew is in a hurry and you cannot check everything, write "subject to opening and inspection of cartons" next to your signature. Then open all fragile cartons within a day or two.</p>
            <p>Other reasons are missing bills for expensive items, repairs done before inspection, and values that do not match the declaration. A folder with photos from packing day solves most of these. Take them while the crew wraps your furniture. It takes five minutes.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">Cars, bikes and stored goods</h2>
        <div class="panel prose">
            <p>A vehicle on a carrier is a special case. Your motor policy may cover it while it is being transported by road, but conditions differ, so call your insurer with the policy number and ask for a reply by email. If it is not covered, take transit cover for the vehicle's current insured value. The inspection sheet signed at pickup is the main evidence for any claim. See <a href="<?= site_url('services/car-transport') ?>">car transport</a> and <a href="<?= site_url('services/bike-transport') ?>">bike transport</a>.</p>
            <p>Goods in storage need a different policy. Transit cover ends when the goods are unloaded at the warehouse. For a stay of several months ask for storage cover against fire, flood and theft. The <a href="<?= site_url('services/storage') ?>">storage</a> page lists other questions to ask.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">If you and the mover cannot agree</h2>
        <div class="panel prose">
            <p>Begin with a written complaint to the company and give it a clear period to reply, for example fifteen days. Attach the photos and the delivery copy. Most disputes end here, because the facts are visible to both sides.</p>
            <p>If that fails, you can call the National Consumer Helpline on 1915 or register the complaint on its website. The next step is the District Consumer Commission, where a person can file a case without a lawyer. For a rejected insurance claim, write to the insurer's grievance officer first and then to the Insurance Ombudsman.</p>
            <p>Keep the tone factual. Dates, item numbers and amounts carry more weight than anger. This applies to a complaint about us as well.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Insurance questions</h2>
            <p>Tap a question to read the answer. Not answered here? <a href="<?= site_url('contact') ?>">Send us your question</a>.</p>
        </div>
        <div class="row gx-3">
            <div class="col-lg-6">
                <details class="faq" name="faq" open>
                    <summary>Is transit insurance compulsory?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>No. It is optional for household goods. We explain the choice and you decide.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Can I insure only one item?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Often yes, for example a piano or a painting, if you can show its value.</p></div>
                </details>
            </div>
            <div class="col-lg-6">
                <details class="faq" name="faq">
                    <summary>When does the cover begin and end?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Usually from loading at your home to unloading at the new one. Read the policy for the exact wording.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>How long does a settlement take?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>A few weeks if the papers are complete. Missing bills and late reporting are the usual causes of delay.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>What should I do if the truck has an accident?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>We inform you and the insurer. You will need the item list and the values. Do not sign any settlement before the goods have been checked.</p></div>
                </details>
            </div>
        </div>
    </div>
</section>
