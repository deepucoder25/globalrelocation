<dialog id="quote-dialog" aria-label="Get a moving quote">
    <button type="button" class="dialog-close" aria-label="Close"><?= icon('x-lg') ?></button>
    <?= view('Modules\Contacts\Views\quoteform', ['source' => 'Quote popup']) ?>
</dialog>
