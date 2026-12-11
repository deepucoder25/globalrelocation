<?php

namespace Modules\City\Controllers;

use App\Controllers\BaseController;
use Modules\Template\Controllers\Template;

/**
 * Nayi city: CITIES me title likhiye aur Views/city-<slug>.php banaiye. Naya route: ROUTES aur Views/route-<slug>.php.
 */
class City extends BaseController
{
    public const CITIES = [
        'navi-mumbai' => [
            'title'       => 'Packers and Movers in Navi Mumbai | {company3}',
            'description' => 'Packers and movers in Navi Mumbai with an office in Koparkhairane. Check the price for your home size, truck sizes, gate pass and lift rules, and what is extra.',
            'crumbs'      => ['city' => 'Where we work', 'Navi Mumbai'],
            'image'       => 'home-shifting-services',
            'service'     => 'Packers and movers in Navi Mumbai',
            'area'        => 'Navi Mumbai',
        ],
        'mumbai' => [
            'title'       => 'Packers and Movers in Mumbai | {company3}',
            'description' => 'Packers and movers in Mumbai for flats, chawls and towers. Prices by home size, truck entry timings, areas from Colaba to Borivali, old buildings and no-lift moves.',
            'crumbs'      => ['city' => 'Where we work', 'Mumbai'],
            'image'       => 'state/mumbai-city-skyline',
            'service'     => 'Packers and movers in Mumbai',
            'area'        => 'Mumbai',
        ],
        'thane' => [
            'title'       => 'Packers and Movers in Thane | {company3}',
            'description' => 'Packers and movers in Thane for Ghodbunder Road towers, Naupada flats and nearby towns. Rates, traffic timing, service lift rules, areas covered and packing help.',
            'crumbs'      => ['city' => 'Where we work', 'Thane'],
            'image'       => 'living-room-after-shifting',
            'service'     => 'Packers and movers in Thane',
            'area'        => 'Thane',
        ],
    ];

    public const ROUTES = [
        'mumbai-to-nashik' => [
            'title'       => 'Mumbai to Nashik Packers and Movers: Charges | {company3}',
            'description' => 'Mumbai to Nashik house shifting, often the same day. Charges for 1 to 3BHK homes, bike transport, Kasara ghat timing, Nashik areas and tips for a low-cost move.',
            'crumbs'      => ['city' => 'Where we work', 'Mumbai to Nashik'],
            'image'       => 'trucks-on-highway',
            'service'     => 'Mumbai to Nashik house shifting',
            'area'        => ['Navi Mumbai', 'Mumbai', 'Nashik'],
        ],
        'mumbai-to-delhi' => [
            'title'       => 'Mumbai to Delhi Packers and Movers: Charges | {company3}',
            'description' => 'Mumbai to Delhi house shifting: prices by home size, car and bike transport, 4 to 6 days transit, Delhi truck entry hours, NCR areas and old vehicle rules.',
            'crumbs'      => ['city' => 'Where we work', 'Mumbai to Delhi'],
            'image'       => 'relocation-and-logistics-truck',
            'service'     => 'Mumbai to Delhi house shifting',
            'area'        => ['Navi Mumbai', 'Mumbai', 'Delhi'],
        ],
        'mumbai-to-ahmedabad' => [
            'title'       => 'Mumbai to Ahmedabad Packers and Movers: Charges | {company3}',
            'description' => 'Mumbai to Ahmedabad shifting on NH 48. Prices for 1 to 3BHK homes, bike and car transport, transit days, delivery areas, vehicle NOC and summer packing tips.',
            'crumbs'      => ['city' => 'Where we work', 'Mumbai to Ahmedabad'],
            'image'       => 'state/sabarmati-river-ahmedabad',
            'service'     => 'Mumbai to Ahmedabad house shifting',
            'area'        => ['Navi Mumbai', 'Mumbai', 'Ahmedabad'],
        ],
        'mumbai-to-hyderabad' => [
            'title'       => 'Mumbai to Hyderabad Packers and Movers: Charges | {company3}',
            'description' => 'Mumbai to Hyderabad house shifting through Pune and Solapur. Charges by home size, car and bike rates, transit time, Hyderabad areas and what to pack yourself.',
            'crumbs'      => ['city' => 'Where we work', 'Mumbai to Hyderabad'],
            'image'       => 'state/mumbai-to-hyderabad-shifting',
            'service'     => 'Mumbai to Hyderabad house shifting',
            'area'        => ['Navi Mumbai', 'Mumbai', 'Hyderabad'],
        ],
        'mumbai-to-pune' => [
            'title'       => 'Mumbai to Pune Packers and Movers: Charges and Time | {company3}',
            'description' => 'Mumbai to Pune house shifting in a day for most small homes. Charges for 1, 2 and 3BHK, bike and car rates, Pune delivery areas, ghat timing and packing tips.',
            'crumbs'      => ['city' => 'Where we work', 'Mumbai to Pune'],
            'image'       => 'intercity-shifting-services',
            'service'     => 'Mumbai to Pune house shifting',
            'area'        => ['Navi Mumbai', 'Mumbai', 'Pune'],
        ],
    ];

    public function index(): string
    {
        return Template::page('Modules\City\Views\branches', [
            'title'       => 'Where We Work: Navi Mumbai, Mumbai, Thane | {company3}',
            'description' => 'Our office is in Koparkhairane, Navi Mumbai. See which areas we pick up from, the cities we deliver to, road distances, prices and who unloads at the other end.',
            'type'        => 'CollectionPage',
            'crumbs'      => ['Where we work'],
            'image'       => 'state/csmt-building-mumbai',
        ]);
    }

    public function city(string $slug): string
    {
        return Template::page("Modules\\City\\Views\\city-{$slug}", self::CITIES[$slug] ?? null);
    }

    public function route(string $slug): string
    {
        return Template::page("Modules\\City\\Views\\route-{$slug}", self::ROUTES[$slug] ?? null);
    }
}
