<div class="pagehead text-white">
    <div class="container">
        <div class="row gy-4 gx-lg-5 align-items-center">
            <div class="col-lg-7">
                <?= breadcrumb($crumbs) ?>
                <h1>Import and export logistics in Mumbai</h1>
                <p class="lead mb-0">For companies sending goods abroad or bringing them in. We arrange the transport and the papers around it, from your gate to the port and beyond.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="<?= site_url('contact') ?>" class="btn btn-primary" data-quote>Get a quote</a>
                    <?php if (site('phone')): ?><a href="<?= tel_link() ?>" class="btn btn-outline-light"><?= icon('telephone-fill') . ' ' . esc(site('phone')) ?></a><?php endif ?>
                </div>
            </div>
            <div class="col-lg-5"><div class="frame"><?= img('import-export-cargo-containers', 'Coloured shipping containers stacked in rows, ready for loading', 'photo', false) ?></div></div>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <h2 class="mb-4">Who does what in a shipment</h2>
        <div class="panel prose">
            <p>An export order passes through many hands. A truck takes the goods to the port, a customs broker files the papers, a shipping line or airline carries the cargo, and somebody else clears and delivers it abroad. Most problems begin where one of them hands over to the next.</p>
            <p>Our part is to plan and arrange this chain: pickup from your factory or godown, packing that suits a ship or a plane, transport to the port or airport, and space with a carrier. Customs filing is done by a licensed customs broker, in your company's name. You stay the exporter or importer on paper, so the codes, the invoice and the description of the goods must come from you.</p>
            <p>This page is about business cargo. If you are moving your own household abroad, the rules and papers are different. Please read <a href="<?= site_url('services/international') ?>">international shifting</a> instead.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Full container, shared container or air</h2>
            <p>The right choice depends on volume, value and how soon the buyer needs the goods.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col"></th><th scope="col">Full container (FCL)</th><th scope="col">Shared container (LCL)</th><th scope="col">Air freight</th></tr></thead>
                <tbody>
                    <tr><th scope="row">Good for</th><td class="wrap">About 13 cubic metres and above</td><td>1 to 12 cubic metres</td><td>Urgent, light or costly goods</td></tr>
                    <tr><th scope="row">How you pay</th><td>One rate for the container</td><td class="wrap">Per cubic metre or tonne, the higher one</td><td class="wrap">Per kilo, actual or volume weight</td></tr>
                    <tr><th scope="row">Handling</th><td class="wrap">Sealed at your gate or at the port</td><td class="wrap">Packed with cargo of other shippers</td><td class="wrap">Lifted several times, but quickly</td></tr>
                    <tr><th scope="row">Speed</th><td>Weeks</td><td class="wrap">Weeks, plus time to fill and empty the container</td><td>Days</td></tr>
                    <tr><th scope="row">Main risk</th><td>Port delays and container rent</td><td class="wrap">Another shipper's papers can hold up the box</td><td class="wrap">Cost, and size limits of the aircraft</td></tr>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>The change from shared to full container is not exact. Ask for both prices when your cargo is between 10 and 16 cubic metres.</p>
        </div>
    </div>
</section>

<section class="section navy">
    <div class="container">
        <div class="section-head"><h2>How an export shipment runs</h2></div>
        <ol class="steps list-unstyled mb-0">
            <li><?= icon('search') ?><h3>Cargo details</h3><p class="mb-0">Product, HS code, weight, size, value, destination and terms of sale.</p></li>
            <li><?= icon('currency-rupee') ?><h3>Quote</h3><p class="mb-0">Origin charges, freight and destination charges on separate lines.</p></li>
            <li><?= icon('box-seam') ?><h3>Packing and pickup</h3><p class="mb-0">Cartons or crates on treated pallets, counted and loaded at your gate.</p></li>
            <li><?= icon('file-earmark-text') ?><h3>Customs</h3><p class="mb-0">The broker files the shipping bill. Officers may ask to open the cargo.</p></li>
            <li><?= icon('globe-asia-australia') ?><h3>Departure</h3><p class="mb-0">You get the bill of lading or airway bill for your bank and your buyer.</p></li>
        </ol>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Papers and codes for export and import</h2>
            <p>Some products need more than this. Food, medicines, plants, chemicals and electronics often have their own approvals.</p>
        </div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>Importer Exporter Code (IEC).</strong> Issued by the DGFT. Business cargo normally cannot be cleared without it.</div></li>
            <li><?= icon('check2') ?><div><strong>AD code.</strong> A letter from your bank, registered with customs at the port you use.</div></li>
            <li><?= icon('check2') ?><div><strong>Commercial invoice and packing list.</strong> Both must agree with each other, and with what is in the cartons.</div></li>
            <li><?= icon('check2') ?><div><strong>Shipping bill or bill of entry.</strong> The first is filed for exports and the second for imports.</div></li>
            <li><?= icon('check2') ?><div><strong>Bill of lading or airway bill.</strong> The carrier's receipt. For sea cargo it can also decide who may collect the goods.</div></li>
            <li><?= icon('check2') ?><div><strong>Certificate of origin.</strong> It can reduce the duty in countries that have a trade agreement with India.</div></li>
            <li><?= icon('check2') ?><div><strong>GST papers.</strong> Exports go under a letter of undertaking, or with IGST paid and claimed back. Ask your accountant which one you use.</div></li>
        </ul>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="row gy-4 gx-lg-5">
            <div class="col-lg-6"><div class="frame"><?= img('international-relocation-services', 'Container ship with coloured containers at sea', 'photo') ?></div></div>
            <div class="col-lg-6 prose py-lg-4">
                <h2>Nhava Sheva port or the airport</h2>
                <p>Most sea cargo from this side goes through the port at Nhava Sheva, officially Jawaharlal Nehru Port. It is in Navi Mumbai's own backyard, near Uran. A full container can be loaded and sealed at your factory and driven to the port. Shared cargo goes first to a container freight station, where it is packed with the goods of other shippers. Many of these stations are between Panvel and Uran.</p>
                <p>The distance is short, but don't plan it like a local delivery. Trucks queue at the port gate, and each ship has a cut-off date for containers and papers. If you miss it, the box waits for the next sailing and you pay for the wait.</p>
                <p>Air cargo goes from the Mumbai airport. The newer Navi Mumbai airport near Ulwe is closer to us, so ask which one your airline uses. Air suits samples, spare parts, medicines and anything whose value is high for its weight. Airlines compare actual weight with volume weight. Multiply length, breadth and height in centimetres and divide by 6,000, which is the usual figure. A carton of 60 x 50 x 40 cm counts as 20 kg, even if it holds 8 kg of caps.</p>
                <p>Many exporters split the order. The first part goes by air to keep the buyer's date, and the rest follows by sea at a much lower cost.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Terms of sale in plain words</h2>
            <p>These three letters in your contract decide which charges are yours. Check them before you ask for a freight quote.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">Term</th><th scope="col">The seller pays until</th><th scope="col">The buyer pays from</th></tr></thead>
                <tbody>
                    <tr><th scope="row">EXW</th><td class="wrap">The goods are ready at the seller's place</td><td class="wrap">The seller's gate, including export customs</td></tr>
                    <tr><th scope="row">FOB</th><td class="wrap">The goods are on the ship at the named port</td><td class="wrap">The ship onwards: freight, insurance, import</td></tr>
                    <tr><th scope="row">CIF</th><td class="wrap">Freight and basic insurance to the named port abroad</td><td class="wrap">Unloading, import customs, local delivery</td></tr>
                    <tr><th scope="row">DAP</th><td class="wrap">Delivery at the named place, before import duty</td><td>Import customs and duty</td></tr>
                    <tr><th scope="row">DDP</th><td>Delivery with import duty paid</td><td>Only unloading</td></tr>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>FOB and CIF are meant for sea cargo. For air cargo, FCA and CIP are the matching terms.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">When you are importing</h2>
        <div class="panel prose">
            <p>An import is won or lost before the goods leave the supplier. Find out the HS code and the duty first. The total usually has basic customs duty, a surcharge on it and IGST, and it is worked out on the value including freight and insurance. A cheap product with a high duty is not cheap.</p>
            <p>Then check if the product is allowed in. Toys, many electrical items and some steel goods need a BIS mark. Food needs FSSAI clearance. Goods that arrive without the approval stay at the port, and rent is charged for each day.</p>
            <p>The bill of entry should be filed before the ship or plane arrives. Ask the supplier for the invoice, packing list and transport document early, and compare them line by line. After clearance we can bring the cargo to your door as a <a href="<?= site_url('services/full-truck-load') ?>">full truck</a>, or keep it in <a href="<?= site_url('services/storage') ?>">storage</a> until you need it.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head"><h2>Costs that surprise first-time shippers</h2></div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('clock', 'icon-lg') ?><h3>Demurrage and detention</h3></div>
                    <p class="mb-0">Rent for a container that stays too long at the port or with you. Free days are limited.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('cash-stack', 'icon-lg') ?><h3>Destination charges</h3></div>
                    <p class="mb-0">Port handling and papers abroad. Agree with your buyer who pays them.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('boxes', 'icon-lg') ?><h3>Untreated wood</h3></div>
                    <p class="mb-0">Pallets and crates need the ISPM 15 stamp, or the cargo can be refused.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('currency-rupee', 'icon-lg') ?><h3>Exchange rate</h3></div>
                    <p class="mb-0">Freight is often quoted in dollars and billed at the rate of the day.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('shield-check', 'icon-lg') ?><h3>No cover at sea</h3></div>
                    <p class="mb-0">A carrier's liability is small. Ask for marine cover and read the basics of <a href="<?= site_url('transit-insurance') ?>">insurance</a>.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="box h-100">
                    <div class="card-head"><?= icon('file-earmark-text', 'icon-lg') ?><h3>A small mismatch</h3></div>
                    <p class="mb-0">One wrong weight or name on a paper can mean an amendment fee and a missed sailing.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Import and export questions</h2>
            <p>Tap a question to read the answer. Not answered here? <a href="<?= site_url('contact') ?>">Send us your question</a>.</p>
        </div>
        <div class="row gx-3">
            <div class="col-lg-6">
                <details class="faq" name="faq" open>
                    <summary>Can I export without an IEC?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>For business cargo, generally no. The application is made online with the DGFT. Samples and gifts by courier follow separate rules.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Do you clear customs yourselves?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>No. A licensed customs broker does that, with an authorisation from your company.</p></div>
                </details>
            </div>
            <div class="col-lg-6">
                <details class="faq" name="faq">
                    <summary>Can you pick up from a supplier in another city?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes. Goods can come to Navi Mumbai first or go straight to the port, whichever costs less.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>What goods do you not accept?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Anything banned for export or import, arms, narcotics, live animals and wildlife products. Chemicals and batteries need checking first.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>How early should I contact you?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>For sea freight, about three weeks before the goods are ready. For air, a week is comfortable if your codes and papers are in place.</p></div>
                </details>
            </div>
        </div>
    </div>
</section>
