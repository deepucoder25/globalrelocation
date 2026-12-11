<div class="pagehead text-white">
    <div class="container">
        <div class="row gy-4 gx-lg-5 align-items-center">
            <div class="col-lg-7">
                <?= breadcrumb($crumbs) ?>
                <h1>Packing and unpacking services in Mumbai</h1>
                <p class="lead mb-0">Good packing is boring to watch and easy to judge: the carton is full, it does not rattle, and you can read what is inside from the outside.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="<?= site_url('contact') ?>" class="btn btn-primary" data-quote>Get a quote</a>
                    <?php if (site('phone')): ?><a href="<?= tel_link() ?>" class="btn btn-outline-light"><?= icon('telephone-fill') . ' ' . esc(site('phone')) ?></a><?php endif ?>
                </div>
            </div>
            <div class="col-lg-5"><div class="frame"><?= img('packing-and-unpacking-services', 'Person preparing a brown carton on a table with packing paper', 'photo', false) ?></div></div>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>The materials, and what each one is for</h2>
            <p>Ask any mover to name these in the quote. "Good quality packing" is not a specification.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">Material</th><th scope="col">Used for</th><th scope="col">Why</th></tr></thead>
                <tbody>
                    <tr><th scope="row">Three-layer carton</th><td>Clothes, toys, cushions</td><td class="wrap">Light and cheap, and enough for soft items</td></tr>
                    <tr><th scope="row">Five-layer carton</th><td>Kitchen, books, electronics</td><td class="wrap">Holds its shape when others are stacked above it</td></tr>
                    <tr><th scope="row">Bubble wrap</th><td>Glass, screens, showpieces</td><td class="wrap">Absorbs knocks. The bubbles face the object</td></tr>
                    <tr><th scope="row">Foam sheet</th><td class="wrap">Polished wood, laptop and TV screens</td><td class="wrap">Soft against the surface and leaves no print</td></tr>
                    <tr><th scope="row">Stretch film</th><td>Sofas, drawers, bundles</td><td class="wrap">Keeps doors and drawers shut and dust out</td></tr>
                    <tr><th scope="row">Corrugated roll</th><td class="wrap">Table edges, bed panels, appliances</td><td class="wrap">Stiff outer guard against dents</td></tr>
                    <tr><th scope="row">Plain newsprint</th><td>Plates, filling gaps</td><td class="wrap">Unprinted, so ink does not transfer to white crockery</td></tr>
                    <tr><th scope="row">Wooden crate</th><td class="wrap">Stone tops, large mirrors, big TVs</td><td class="wrap">Takes the load so the item does not have to</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">How we pack a kitchen</h2>
        <div class="panel prose">
            <p>Kitchens decide how good a packer is. In an average home it holds between ten and twenty cartons and nearly everything in it can break, leak or smell.</p>
            <p>We begin with the things you use least. Serving bowls, spare glasses and festival vessels go first. Each plate gets its own sheet of paper, and a set of four or five is then wrapped together and placed on edge. Glasses are stuffed with paper and stand upright in the top half of the carton. Heavy steel stays at the bottom. Any gap is filled, since a carton that can be shaken is not finished.</p>
            <p>Opened food packets go in zip bags. Oil and ghee travel upright in a separate carton with a plastic liner, and many customers simply finish them in the last week. The mixer, the jars and the blades are kept together with a note, because a missing jar lid is the most common phone call after a move.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row gy-4 gx-lg-5 flex-lg-row-reverse">
            <div class="col-lg-6"><div class="frame"><?= img('packing-tips-cardboard-box', 'Brown cardboard box with printed label lines', 'photo') ?></div></div>
            <div class="col-lg-6 prose py-lg-4">
                <h2>Labels that still make sense a week later</h2>
                <p>A carton marked "misc" is a small punishment for your future self. Ours carry three things: a number, the room it belongs to in the new house, and two or three words about the contents.</p>
                <p>The number is written on the list you sign. If the list says 46 cartons and you count 45 at the other end, we know within a minute which one is missing and what was in it.</p>
                <p>The label goes on two sides and never on top. Once cartons are stacked, nobody can read the top. Fragile cartons get a coloured mark so that the unloading team can spot them from a distance and keep them off the bottom row.</p>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head"><h2>Choose how much we pack</h2></div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('box-seam', 'icon-lg') ?><h3>Full packing</h3></div>
                    <p class="mb-0">Every room, every shelf. You only pack a personal bag. Best for families and short deadlines.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('shield-check', 'icon-lg') ?><h3>Fragile only</h3></div>
                    <p class="mb-0">Kitchen, glass, screens and art are packed by us. You do clothes, books and toys in your own time.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('boxes', 'icon-lg') ?><h3>Furniture only</h3></div>
                    <p class="mb-0">We open, wrap and protect large items. Suits people who have already filled their cartons.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('clipboard-check', 'icon-lg') ?><h3>Materials only</h3></div>
                    <p class="mb-0">We drop cartons, wrap and tape at your door. You do the rest and return what you did not use.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">What unpacking includes</h2>
        <div class="panel prose">
            <p>Unpacking is a separate service and it is cheaper than most people expect, because it is quick work for a team that knows how the cartons were filled.</p>
            <p>The crew opens cartons in the room they belong to and places the contents on a bed, table or counter. Beds and tables are assembled. Cartons are flattened and taken away together with the plastic. We do not decide where your spices go or fold clothes into cupboards. You or a family member should direct the kitchen and the wardrobes.</p>
            <p>There is one practical reason to choose it. Damage is easiest to settle when the packer, the customer and the broken item are in the same room. If you plan to open cartons over several weeks, at least open the ones marked fragile on the first day.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head"><h2>Packing mistakes we see most often</h2></div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>Books in a large carton.</strong> It becomes too heavy to lift and the bottom gives way. Use small cartons, filled to the top.</div></li>
            <li><?= icon('check2') ?><div><strong>Plates stacked flat.</strong> The one at the bottom carries all the weight.</div></li>
            <li><?= icon('check2') ?><div><strong>Newspaper on white crockery.</strong> The ink comes off, and it stays in the glaze of older plates.</div></li>
            <li><?= icon('check2') ?><div><strong>Wet items.</strong> A damp mop in a closed carton for three days can spoil everything around it.</div></li>
            <li><?= icon('check2') ?><div><strong>Cling film straight on polish.</strong> It traps moisture and can leave cloudy marks. Put cloth or foam first.</div></li>
            <li><?= icon('check2') ?><div><strong>Cartons from the grocery shop.</strong> They are soft from use, come in different sizes and do not stack.</div></li>
            <li><?= icon('check2') ?><div><strong>Keys and remotes left loose.</strong> Tape each one to its own furniture or device.</div></li>
            <li><?= icon('check2') ?><div><strong>Half-empty boxes.</strong> They collapse in the middle of a stack. Fill the gap with towels or paper.</div></li>
        </ul>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">Cost and time</h2>
        <div class="panel prose">
            <p>Packing is usually included in a home shifting quote. If you book it on its own, the price depends on the number of cartons, the share of fragile items and the number of packers. A 2 BHK takes three people about four hours. A collector's home with glass cabinets can take two days.</p>
            <p>Tell us about anything valuable before we arrive. Paintings, instruments, antiques and large televisions may need a crate that has to be made to size, and the carpenter needs a day. You can see how packing affects the total in the <a href="<?= site_url('cost-calculator') ?>">cost calculator</a> by switching to extra layers.</p>
            <p>We would like our material back when it is in good shape. Reusable blankets and clean cartons keep the price down, and it saves you a trip to the dry waste centre.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Packing questions</h2>
            <p>Tap a question to read the answer. Not answered here? <a href="<?= site_url('contact') ?>">Send us your question</a>.</p>
        </div>
        <div class="row gx-3">
            <div class="col-lg-6">
                <details class="faq" name="faq" open>
                    <summary>Can I book packing without transport?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes. This is common when a company has arranged the truck or when goods are going to storage.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Will you pack on the day before the move?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>For a 3 BHK or larger we prefer it. For smaller homes packing and loading happen on the same day.</p></div>
                </details>
            </div>
            <div class="col-lg-6">
                <details class="faq" name="faq">
                    <summary>Who is responsible for cartons that I pack?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>We are responsible for handling the carton. If it was packed by you, breakage inside it is hard to claim, so leave glass and electronics to the crew.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Do you take back empty cartons?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes, if they are dry and not torn. Ask at booking so we can plan a pickup.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Do you pack for international moves?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes, with export-grade material and a detailed list. See <a href="<?= site_url('services/international') ?>">international relocation</a>.</p></div>
                </details>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head"><h2>Goes well with</h2></div>
        <?= view('Modules\Services\Views\service_cards', ['only' => ['home-shifting', 'loading-unloading', 'intercity-shifting', 'goods-transport', 'storage']]) ?>
    </div>
</section>
