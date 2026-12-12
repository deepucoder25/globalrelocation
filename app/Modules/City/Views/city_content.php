<?php
if (! defined('APPPATH') && ! defined('BASEPATH')) {
    exit('No direct script access allowed');
}

// City page ka saara text yahan hai. city_view.php ye file include karke $heroLead aur $htmlcontent ... $htmlcontent9 dikhata hai.
// Kisi ek shehar ke liye alag text chahiye to neeche elseif (strtolower($city) == 'pune') jaisa block jodiye.
$city     = ! empty($cityName) ? esc($cityName) : 'Your City';
$state    = ! empty($stateName) ? esc($stateName) : 'Maharashtra';
$company3 = esc(site('company3'));

// Icon wale cards (3 ek row me) aur tick wali list banane ke chhote helper
$cards = static function (array $items): string {
    $html = "<div class='row g-4'>";
    foreach ($items as [$cardIcon, $cardTitle, $cardText]) {
        $html .= "<div class='col-md-6 col-lg-4'><div class='box h-100'><div class='card-head'>" . icon($cardIcon, 'icon-lg') . "<h3>$cardTitle</h3></div><p class='mb-0'>$cardText</p></div></div>";
    }

    return $html . '</div>';
};
$ticks = static function (array $items): string {
    $html = "<ul class='ticks list-unstyled mb-0'>";
    foreach ($items as [$tickTitle, $tickText]) {
        $html .= '<li>' . icon('check2') . "<div><strong>$tickTitle</strong> $tickText</div></li>";
    }

    return $html . '</ul>';
};

$heroLead = $htmlcontent = $htmlcontent1 = $htmlcontent2 = $htmlcontent3 = $htmlcontent4 = '';
$htmlcontent5 = $htmlcontent6 = $htmlcontent7 = $htmlcontent8 = $htmlcontent9 = '';

if (strtolower($city) == '') {
    // khali: koi content nahi
} else {
    // Hero ke neeche wali line
    $heroLead = "Small flats, narrow staircases, little parking and fixed truck hours. A move in $city is mostly planning, and this page shows how we do it.";

    // Parichay
    $htmlcontent = "
        <h2 class='mb-4'>Packers and movers for homes and offices in $city</h2>
        <div class='prose'>
            <p><strong>$company3</strong> packs and moves homes, offices and business goods in $city. Our office is in Koparkhairane, Navi Mumbai, and the crew and vehicles start from there.</p>
            <p>A house move has many small parts: packing the kitchen, opening the beds, wrapping the sofa, getting the fridge down the stairs and fitting everything back in the new home. We list each of these in the written quote, so you know what is included before the day.</p>
            <p>The vehicle depends on how much you have and how close it can park. A mini tempo is enough for a single room, a 14 ft truck usually carries a 2BHK, and a bigger truck takes a full 3BHK or 4BHK. In a narrow lane we sometimes keep the big truck on the main road and fill it with a tempo.</p>
            <p>The crew is two to eight people, depending on the size of the home. They pack, carry, load the truck in the right order and set up the furniture at the other end. One of them stays your contact for the day.</p>
            <p>For a move within $city we plan around society hours, lift bookings and parking. For a move to or from another city we also look at the highway, tolls and the time your new society allows unloading.</p>
        </div>
        <div class='panel mt-4'>
            <p class='mb-0'><strong>Before you call:</strong> note the floor, the lift and the parking at both homes. These three things change the price more than the distance does.</p>
        </div>
    ";

    // Truck timings (photo ke saath)
    $htmlcontent1 = "
        <h2>Truck timings in $city</h2>
        <p>Most cities in $state limit heavy vehicles during the morning and evening peak, and some areas allow them only at night. The hours are set by the local traffic police and change from time to time, so we check the current order two days before the move.</p>
        <p>Most house moves use a small or medium vehicle, so they are easier to plan than a 19 foot truck. Even so, don't expect every road to be open to goods vehicles. Some flyovers, coastal roads and old market lanes are closed to them.</p>
        <p>What does this mean for you? We try to load between the two peaks, roughly 11 am to 4 pm, or finish early in the morning. For a building in a crowded market area we may suggest a late evening or a very early start. The society has to agree to that too, so ask them before you fix the date.</p>
    ";

    // Kaun se ghar
    $htmlcontent2 = "
        <div class='section-head'>
            <h2>Homes we move in $city</h2>
            <p>The problem is different for each kind of building, so we ask about yours before giving a price.</p>
        </div>
    " . $cards([
        ['building', 'Old buildings near the station', 'Cage lifts or wooden stairs, and very little parking. A small vehicle and an early start work best.'],
        ['house-door', 'Walk-up flats', 'Three or four floors with no lift. More people and more time, and heavy items are charged for the stairs.'],
        ['boxes', 'Towers and gated societies', 'A booked service lift, a gate form and a deposit. We send the crew names and vehicle number the evening before.'],
        ['people', 'Chawls and shared passages', 'One needs rope and hands. Tell your neighbours the time, so the passage is clear.'],
        ['geo-alt-fill', 'Bungalows and row houses', 'Easy to load if the truck can stand near the door. Narrow lanes may need a short carry from the main road.'],
        ['tools', 'New buildings', "Check that the service lift is working and open for goods. Sometimes the builder's office gives the move-in permission."],
    ]);

    // Seedhiyan, lift aur bhaari furniture
    $htmlcontent3 = "
        <h2 class='mb-4'>Narrow stairs, small lifts and big furniture</h2>
        <div class='panel prose'>
            <p>In many buildings the lift was made for four people and no fridge. Some have no lift at all. Before we give a price for $city, we ask three things: the width of the staircase, the number of turns and the size of your biggest piece.</p>
            <p>A steel cupboard is the usual trouble. It can't be opened into parts, it often weighs more than 80 kg, and it has to come down standing. We use belts and four people, and cover the corners so the wall and the cupboard both survive.</p>
            <p>Sometimes a sofa came in through the window years ago, before the grill was fitted. Then it goes out the same way: the grill is opened by a fabricator and the sofa is lowered with ropes. It can be done, but it needs permission, a second team and a dry day. Often it is cheaper to leave an old sofa behind, and we will tell you if we think so.</p>
            <p>If the passage is shared, tell your neighbours the time. They will move their shoe racks and cycles, and the job finishes an hour earlier.</p>
        </div>
    ";

    // Chhote ghar me packing
    $htmlcontent4 = "
        <div class='section-head'>
            <h2>Packing when there is no space to pack</h2>
            <p>A small flat with a family inside can't hold fifty cartons, so the order of work matters.</p>
        </div>
    " . $cards([
        ['boxes', 'Empty the loft first', 'Two days before. Half of it usually goes to the bhangarwala.'],
        ['box-seam', 'Flat cartons', "We open them one by one, so they don't block the passage in the morning."],
        ['house-door', 'Box beds', 'Take out what is inside before we come. A loaded box bed breaks at the joints.'],
        ['people', 'Children and elders', "Send them to a relative's place till evening. Four people with furniture need the whole floor."],
        ['tools', 'Folding furniture', 'Wall beds and folding tables are fixed with bolts. Tell us, so we carry the right tools.'],
        ['file-earmark-text', 'One bag for you', 'Papers, jewellery, medicines, chargers. Keep it in your hand, not in the pile.'],
    ]);

    // Bhoole hue kharche
    $htmlcontent5 = "
        <div class='section-head'>
            <h2>Costs people forget in $city</h2>
            <p>Some of these are paid to others and not to us. Keep them in your budget.</p>
        </div>
    " . $ticks([
        ['Society shifting charge.', 'Many societies take a fixed amount or a deposit for lift use.'],
        ['Parking.', 'If the truck blocks a lane, you may have to pay for a pay-and-park slot nearby.'],
        ['AC work.', 'Removing, fitting, gas and extra pipe. A split AC often costs more to shift than the sofa.'],
        ['Carpenter.', 'For wardrobes fixed to the wall. Our crew opens beds and tables, not built-in units.'],
        ['Toll.', 'Light vehicles and trucks pay differently on highways and bridges. The quote says who pays.'],
        ['Two rents.', "A week of overlap between flats costs money, but it can save you from a bad night. Compare it with <a href='" . site_url('storage') . "'>storage</a>."],
    ]);

    // Baarish me shifting
    $htmlcontent6 = "
        <h2 class='mb-4'>Rain and shifting</h2>
        <div class='panel prose'>
            <p>From June to September, keep one spare date. On some days it rains lightly and the work goes on under a tarpaulin. On others, low roads and underpasses in $city fill up and no truck moves for hours.</p>
            <p>We look at the weather department's warning the evening before. If it is a red alert, we will call you and suggest another day. How date changes are charged is written in our <a href='" . site_url('terms') . "'>terms</a>. If you are on the ground floor in a low area, keep the cartons on the bed or on bricks, not on the floor.</p>
            <p>Wooden furniture swells in this weather. A wardrobe door that doesn't close on the first day often closes by the third, so don't cut or plane it in a hurry.</p>
        </div>
    ";

    // Office, dukaan aur stock
    $htmlcontent7 = "
        <h2 class='mb-4'>Offices, shops and stock</h2>
        <div class='panel prose'>
            <p>For an office in $city, the building decides the hours, and they are mostly at night or on weekends. We number the desks and computers so that Monday is a normal working day. The plan is on the <a href='" . site_url('office-relocation') . "'>office relocation</a> page.</p>
            <p>Shops in busy market areas usually need a small vehicle and a very early start. For dealer supply and godown transfers, see <a href='" . site_url('goods-transport') . "'>goods transport</a>. If the goods are for another city, choose between <a href='" . site_url('part-load') . "'>part load</a> and a <a href='" . site_url('full-truck-load') . "'>full truck</a>.</p>
        </div>
    ";

    // Shift hone ke baad
    $htmlcontent8 = "
        <div class='section-head'>
            <h2>After the move</h2>
            <p>Small jobs that get harder if you leave them for three months.</p>
        </div>
    " . $ticks([
        ['Electricity bill.', 'The old bill in the flat tells you the supplier and the consumer number. Ask for a name change if you bought the flat.'],
        ['Gas.', 'Piped gas needs a transfer or a new form. If you have a cylinder, take the regulator and the papers to the new agency.'],
        ['Leave and licence agreement.', "In $state it has to be registered. Ask for your copy with the registration number."],
        ['Ration card, Aadhaar and voter ID.', 'Change the address online, in that order if you need one as proof for the next.'],
        ['Society share and parking.', 'If you bought the flat, give the transfer papers to the secretary early. Committees often meet only once a month.'],
    ]);

    // Doosre shehar wale cards ka heading (cards city_view.php me $nearbyCities se bante hain)
    $htmlcontent9 = "<div class='section-head'><h2>Other cities in $state</h2></div>";
}
