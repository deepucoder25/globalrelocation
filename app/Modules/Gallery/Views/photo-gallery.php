<?= view('Modules\Template\Views\breadcrumbs', [
    'h1'   => 'Photo gallery',
    'lead' => 'Pictures of the work, and what to look for in them when you compare movers.',
]) ?>

<section class="section">
    <div class="container">
        <?php if ($photos): ?>
        <div class="section-head"><h2>Photos by service</h2></div>
        <div class="row g-4">
            <?php foreach ($photos as $photo): $url = upload_url('gallery', $photo->image) ?>
            <div class="col-sm-6 col-lg-4">
                <figure class="tile h-100 mb-0">
                    <div class="zoom"><a href="<?= $url ?>"><img src="<?= $url ?>" alt="<?= esc($photo->title ?: 'Packing and moving work') ?>" width="480" height="320" loading="lazy" class="photo"></a></div>
                    <figcaption class="p-3"><?= esc($photo->title) ?></figcaption>
                </figure>
            </div>
            <?php endforeach ?>
        </div>
        <?php else: // Jab tak admin se photo upload nahi hoti, services ki reference images dikhti hain ?>
        <div class="section-head">
            <h2>Photos by service</h2>
            <p>These are reference images for each service. Photos from our own jobs are added here when customers allow us to publish them.</p>
        </div>
        <div class="row g-4">
            <?php foreach ([
                ['home-shifting-services', 'Bright living room with a sofa, plants and wooden floor', 'Home shifting: packing, loading, transport and furniture refitting for flats, houses and villas.'],
                ['intercity-shifting-services', 'Night view of a multi-lane highway used by long-distance trucks', 'Intercity shifting: house moves from Mumbai to other cities, by dedicated truck or shared part load.'],
                ['office-relocation-services', 'Bright open-plan office with desks, chairs and large windows', 'Office relocation: desk, server and file moves planned around your working hours, often over a weekend.'],
                ['car-transport-services', 'Hand holding out a car key', 'Car transport: door pickup and carrier transport for cars, with a photo inspection before loading.'],
                ['bike-transport-services', 'Black Royal Enfield motorcycle parked beside an Indian road', 'Bike transport: motorcycles and scooters wrapped, strapped upright and delivered to your new address.'],
                ['packing-and-unpacking-services', 'Person preparing a brown carton on a table with packing paper', 'Packing and unpacking: materials and trained packers for the whole house or only the fragile parts.'],
                ['loading-and-unloading-services', 'Worker on a forklift moving pallets of cartons in a warehouse', 'Loading and unloading: a lifting crew for your own truck, container or a heavy item that has to move floors.'],
                ['goods-transport-services', 'Line of white trucks parked in a yard on a sunny day', 'Goods transport: mini trucks, part loads and full trucks for business goods and single items.'],
                ['transit-insurance-goods-truck', 'Loaded goods truck with a tarpaulin cover on a hill road', 'Full truck load: a whole truck for your goods, door to door, with no other loads on board.'],
            ] as [$image, $alt, $caption]): ?>
            <div class="col-sm-6 col-lg-4">
                <figure class="tile h-100 mb-0">
                    <div class="zoom"><?= img($image, $alt, 'photo') ?></div>
                    <figcaption class="p-3"><?= esc($caption) ?></figcaption>
                </figure>
            </div>
            <?php endforeach ?>
        </div>
        <?php endif ?>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">What a good packing photo shows</h2>
        <div class="panel prose">
            <p>Every mover has a gallery, and most galleries look alike. A row of shiny trucks tells you very little. Look at the packing instead, since that is what reaches your home.</p>
            <p>Check the <strong>corners of furniture</strong>. They should have an extra stiff layer, because corners hit first. Look at the <strong>cartons</strong>: are they the same size, closed flat and taped along the whole seam, or do they bulge? Bulging cartons cannot be stacked. See whether there are <strong>labels on the sides</strong>.</p>
            <p>In photos of a loaded truck, the rows should be level and tight. Mattresses and cushions should fill the gaps. If you can see a fridge lying on its back or a television lying flat, close the page.</p>
            <p>Finally, look at the people. Gloves, belts and trolleys suggest that the company plans to have the same crew next year.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Good packing and poor packing, side by side</h2>
            <p>You can use the same table while the crew is working in your own living room.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">Item</th><th scope="col">Good sign</th><th scope="col">Bad sign</th></tr></thead>
                <tbody>
                    <tr><th scope="row">Sofa</th><td class="wrap">Foam or cloth first, film outside, legs removed</td><td class="wrap">Film directly on leather or velvet</td></tr>
                    <tr><th scope="row">Dining table</th><td class="wrap">Top and legs separated, edges covered with board</td><td class="wrap">Carried as one piece with bare corners</td></tr>
                    <tr><th scope="row">Television</th><td class="wrap">Screen layer, hard carton, standing upright</td><td class="wrap">One layer of bubble wrap, lying flat</td></tr>
                    <tr><th scope="row">Crockery</th><td class="wrap">Plates on edge, carton full, no sound when moved</td><td class="wrap">Stacked flat with newspaper between</td></tr>
                    <tr><th scope="row">Mattress</th><td class="wrap">Fully covered and upright or on top</td><td class="wrap">Folded, or used as a base for cartons</td></tr>
                    <tr><th scope="row">Motorcycle</th><td class="wrap">Wrapped, upright, belts on four sides</td><td>Leaning against furniture</td></tr>
                    <tr><th scope="row">Screws and fittings</th><td class="wrap">Labelled bag taped to the panel</td><td>In somebody's pocket</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="row gy-4 gx-lg-5">
            <div class="col-lg-6"><div class="frame"><?= img('moving-checklist-notebook', 'Notebook and pen for listing photographed household items', 'photo') ?></div></div>
            <div class="col-lg-6 prose py-lg-4">
                <h2>Make your own photo record</h2>
                <p>The most valuable photos of your move are the ones on your own phone. They take fifteen minutes on the evening before and they settle nearly every argument.</p>
                <p>Walk through the house and take one wide picture of each room. Then go closer to the things that matter: all four sides of large furniture, the screen of the television while it is switched on, the front of the fridge, the polish of the dining table, and any scratch that already exists. For electronics, include the serial number.</p>
                <p>On moving day, take three more: the numbered cartons in the living room, the truck after loading with the number plate visible, and the signed item list.</p>
                <p>Create an album with the date and share it with one family member. If you take out <a href="<?= site_url('transit-insurance') ?>">transit insurance</a>, keep the album until all claim periods have passed.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head"><h2>The stages you may see in our pictures</h2></div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('camera', 'icon-lg') ?><h3>Before</h3></div>
                    <p class="mb-0">The room as it was, with existing marks on furniture noted.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('box-seam', 'icon-lg') ?><h3>Packing</h3></div>
                    <p class="mb-0">Cartons being filled, wrapped furniture and labelled panels.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('truck', 'icon-lg') ?><h3>Loading</h3></div>
                    <p class="mb-0">How rows are built and how heavy items are tied to the rails.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('house-door', 'icon-lg') ?><h3>After</h3></div>
                    <p class="mb-0">Beds refitted, cartons in the right rooms and the floor cleared.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">Privacy of our customers</h2>
        <div class="panel prose">
            <p>A home is a private place. We do not publish photos that show faces, house numbers, number plates of private vehicles, documents or family pictures, unless the people concerned have agreed. If we would like to use a picture from your move, we ask you. Saying no has no effect on the service.</p>
            <p>If you find a photo here that shows something of yours and you would like it removed, <a href="<?= site_url('contact') ?>">tell us</a> which one it is and we will take it down. Our <a href="<?= site_url('privacy') ?>">privacy policy</a> explains how we handle personal information in general.</p>
            <p>Customers can add their own pictures when they write a <a href="<?= site_url('reviews') ?>">review</a>. Those are checked in the same way before they appear.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">Pictures we ask you for</h2>
        <div class="panel prose">
            <p>A handful of photos from you can replace a survey visit for a small home. Stand in the corner of each room and take it in one shot. Open the wardrobe doors. Photograph the loft, the balcony and the kitchen shelves, because that is where the extra cartons come from.</p>
            <p>Then go outside. We need the entrance of the building, the staircase, the inside of the lift and the place where a truck can stop. For the new home, the same four pictures are enough.</p>
            <p>Send them together with the route and the date. We can then estimate the volume and the crew and reply with a <a href="<?= site_url('packers-and-movers-charges') ?>">price</a>. If there is a piano, a safe or a large aquarium, add a photo with a chair next to it, so that we can judge the size.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head"><h2>How to tell whether a mover's photos are their own</h2></div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>Search the image.</strong> A reverse image search shows whether the same picture appears on ten other websites.</div></li>
            <li><?= icon('check2') ?><div><strong>Look for the name.</strong> On the truck, the cartons or the uniforms. It should match the company you are calling.</div></li>
            <li><?= icon('check2') ?><div><strong>Look at the surroundings.</strong> Street signs, number plates and buildings should look like the city they claim to work in.</div></li>
            <li><?= icon('check2') ?><div><strong>Ask for a recent one.</strong> A working crew can send you a photo of today's loading within minutes.</div></li>
            <li><?= icon('check2') ?><div><strong>Read the captions.</strong> An honest company says when a picture is only for illustration.</div></li>
        </ul>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head"><h2>See more</h2></div>
        <div class="row g-3">
            <div class="col-md-6 col-lg-4">
                <div class="box link h-100">
                    <h3 class="mb-1"><a href="<?= site_url('video-gallery') ?>" class="stretched-link">Video gallery</a><?= icon('arrow-right') ?></h3>
                    <p class="mb-0">Moving work in motion, and how to record your own items.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box link h-100">
                    <h3 class="mb-1"><a href="<?= site_url('packing-unpacking') ?>" class="stretched-link">Packing service</a><?= icon('arrow-right') ?></h3>
                    <p class="mb-0">The materials in these pictures and what each is for.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box link h-100">
                    <h3 class="mb-1"><a href="<?= site_url('how-it-works') ?>" class="stretched-link">How it works</a><?= icon('arrow-right') ?></h3>
                    <p class="mb-0">The same stages, explained step by step.</p>
                </div>
            </div>
        </div>
    </div>
</section>
