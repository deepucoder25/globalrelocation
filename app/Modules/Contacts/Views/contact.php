<?= view('Modules\Template\Views\breadcrumbs', [
    'h1'   => 'Contact us',
    'lead' => 'Ask for a quote, change a booking or report a problem. The form reaches the same people who plan the trucks.',
]) ?>

<section class="section">
    <div class="container">
        <div class="row gy-5 gx-lg-5">
            <div class="col-lg-5">
                <h2 class="mb-2">Call, visit or write</h2>
                <p class="mb-4">Pick whichever is easiest for you. The same team reads every call, chat and form.</p>
                <?php // Har card Site.php se: jo value khali hai, uska card nahi dikhega ?>
                <div class="contact-cards">
                    <?php if (site('phone')): ?>
                    <a <?= site('phonehtml') ?> class="contact-card">
                        <span class="contact-card-icon"><?= icon('telephone-fill') ?></span>
                        <span class="contact-card-text">
                            <small>Call us</small>
                            <strong><?= esc(site('phone')) ?></strong>
                            <span>Quickest if you move in the next three days</span>
                        </span>
                        <span class="contact-card-go"><?= icon('arrow-right') ?></span>
                    </a>
                    <?php endif ?>

                    <?php if (site('whatsapp')): ?>
                    <a href="<?= esc(site('whatsapphtml')) ?>" target="_blank" rel="noopener" class="contact-card contact-card-wa">
                        <span class="contact-card-icon"><?= icon('whatsapp') ?></span>
                        <span class="contact-card-text">
                            <small>WhatsApp</small>
                            <strong>+<?= esc(site('whatsapp')) ?></strong>
                            <span>Send photos of your rooms and the staircase</span>
                        </span>
                        <span class="contact-card-go"><?= icon('arrow-right') ?></span>
                    </a>
                    <?php endif ?>

                    <?php if (site('mail')): ?>
                    <a href="<?= esc(site('mailhtml')) ?>" class="contact-card contact-card-mail">
                        <span class="contact-card-icon"><?= icon('envelope-fill') ?></span>
                        <span class="contact-card-text">
                            <small>Email us</small>
                            <strong><?= esc(site('mail')) ?></strong>
                            <span>For office moves, long item lists and documents</span>
                        </span>
                        <span class="contact-card-go"><?= icon('arrow-right') ?></span>
                    </a>
                    <?php endif ?>

                    <?php if (site('address')): ?>
                    <a href="https://www.google.com/maps/search/?api=1&amp;query=<?= rawurlencode(site('address')) ?>" target="_blank" rel="noopener" class="contact-card contact-card-map">
                        <span class="contact-card-icon"><?= icon('geo-alt-fill') ?></span>
                        <span class="contact-card-text">
                            <small>Visit our office</small>
                            <strong><?= esc(site('address')) ?></strong>
                            <span>Please call before you come, the team is often out on surveys</span>
                        </span>
                        <span class="contact-card-go"><?= icon('arrow-right') ?></span>
                    </a>
                    <?php endif ?>

                    <?php if (site('workingHours')): ?>
                    <div class="contact-card">
                        <span class="contact-card-icon"><?= icon('clock') ?></span>
                        <span class="contact-card-text">
                            <small>Working hours</small>
                            <strong><?= esc(site('workingHours')) ?></strong>
                        </span>
                    </div>
                    <?php endif ?>
                </div>
            </div>
            <div class="col-lg-7"><?= view('Modules\Contacts\Views\quoteform', ['source' => 'Contact page', 'full' => true]) ?></div>
        </div>
        <?php // Office ka map: Site.php me mapEmbed bhara ho to wahi, warna address se Google Maps
        $mapSrc = site('mapEmbed') ?: (site('address') ? 'https://www.google.com/maps/embed?origin=mfe&pb=!1m3!2m1!1s' . urlencode(site('address')) . '!6i15' : '') ?>
        <?php if ($mapSrc): ?><iframe src="<?= esc($mapSrc) ?>" title="Our office on Google Maps" class="map mt-5" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe><?php endif ?>
    </div>
</section>
