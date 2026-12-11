<?php $rates = config('Rates') ?>
<form class="box" id="calculator" data-rates="<?= esc(json_encode(['homes' => $rates->homes, 'vehicles' => $rates->vehicles]), 'attr') ?>">
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="row g-3">
                <div class="col-sm-6">
                    <label for="calc-home" class="form-label">Home size</label>
                    <select id="calc-home" name="home" class="form-select">
                        <?php foreach ($rates->homes as $key => $home): ?><option value="<?= $key ?>"<?= $key === '2bhk' ? ' selected' : '' ?>><?= $home['label'] ?></option><?php endforeach ?>
                    </select>
                </div>
                <div class="col-sm-6">
                    <label for="calc-to" class="form-label">From Mumbai / Navi Mumbai to</label>
                    <select id="calc-to" name="to" class="form-select">
                        <option value="0">Local (Mumbai area)</option>
                        <?php foreach ($rates->cities as $city => [$km]): ?><option value="<?= $km ?>"><?= "{$city} ({$km} km)" ?></option><?php endforeach ?>
                        <option value="other">Other city (enter km)</option>
                    </select>
                </div>
                <div class="col-sm-6" id="calc-km-box" hidden>
                    <label for="calc-km" class="form-label">Distance in km</label>
                    <input type="number" id="calc-km" name="km" class="form-control" min="50" max="4000" value="500">
                </div>
                <div class="col-sm-6">
                    <label for="calc-floors" class="form-label">Floors without a lift, both homes</label>
                    <select id="calc-floors" name="floors" class="form-select"><?php for ($i = 0; $i <= 8; $i++): ?><option><?= $i ?></option><?php endfor ?></select>
                </div>
                <div class="col-sm-6">
                    <label for="calc-packing" class="form-label">Packing</label>
                    <select id="calc-packing" name="packing" class="form-select"><option value="1">Standard</option><option value="1.15">Extra layers for fragile items</option></select>
                </div>
                <div class="col-12 d-flex flex-wrap gap-4">
                    <div class="form-check"><input type="checkbox" class="form-check-input" id="calc-car" name="car"><label class="form-check-label" for="calc-car">Add a car</label></div>
                    <div class="form-check"><input type="checkbox" class="form-check-input" id="calc-bike" name="bike"><label class="form-check-label" for="calc-bike">Add a bike or scooter</label></div>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="calc-result text-white h-100">
                <p class="mb-1">Estimated range</p>
                <output class="d-block" aria-live="polite"></output>
                <p class="small my-3">Before GST and insurance. The final price is fixed in writing after we see your items.</p>
                <a href="<?= site_url('contact') ?>" class="btn btn-primary" data-quote>Get the exact price</a>
            </div>
        </div>
    </div>
</form>
