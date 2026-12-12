<?php
/**
 * Website ka ek hi enquiry form (hero, popup, contact page). Data "bookings" table me save hota hai.
 * $source: kis page se aaya. $full: date, email aur message bhi dikhane ke liye.
 * $moveFrom: "Moving from" me pehle se bhara shehar (city page par us shehar ka naam).
 */
$full ??= false;
$moveFrom ??= '';
$id       = url_title($source, '-', true);
$services = ['Home shifting', 'Intercity shifting', 'Office relocation', 'Car transport', 'Bike transport', 'Packing and unpacking', 'Loading and unloading', 'Goods transport', 'Full truck load', 'Part load transport', 'Business logistics', 'Storage and warehousing', 'Import and export', 'International shifting'];
?>
<form action="<?= site_url('contacts/booking') ?>" method="post" class="quote-form" data-ajax>
    <?= csrf_field() ?>
    <input type="hidden" name="source" value="<?= esc($source) ?>">
    <div class="visually-hidden" aria-hidden="true"><input name="website" tabindex="-1" autocomplete="off" aria-label="Leave empty"></div>
    <div class="form-top">
        <p class="h4 mb-1">Get a moving quote</p>
        <p class="small mb-0">Tell us the route. We call back, check the item list and send a written price.</p>
    </div>
    <div class="row g-3">
        <div class="col-12 route">
            <div><label class="form-label" for="<?= $id ?>-from">Moving from</label><input class="form-control" id="<?= $id ?>-from" name="mfrom" maxlength="250" placeholder="Area or city" value="<?= esc($moveFrom) ?>" required></div>
            <div><label class="form-label" for="<?= $id ?>-to">Moving to</label><input class="form-control" id="<?= $id ?>-to" name="mto" maxlength="250" placeholder="Area or city" required></div>
        </div>
        <div class="col-sm-6"><label class="form-label" for="<?= $id ?>-name">Your name</label><input class="form-control" id="<?= $id ?>-name" name="name" maxlength="150" placeholder="Full name" autocomplete="name" required></div>
        <div class="col-sm-6"><label class="form-label" for="<?= $id ?>-phone">Mobile number</label><input class="form-control" id="<?= $id ?>-phone" name="phone" type="tel" inputmode="numeric" pattern="[0-9]{10}" title="10 digit mobile number" maxlength="10" placeholder="10 digit number" autocomplete="tel-national" required></div>
        <div class="<?= $full ? 'col-sm-6' : 'col-12' ?>"><label class="form-label" for="<?= $id ?>-service">Service</label><select class="form-select" id="<?= $id ?>-service" name="mtype"><?php foreach ($services as $name): ?><option><?= esc($name) ?></option><?php endforeach ?></select></div>
        <?php if ($full): ?>
        <div class="col-sm-6"><label class="form-label" for="<?= $id ?>-date">Moving date</label><input class="form-control" id="<?= $id ?>-date" name="date" type="date" min="<?= date('Y-m-d') ?>"></div>
        <div class="col-12"><label class="form-label" for="<?= $id ?>-email">Email (optional)</label><input class="form-control" id="<?= $id ?>-email" name="email" type="email" maxlength="150" placeholder="you@example.com" autocomplete="email"></div>
        <div class="col-12"><label class="form-label" for="<?= $id ?>-msg">Items, floor, lift or anything else we should know</label><textarea class="form-control" id="<?= $id ?>-msg" name="message" rows="3" maxlength="300" placeholder="2 BHK, 3rd floor, no lift"></textarea></div>
        <?php endif ?>
        <div class="col-12"><button class="btn btn-primary w-100 px-2">Send my request</button></div>
    </div>
    <p class="form-result mb-0" role="status"><?= $full ? esc(session()->getFlashdata('message') ?? '') : '' ?></p>
</form>
