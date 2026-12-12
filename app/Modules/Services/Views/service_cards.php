<?php // Services ke photo cards. $only: in slugs ki services. $group: Relocation ya Logistics
$services = [
    'home-shifting' => ['service' => 'Home shifting', 'group' => 'Relocation', 'icon' => 'house-door', 'image' => 'home-shifting-services',
        'alt' => 'Bright living room with a sofa, plants and wooden floor',
        'short' => 'Packing, loading, transport and furniture refitting for flats, houses and villas.'],
    'intercity-shifting' => ['service' => 'Intercity shifting', 'group' => 'Relocation', 'icon' => 'signpost-split', 'image' => 'intercity-shifting-services',
        'alt' => 'Night view of a multi-lane highway used by long-distance trucks',
        'short' => 'House moves from Mumbai to other cities, by dedicated truck or shared part load.'],
    'office-relocation' => ['service' => 'Office relocation', 'group' => 'Relocation', 'icon' => 'building', 'image' => 'office-relocation-services',
        'alt' => 'Bright open-plan office with desks, chairs and large windows',
        'short' => 'Desk, server and file moves planned around your working hours, often over a weekend.'],
    'car-transport' => ['service' => 'Car transport', 'group' => 'Relocation', 'icon' => 'car-front', 'image' => 'car-transport-services',
        'alt' => 'Hand holding out a car key',
        'short' => 'Door pickup and carrier transport for cars, with a photo inspection before loading.'],
    'bike-transport' => ['service' => 'Bike transport', 'group' => 'Relocation', 'icon' => 'bicycle', 'image' => 'bike-transport-services',
        'alt' => 'Black Royal Enfield motorcycle parked beside an Indian road',
        'short' => 'Motorcycles and scooters wrapped, strapped upright and delivered to your new address.'],
    'packing-unpacking' => ['service' => 'Packing and unpacking', 'group' => 'Relocation', 'icon' => 'box-seam', 'image' => 'packing-and-unpacking-services',
        'alt' => 'Person preparing a brown carton on a table with packing paper',
        'short' => 'Materials and trained packers for the whole house or only the fragile parts.'],
    'loading-unloading' => ['service' => 'Loading and unloading', 'group' => 'Relocation', 'icon' => 'people', 'image' => 'loading-and-unloading-services',
        'alt' => 'Worker on a forklift moving pallets of cartons in a warehouse',
        'short' => 'A lifting crew for your own truck, container or a heavy item that has to move floors.'],
    'goods-transport' => ['service' => 'Goods transport', 'group' => 'Logistics', 'icon' => 'truck', 'image' => 'goods-transport-services',
        'alt' => 'Line of white trucks parked in a yard on a sunny day',
        'short' => 'Mini trucks, part loads and full trucks for business goods and single items.'],
    'full-truck-load' => ['service' => 'Full truck load', 'group' => 'Logistics', 'icon' => 'truck', 'image' => 'transit-insurance-goods-truck',
        'alt' => 'Loaded goods truck with a tarpaulin cover on a hill road',
        'short' => 'A whole truck for your goods, door to door, with no other loads on board.'],
    'part-load' => ['service' => 'Part load transport', 'group' => 'Logistics', 'icon' => 'box-seam', 'image' => 'cartons-handled-in-warehouse',
        'alt' => 'Forklift carrying a pallet of sealed cartons in a warehouse',
        'short' => 'Share a truck and pay only for the space or weight your goods take.'],
    'business-logistics' => ['service' => 'Business logistics', 'group' => 'Logistics', 'icon' => 'building', 'image' => 'loading-and-unloading-services',
        'alt' => 'Forklift driver moving strapped pallets of cartons in a warehouse',
        'short' => 'Regular pickups, storage and deliveries for shops, factories and online sellers.'],
    'storage' => ['service' => 'Storage and warehousing', 'group' => 'Logistics', 'icon' => 'boxes', 'image' => 'storage-and-warehouse-services',
        'alt' => 'Rows of brown cartons stacked on both sides of a warehouse aisle',
        'short' => 'Monthly storage for furniture and cartons between two homes, or for longer.'],
    'import-export' => ['service' => 'Import and export', 'group' => 'Logistics', 'icon' => 'signpost-split', 'image' => 'import-export-cargo-containers',
        'alt' => 'Coloured shipping containers stacked in rows, ready for loading',
        'short' => 'Pickup, export packing, sea or air freight and customs papers for business cargo.'],
    'international' => ['service' => 'International shifting', 'group' => 'Logistics', 'icon' => 'globe-asia-australia', 'image' => 'international-relocation-services',
        'alt' => 'Container ship loaded with coloured containers at sea',
        'short' => 'Export packing, sea or air freight and customs paperwork for moves abroad.'],
];
if (isset($group)) $services = array_filter($services, static fn ($item) => $item['group'] === $group);
if (isset($only)) $services = array_intersect_key($services, array_flip($only));
?>
<div class="row row-cols-2 row-cols-lg-5 g-2 g-sm-3">
    <?php foreach ($services as $slug => $service): ?>
    <div class="col">
        <article class="service">
            <?= img($service['image'], $service['alt'], 'service-photo') ?>
            <div class="service-head"><?= icon($service['icon'], 'service-icon') ?><h3><a href="<?= site_url($slug) ?>" class="stretched-link"><?= esc($service['service']) ?></a></h3></div>
            <p><?= esc($service['short']) ?></p>
            <span class="service-more" aria-hidden="true">View details <?= icon('arrow-right') ?></span>
        </article>
    </div>
    <?php endforeach ?>
</div>
