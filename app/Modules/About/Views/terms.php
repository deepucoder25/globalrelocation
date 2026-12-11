<div class="pagehead text-white">
    <div class="container">
        <div class="row gy-4 gx-lg-5 align-items-center">
            <div class="col-lg-9">
                <?= breadcrumb($crumbs) ?>
                <h1>Terms and conditions</h1>
                <p class="lead mb-0">The rules that apply when you book with us. Last updated on 11 December 2026. If your quote says something different, the quote applies.</p>
            </div>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <h2 class="mb-4">1. About these terms</h2>
        <div class="panel prose">
            <p>These terms are between <?= esc(site('company3')) ?> ("we") and the person or company that books a service ("you"). They cover packing, loading, transport, vehicle transport, storage and related work.</p>
            <p>By confirming a quote or paying a booking amount, you accept these terms. Nothing here takes away rights that Indian law gives you as a consumer.</p>
            <p>The contract consists of three documents: your quote, the signed item list and these terms. If they disagree, the quote comes first, then the item list, then the terms.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">2. Quotes and prices</h2>
        <div class="panel prose">
            <p>Price ranges on this website and results from the <a href="<?= site_url('cost-calculator') ?>">cost calculator</a> are estimates. They are not an offer. A binding price is given only in a written quote after a survey.</p>
            <p>A quote is valid for the period printed on it. It is based on the items, floors, access and dates you told us about. If these change, the price may change. We tell you the new amount before we do the additional work, and you may refuse it.</p>
            <p>Unless the quote says otherwise, GST, insurance, society fees, AC work, crating, storage and waiting time beyond the free period are not included.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>3. Payment, changes and cancellation</h2>
            <p>The exact stages are in your quote. The table shows how changes are handled.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">Situation</th><th scope="col">What applies</th></tr></thead>
                <tbody>
                    <tr><th scope="row">Booking</th><td class="wrap">A booking amount reserves the crew and vehicle</td></tr>
                    <tr><th scope="row">Balance</th><td class="wrap">Paid in the stages in your quote, the last one at delivery</td></tr>
                    <tr><th scope="row" class="wrap">Date change, more than 48 hours before</th><td class="wrap">Free, if a crew is available on the new date</td></tr>
                    <tr><th scope="row">Date change within 48 hours</th><td class="wrap">Costs already incurred may be charged</td></tr>
                    <tr><th scope="row" class="wrap">You cancel more than 48 hours before</th><td class="wrap">Booking amount returned, less costs already incurred</td></tr>
                    <tr><th scope="row" class="wrap">You cancel within 48 hours or on the day</th><td class="wrap">Booking amount may be kept to cover crew and vehicle</td></tr>
                    <tr><th scope="row">We cancel</th><td class="wrap">Full refund of what you paid for the cancelled service</td></tr>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>Refunds go to the account from which the payment came. Please pay only to the account named in the quote. We are not responsible for money sent to a person's private account.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head"><h2>4. Your responsibilities</h2></div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>Permission and access.</strong> Arrange society approval, lift booking and parking at both addresses.</div></li>
            <li><?= icon('check2') ?><div><strong>Correct information.</strong> Tell us about heavy, fragile, valuable or unusual items before the quote.</div></li>
            <li><?= icon('check2') ?><div><strong>Ownership.</strong> Confirm that the goods are yours or that you have the right to move them.</div></li>
            <li><?= icon('check2') ?><div><strong>Presence.</strong> Be there, or name an adult who can check and sign at pickup and delivery.</div></li>
            <li><?= icon('check2') ?><div><strong>Valuables.</strong> Carry cash, jewellery, documents and data devices yourself.</div></li>
            <li><?= icon('check2') ?><div><strong>Preparation.</strong> Empty and defrost the fridge, drain machines and disconnect fixed appliances.</div></li>
            <li><?= icon('check2') ?><div><strong>Final check.</strong> Make sure that nothing has been left behind and nothing was taken by mistake.</div></li>
        </ul>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">5. Items we do not carry</h2>
        <div class="panel prose">
            <p>We do not accept gas cylinders, petrol, kerosene, paint, thinner, acids, fireworks, weapons, narcotics, alcohol or tobacco in commercial quantity, livestock, human remains, cash, bullion, jewellery, or anything that is illegal to own or transport.</p>
            <p>If such items are packed without our knowledge, you are responsible for any damage, delay or penalty they cause. The crew may refuse to load them, or remove them if they are discovered on the way.</p>
            <p>Plants, food and pets are not covered. Local transport of plants is possible at your own risk.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">6. Delivery dates and delays</h2>
        <div class="panel prose">
            <p>We give an expected date or a range. We work to keep it, but we do not guarantee an hour. Traffic restrictions, accidents, road closures, strikes, weather, breakdowns and checks by authorities can cause delays that are outside our control.</p>
            <p>We will inform you when we learn of a significant delay. We are not liable for indirect costs such as hotel bills, rent or lost wages, unless the delay was caused by our gross negligence.</p>
            <p>If nobody can receive the goods at the agreed time, we may wait, charge for waiting, or place the goods in storage at your cost after informing you.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">7. Liability and insurance</h2>
        <div class="panel prose">
            <p>We are responsible for loss or damage caused by negligent handling while goods are in our care. Where goods are not insured, our liability is limited to the repair cost or the current value of the damaged item, whichever is lower, and in total to the amount stated in your quote or consignment note.</p>
            <p>We are not responsible for: contents of cartons packed by you, defects that existed before loading, internal faults in appliances without external damage, normal wear, natural changes in wood or plants, and items that were not on the list.</p>
            <p>Transit insurance is optional and is provided by an insurer under its own policy. Its terms decide what is paid. We help with papers but cannot influence the decision. More is explained on the <a href="<?= site_url('transit-insurance') ?>">transit insurance</a> page.</p>
        </div>
    </div>
</section>

<section class="section navy">
    <div class="container">
        <div class="section-head"><h2>8. How to report damage or loss</h2></div>
        <ol class="steps list-unstyled mb-0">
            <li><?= icon('clipboard-check') ?><h3>At delivery</h3><p class="mb-0">Write visible damage or missing numbers on the delivery copy before signing.</p></li>
            <li><?= icon('telephone-fill') ?><h3>Within 24 hours</h3><p class="mb-0">Tell our office by phone or message.</p></li>
            <li><?= icon('file-earmark-text') ?><h3>Within 7 days</h3><p class="mb-0">Send a written claim with photos, the item list and the value.</p></li>
            <li><?= icon('search') ?><h3>After that</h3><p class="mb-0">Keep the item and its packing until it has been inspected. We reply in writing.</p></li>
        </ol>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">9. Vehicles</h2>
        <div class="panel prose">
            <p>Cars and bikes are accepted with a signed inspection sheet, copies of the registration certificate, insurance, pollution certificate and the owner's ID. The vehicle must be yours, or you must have written consent from its owner.</p>
            <p>Fuel should be low, and personal items must be removed. We are not responsible for goods left inside a vehicle, for mechanical or electrical faults that are unrelated to handling, or for punctures and battery discharge during a long transit. The vehicle may be driven for short distances for loading and delivery, and the odometer reading is recorded at both ends.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">10. Storage</h2>
        <div class="panel prose">
            <p>Storage is charged by the month and payable in advance. You must give a current phone number, an email address and a second contact person. Goods are released when all dues are paid, with notice of a few working days.</p>
            <p>If charges remain unpaid, we will send reminders to all contacts you have given. If there is no reply within the period stated in the storage agreement, we may recover our dues as permitted by the law. Insurance for stored goods has to be arranged separately.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">11. Website, reviews and content</h2>
        <div class="panel prose">
            <p>The text on this website is general information. Prices, traffic rules, taxes and registration rules change, and you should confirm them before relying on them. Some photographs are illustrative and do not show our own vehicles or staff.</p>
            <p>Reviews express the opinion of the person who wrote them. By sending one, you confirm that it is based on your own experience and allow us to publish it. How we handle personal data is described in the <a href="<?= site_url('privacy') ?>">privacy policy</a>.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">12. Disputes and law</h2>
        <div class="panel prose">
            <p>Please contact us first. Most problems can be solved with the item list and a few photos on the table. Write to the office with your booking details, and we will name a person who handles the matter.</p>
            <p>These terms are governed by the laws of India. Courts in Mumbai have jurisdiction. This does not limit your right as a consumer to approach the Consumer Commission that the law allows you to choose.</p>
            <p>If one clause is found to be invalid, the others remain in force. For questions about these terms, use the <a href="<?= site_url('contact') ?>">contact page</a>.</p>
        </div>
    </div>
</section>
