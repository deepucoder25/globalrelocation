<?php

namespace Modules\Guides\Controllers;

use App\Controllers\BaseController;
use Modules\Template\Controllers\Template;

class Guides extends BaseController
{
    /** Har page ka title aur SEO. Page ka HTML Views/<naam>.php me hai */
    private array $pages = [
        'cost-calculator' => [
            'title'       => 'Packers and Movers Cost Calculator, Mumbai | {company3}',
            'description' => 'Free moving cost calculator for Mumbai and Navi Mumbai. Choose home size, distance, floors and vehicles to see a price range. No phone number needed.',
            'crumbs'      => ['Cost calculator'],
        ],
        'how-it-works' => [
            'title'       => 'How Our Packing and Moving Process Works | {company3}',
            'description' => 'See how a move works from first call to final check: survey, written quote, packing, loading, transit, delivery and claims, with what you do at each stage.',
            'crumbs'      => ['How it works'],
            'image'       => 'packing-and-unpacking-services',
        ],
        'moving-checklist' => [
            'title'       => 'House Moving Checklist: 4 Weeks to Moving Day | {company3}',
            'description' => 'A week by week house moving checklist for India. What to do four weeks before, one week before, on moving day and after, plus address changes and a first-night box.',
            'crumbs'      => ['Moving checklist'],
            'image'       => 'moving-checklist-notebook',
        ],
        'moving-tips' => [
            'title'       => 'Packing and Moving Tips for Indian Homes | {company3}',
            'description' => 'Practical packing and moving tips: how to pack dishes, TV and clothes, choose honest packers and movers, avoid scams, move in the monsoon and settle in faster.',
            'crumbs'      => ['Moving tips'],
            'image'       => 'packing-tips-cardboard-box',
        ],
        'packers-and-movers-charges' => [
            'title'       => 'Packers and Movers Charges in Mumbai: Price List | {company3}',
            'description' => 'Packers and movers charges for local and intercity moves from Mumbai and Navi Mumbai. Price list by BHK, car and bike rates, extra charges, GST and quotes.',
            'crumbs'      => ['Packers and movers charges'],
            'image'       => 'packers-and-movers-charges',
        ],
        'transit-insurance' => [
            'title'       => 'Transit Insurance for House Shifting Explained | {company3}',
            'description' => 'What transit insurance covers when you move house, what it leaves out, how the premium and declared value work, and how to file a claim step by step.',
            'crumbs'      => ['Transit insurance'],
            'image'       => 'transit-insurance-goods-truck',
        ],
    ];

    public function page(string $slug): string
    {
        return Template::page("Modules\\Guides\\Views\\{$slug}", $this->pages[$slug] ?? null);
    }
}
