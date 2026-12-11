<div class="pagehead text-white">
    <div class="container">
        <div class="row gy-4 gx-lg-5 align-items-center">
            <div class="col-lg-9">
                <?= breadcrumb($crumbs) ?>
                <h1>Privacy policy</h1>
                <p class="lead mb-0">What we collect, why we need it, who sees it and how you can have it removed. Last updated on 11 December 2026.</p>
            </div>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <h2 class="mb-4">Who this policy covers</h2>
        <div class="panel prose">
            <p>This policy applies to the website of <?= esc(site('company3')) ?> and to the information you give us by phone, message or in person when you ask for a quote or book a move. In this text, "we" means the company and "you" means a visitor or customer.</p>
            <?php if (site('address')): ?>
            <p>Our office is at <?= esc(site('address')) ?>.</p>
            <?php endif ?>
            <p>We have tried to write it in plain language. If a sentence is unclear, please ask. Using the website without sending a form does not require you to give any personal details.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head"><h2>What we collect and why</h2></div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">Information</th><th scope="col">When</th><th scope="col">Why we need it</th></tr></thead>
                <tbody>
                    <tr><th scope="row">Name and mobile number</th><td>Quote form or call</td><td class="wrap">To call you back and identify your booking</td></tr>
                    <tr><th scope="row" class="wrap">Moving from, moving to, date, service</th><td>Quote form or call</td><td class="wrap">To prepare a price and plan a vehicle</td></tr>
                    <tr><th scope="row">Email address</th><td>Optional in the form</td><td>To send the quote or invoice</td></tr>
                    <tr><th scope="row">Message and item details</th><td>Form, video or photos</td><td class="wrap">To estimate volume, crew and material</td></tr>
                    <tr><th scope="row" class="wrap">Full addresses and contact persons</th><td>At booking</td><td class="wrap">To carry out pickup and delivery</td></tr>
                    <tr><th scope="row" class="wrap">Copy of photo ID, vehicle papers</th><td>Intercity and vehicle moves</td><td class="wrap">They travel with the goods as proof of ownership</td></tr>
                    <tr><th scope="row">GSTIN and billing name</th><td>If you need a business invoice</td><td>To issue a correct tax invoice</td></tr>
                    <tr><th scope="row" class="wrap">Name, email, rating, text and photos</th><td>Review form</td><td class="wrap">To check and publish your review</td></tr>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>We do not ask for card numbers, UPI PINs, one-time passwords or Aadhaar numbers on this website. If somebody asks for these in our name, do not share them and tell us.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">How we use it</h2>
        <div class="panel prose">
            <p>We use your details to answer your enquiry, prepare a quote, carry out the move, send an invoice, deal with a claim and keep the accounts that the law requires.</p>
            <p>We may contact you once or twice after an enquiry to ask whether you still need the service. If you tell us to stop, we stop.</p>
            <p>We do not sell your number. This deserves a separate sentence, because in the moving trade many websites pass each enquiry to several companies and the customer receives ten calls within an hour. An enquiry sent through this website is stored in our own booking system and is read by our own staff.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Who else may see your information</h2>
            <p>Only as much as they need, and only for your move.</p>
        </div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>The crew and the driver</strong> see the names, addresses, phone numbers and the item list.</div></li>
            <li><?= icon('check2') ?><div><strong>Partner teams</strong> at the destination, or a vehicle carrier, receive the delivery details.</div></li>
            <li><?= icon('check2') ?><div><strong>Insurers and surveyors</strong> receive the value list and claim papers if you take insurance or file a claim.</div></li>
            <li><?= icon('check2') ?><div><strong>Customs brokers</strong> receive passport copies and packing lists for international moves.</div></li>
            <li><?= icon('check2') ?><div><strong>Housing societies and IT parks</strong> may receive the vehicle number and crew names, and your flat number.</div></li>
            <li><?= icon('check2') ?><div><strong>Authorities</strong> if the law requires it, for example at a check post or in an investigation.</div></li>
        </ul>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">Cookies and technical data</h2>
        <div class="panel prose">
            <p>The website sets a small number of cookies that it needs to work. One protects the forms against misuse and another keeps a session for a short time. They do not follow you to other websites.</p>
            <p>Like every web server, ours records the IP address, the browser type, the page requested and the time. We use these records to find errors and to block attacks.</p>
            <p>The video gallery shows preview pictures from YouTube, and a video starts only after you press play. At that point YouTube receives your IP address and may set its own cookies under its own policy. If a map is shown on the contact page, the same applies to Google Maps.</p>
            <p>You can delete or block cookies in your browser. If you block all of them, the quote form may not work, and you can call us instead.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">How long we keep it and how we protect it</h2>
        <div class="panel prose">
            <p>Enquiries that do not lead to a booking are removed when they are no longer useful for follow-up. Booking records, invoices and claim papers are kept for as long as tax and limitation laws require, which is usually several years. ID copies are used for the trip and are not kept longer than the related claim period.</p>
            <p>Access to the booking system is protected by a password and limited to staff who need it. Printed item lists are handled by the crew leader and returned to the office after delivery.</p>
            <p>No system is perfectly safe. If we learn of a breach that affects your data, we will inform you and the authorities as required by the law.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Your choices and rights</h2>
            <p>India's Digital Personal Data Protection Act, 2023 gives you rights over your data. In practice, you can ask us for the following.</p>
        </div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>See it.</strong> Ask what information we hold about you.</div></li>
            <li><?= icon('check2') ?><div><strong>Correct it.</strong> Tell us if a number, name or address is wrong.</div></li>
            <li><?= icon('check2') ?><div><strong>Delete it.</strong> We remove data that we are not legally required to keep.</div></li>
            <li><?= icon('check2') ?><div><strong>Withdraw consent.</strong> You can stop follow-up calls and messages at any time.</div></li>
            <li><?= icon('check2') ?><div><strong>Take down a review.</strong> Reviews are published with your name and city. We can remove yours on request.</div></li>
            <li><?= icon('check2') ?><div><strong>Complain.</strong> Write to us first. If you are not satisfied, you may approach the Data Protection Board of India.</div></li>
        </ul>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">Reviews and photos</h2>
        <div class="panel prose">
            <p>When you send a review, your email address is stored but never shown. It helps us check that a review comes from a real customer and that each person writes only one. Your name, rating, text, route and any photos you add may be published after our team has read them. We do not change the meaning of a review. We may refuse text that contains abuse, private information about other people, or advertising.</p>
            <p>Please do not upload photos that show house numbers, documents or faces of people who have not agreed to it. If we want to use a picture taken during your move in our <a href="<?= site_url('photo-gallery') ?>">photo gallery</a>, we will ask you first.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">Children, other websites and changes</h2>
        <div class="panel prose">
            <p>Our services are meant for adults. We do not knowingly collect information from anyone under 18. If a child has sent us a form, a parent can ask us to delete it.</p>
            <p>This website links to other sites, for example news articles. Their privacy rules are their own.</p>
            <p>We may update this policy when our services or the law change. The date at the top shows the latest version. If a change affects how we use details you have already given us, we will tell you directly where that is possible.</p>
            <p>For any request about your data, use the <a href="<?= site_url('contact') ?>">contact page</a> and mention the phone number you used in your enquiry, so that we can find the record. The rules for the moving service itself are in our <a href="<?= site_url('terms') ?>">terms and conditions</a>.</p>
        </div>
    </div>
</section>
