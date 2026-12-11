<form action="<?= site_url('reviews/submit') ?>" method="post" enctype="multipart/form-data" class="quote-form" data-ajax>
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-sm-6"><label class="form-label" for="r-name">Your name</label><input class="form-control" id="r-name" name="name" maxlength="100" autocomplete="name" required></div>
        <div class="col-sm-6"><label class="form-label" for="r-email">Email (not published)</label><input class="form-control" id="r-email" name="email" type="email" maxlength="100" autocomplete="email" required></div>
        <div class="col-sm-6"><label class="form-label" for="r-city">Route or area</label><input class="form-control" id="r-city" name="city" maxlength="100" placeholder="Koparkhairane to Thane"></div>
        <div class="col-sm-6"><label class="form-label" for="r-rating">Rating</label><select class="form-select" id="r-rating" name="rating"><?php foreach ([5, 4, 3, 2, 1] as $n): ?><option value="<?= $n ?>"><?= $n ?> star<?= $n > 1 ? 's' : '' ?></option><?php endforeach ?></select></div>
        <div class="col-12"><label class="form-label" for="r-text">How did the move go?</label><textarea class="form-control" id="r-text" name="review" rows="4" maxlength="2000" required></textarea></div>
        <div class="col-12"><label class="form-label" for="r-photos">Photos (optional, up to 5)</label><input class="form-control" id="r-photos" name="review_images[]" type="file" accept="image/jpeg,image/png,image/webp" multiple></div>
        <div class="col-12"><button class="btn btn-primary">Send my review</button></div>
    </div>
    <p class="form-result mb-0" role="status"><?= esc(session()->getFlashdata('message') ?? '') ?></p>
</form>
