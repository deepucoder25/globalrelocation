<?php $rates = config('Rates') ?>
<div class="pagehead text-white">
    <div class="container">
        <div class="row gy-4 gx-lg-5 align-items-center">
            <div class="col-lg-9">
                <?= breadcrumb($crumbs) ?>
                <h1>Moving cost calculator</h1>
                <p class="lead mb-0">Pick your home size and destination. The range updates as you choose, and you do not have to leave a phone number to see it.</p>
            </div>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <?= view('Modules\Guides\Views\calculator') ?>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">How the calculator works out your range</h2>
        <div class="panel prose">
            <p>It uses the same rate sheet as our <a href="<?= site_url('packers-and-movers-charges') ?>">charges page</a>. For a move within Mumbai, Navi Mumbai or Thane it takes the local range for your home size. For another city it adds a base amount, which covers packing, labour and the cost of sending a truck out, to a rate per kilometre for your volume.</p>
            <p>Floors without a lift add ₹300 to ₹600 each. If you live on the third floor and are moving to the second, enter five. Extra packing raises the total by 15 percent, which pays for additional wrapping on glass, screens and polished wood.</p>
            <p>A car or a bike is added only for intercity trips. Inside the city it is cheaper and quicker to ride or drive it yourself.</p>
            <p>The lower number describes a home with light furniture, easy parking and flexible dates. The higher one describes a full home at month end. Most people land somewhere between the two.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Three worked examples</h2>
            <p>These show how the same tool behaves for different homes.</p>
        </div>
        <div class="table-responsive rates">
            <table class="table mb-0">
                <thead><tr><th scope="col">Move</th><th scope="col">What was entered</th><th scope="col">Result</th></tr></thead>
                <tbody>
                    <tr><th scope="row">PG room, Ghansoli to Airoli</th><td class="wrap">Few items, within the city, no stairs</td><td><?= $rates->range($rates->homes['few']['local']) ?></td></tr>
                    <tr><th scope="row">2 BHK, Nerul to Mulund</th><td class="wrap">2 BHK, within the city, 3 floors by stairs</td><td><?= $rates->range([$rates->homes['2bhk']['local'][0] + 900, $rates->homes['2bhk']['local'][1] + 1800]) ?></td></tr>
                    <tr><th scope="row" class="wrap">2 BHK with a bike, Vashi to Hyderabad</th><td>2 BHK, 690 km, bike added</td><td><?= $rates->range([$rates->homes['2bhk']['base'][0] + $rates->homes['2bhk']['km'][0] * 690 + $rates->vehicles['bike']['base'][0] + $rates->vehicles['bike']['km'][0] * 690, $rates->homes['2bhk']['base'][1] + $rates->homes['2bhk']['km'][1] * 690 + $rates->vehicles['bike']['base'][1] + $rates->vehicles['bike']['km'][1] * 690]) ?></td></tr>
                </tbody>
            </table>
        </div>
        <div class="prose note mt-4">
            <p>In the third case, if the bike goes on the same dedicated truck as the furniture, the real figure is lower than the tool shows, because the bike only needs wrapping and loading.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head">
            <h2>Which home size should I choose?</h2>
            <p>Go by what you own and not by the number of bedrooms on the lease.</p>
        </div>
        <ul class="ticks list-unstyled mb-0">
            <li><?= icon('check2') ?><div><strong>Few items / 1 RK:</strong> one cot or mattress, a small fridge, a table and up to fifteen cartons.</div></li>
            <li><?= icon('check2') ?><div><strong>1 BHK:</strong> a double bed, a two-door wardrobe, fridge, washing machine, small sofa and about 25 cartons.</div></li>
            <li><?= icon('check2') ?><div><strong>2 BHK:</strong> two beds, two wardrobes, a sofa set, dining table, TV, fridge, washing machine and 35 to 55 cartons.</div></li>
            <li><?= icon('check2') ?><div><strong>3 BHK:</strong> three beds, several wardrobes, a full living and dining set, a study and up to 90 cartons.</div></li>
            <li><?= icon('check2') ?><div><strong>4 BHK / villa:</strong> all of that plus garden furniture, gym equipment, a store room or a second living room.</div></li>
            <li><?= icon('check2') ?><div><strong>In between?</strong> A lightly furnished 2 BHK often matches the 1 BHK range. A 1 BHK that a family has lived in for ten years often matches 2 BHK.</div></li>
        </ul>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row gy-4 gx-lg-5">
            <div class="col-lg-6"><div class="frame"><?= img('moving-cost-calculator', 'Hands using a calculator and a laptop to plan a budget', 'photo') ?></div></div>
            <div class="col-lg-6 prose py-lg-4">
                <h2>What the calculator cannot see</h2>
                <p>Software does not know that your lane is too narrow for a 14 foot truck, that the sofa came in through the balcony, or that your new society allows shifting only between ten and four.</p>
                <p>It also cannot see quality. Two homes may both have a wardrobe, but one is chipboard that comes apart in ten minutes and the other is solid teak that takes four people to lift.</p>
                <p>That is why the final number comes after a survey. Ten minutes on a video call is normally enough: walk through the rooms, open the cupboards, show the staircase and the spot where the truck can stand. We send the written quote after that. If it falls outside the range you saw here, we tell you which item or condition caused it.</p>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-head"><h2>Things that push you up or down the range</h2></div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('calendar-check', 'icon-lg') ?><h3>Your date</h3></div>
                    <p class="mb-0">The last and first few days of the month and all weekends sit at the upper end.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('signpost-split', 'icon-lg') ?><h3>Carrying distance</h3></div>
                    <p class="mb-0">A truck at the door is worth more than a discount coupon.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('box-seam', 'icon-lg') ?><h3>Fragile share</h3></div>
                    <p class="mb-0">Homes with a lot of glass need more hours and more material.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="box h-100">
                    <div class="card-head"><?= icon('truck', 'icon-lg') ?><h3>Shared or dedicated</h3></div>
                    <p class="mb-0">For intercity moves, part load pulls the price down and stretches the delivery window.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4">Budget for the costs that are not ours</h2>
        <div class="panel prose">
            <p>The mover's bill is only one part of changing homes. Keep some money aside for the rest, so it does not surprise you in a week when many payments fall together.</p>
            <p>The new landlord will want a security deposit, which is often two or three months of rent, and the broker may want a month's rent. Societies charge move-in fees. You may need painting at the old home to recover your deposit. AC refitting, a new gas hose, curtain rods, a plumber and an electrician add up faster than you expect. Then there is food: most families order in for three or four days.</p>
            <p>As a rule of thumb, take the calculator's upper figure and add half of it again for these items in a local move. For an intercity move, add travel and one or two hotel nights.</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2 class="mb-4">Using the estimate to compare movers</h2>
        <div class="panel prose">
            <p>Write down the range before you start calling companies. If a quote is far below the lower figure, ask what has been left out. If it is far above the upper one, ask which item or condition makes it so. Both questions are fair, and a professional can answer them without getting annoyed.</p>
            <p>Share the same item list, the same floors and the same date with everybody. Ask each company to include GST, or ask all of them to leave it out. Otherwise you are comparing different things. Our <a href="<?= site_url('moving-tips') ?>">moving tips</a> page has more on choosing a mover, and the <a href="<?= site_url('packers-and-movers-charges') ?>">charges page</a> explains the extras that may appear.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Calculator questions</h2>
            <p>Tap a question to read the answer. Not answered here? <a href="<?= site_url('contact') ?>">Send us your question</a>.</p>
        </div>
        <div class="row gx-3">
            <div class="col-lg-6">
                <details class="faq" name="faq" open>
                    <summary>Is this the final price?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>No. It is a planning range before GST and insurance. The fixed price is given in writing after a survey.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>My destination is not in the list. What should I do?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Choose "Other city" and enter the road distance from Navi Mumbai. A map app will give you the number.</p></div>
                </details>
            </div>
            <div class="col-lg-6">
                <details class="faq" name="faq">
                    <summary>Can I use it for a move into Mumbai?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Yes, as a first estimate. The distance is the same. Availability of a truck in the other city can change the price.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Why is the gap between the two numbers so wide?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>Because homes of the same size differ a lot. The closer your details are to the description of the lower figure, the closer your quote will be to it.</p></div>
                </details>
                <details class="faq" name="faq">
                    <summary>Does the estimate include unpacking?<?= icon('chevron-down') ?></summary>
                    <div class="prose"><p>It includes unloading and refitting beds and tables. Opening cartons and arranging their contents is a separate service. See <a href="<?= site_url('services/packing-unpacking') ?>">packing and unpacking</a>.</p></div>
                </details>
            </div>
        </div>
    </div>
</section>
