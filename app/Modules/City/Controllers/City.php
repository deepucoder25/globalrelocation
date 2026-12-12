<?php

namespace Modules\City\Controllers;

use App\Controllers\BaseController;
use Modules\Template\Controllers\Template;

/**
 * Nayi city ya route: yahan function likhiye, Views me page banaiye, Routes.php aur Home::sitemap me URL jodiye.
 */
class City extends BaseController
{
    public function index(): string
    {
        $data['title']       = "Where We Work: Navi Mumbai, Mumbai, Thane | " . $this->comp['company3'];
        $data['description'] = "Our office is in Koparkhairane, Navi Mumbai. See which areas we pick up from, the cities we deliver to, road distances, prices and who unloads at the other end.";
        $data['type']        = 'CollectionPage';
        $data['crumbs']      = ['Where we work'];
        $data['image']       = 'state/csmt-building-mumbai';
        $data['page']        = 'city';
        $data['module']      = 'city';
        $data['view_file']   = 'Modules\City\Views\branches';

        return Template::layout2($data);
    }

    public function naviMumbai(): string
    {
        $data['title']       = "Packers and Movers in Navi Mumbai | " . $this->comp['company3'];
        $data['description'] = "Packers and movers in Navi Mumbai with an office in Koparkhairane. Check the price for your home size, truck sizes, gate pass and lift rules, and what is extra.";
        $data['crumbs']      = ['city' => 'Where we work', 'Navi Mumbai'];
        $data['image']       = 'home-shifting-services';
        $data['service']     = 'Packers and movers in Navi Mumbai';
        $data['area']        = 'Navi Mumbai';
        $data['page']        = 'navi-mumbai';
        $data['module']      = 'city';
        $data['view_file']   = 'Modules\City\Views\city-navi-mumbai';

        return Template::layout2($data);
    }

    public function mumbai(): string
    {
        $data['title']       = "Packers and Movers in Mumbai | " . $this->comp['company3'];
        $data['description'] = "Packers and movers in Mumbai for flats, chawls and towers. Prices by home size, truck entry timings, areas from Colaba to Borivali, old buildings and no-lift moves.";
        $data['crumbs']      = ['city' => 'Where we work', 'Mumbai'];
        $data['image']       = 'state/mumbai-city-skyline';
        $data['service']     = 'Packers and movers in Mumbai';
        $data['area']        = 'Mumbai';
        $data['page']        = 'mumbai';
        $data['module']      = 'city';
        $data['view_file']   = 'Modules\City\Views\city-mumbai';

        return Template::layout2($data);
    }

    public function thane(): string
    {
        $data['title']       = "Packers and Movers in Thane | " . $this->comp['company3'];
        $data['description'] = "Packers and movers in Thane for Ghodbunder Road towers, Naupada flats and nearby towns. Rates, traffic timing, service lift rules, areas covered and packing help.";
        $data['crumbs']      = ['city' => 'Where we work', 'Thane'];
        $data['image']       = 'living-room-after-shifting';
        $data['service']     = 'Packers and movers in Thane';
        $data['area']        = 'Thane';
        $data['page']        = 'thane';
        $data['module']      = 'city';
        $data['view_file']   = 'Modules\City\Views\city-thane';

        return Template::layout2($data);
    }

    public function mumbaiToNashik(): string
    {
        $data['title']       = "Mumbai to Nashik Packers and Movers: Charges | " . $this->comp['company3'];
        $data['description'] = "Mumbai to Nashik house shifting, often the same day. Charges for 1 to 3BHK homes, bike transport, Kasara ghat timing, Nashik areas and tips for a low-cost move.";
        $data['crumbs']      = ['city' => 'Where we work', 'Mumbai to Nashik'];
        $data['image']       = 'trucks-on-highway';
        $data['service']     = 'Mumbai to Nashik house shifting';
        $data['area']        = ['Navi Mumbai', 'Mumbai', 'Nashik'];
        $data['page']        = 'mumbai-to-nashik';
        $data['module']      = 'city';
        $data['view_file']   = 'Modules\City\Views\route-mumbai-to-nashik';

        return Template::layout2($data);
    }

    public function mumbaiToDelhi(): string
    {
        $data['title']       = "Mumbai to Delhi Packers and Movers: Charges | " . $this->comp['company3'];
        $data['description'] = "Mumbai to Delhi house shifting: prices by home size, car and bike transport, 4 to 6 days transit, Delhi truck entry hours, NCR areas and old vehicle rules.";
        $data['crumbs']      = ['city' => 'Where we work', 'Mumbai to Delhi'];
        $data['image']       = 'relocation-and-logistics-truck';
        $data['service']     = 'Mumbai to Delhi house shifting';
        $data['area']        = ['Navi Mumbai', 'Mumbai', 'Delhi'];
        $data['page']        = 'mumbai-to-delhi';
        $data['module']      = 'city';
        $data['view_file']   = 'Modules\City\Views\route-mumbai-to-delhi';

        return Template::layout2($data);
    }

    public function mumbaiToAhmedabad(): string
    {
        $data['title']       = "Mumbai to Ahmedabad Packers and Movers: Charges | " . $this->comp['company3'];
        $data['description'] = "Mumbai to Ahmedabad shifting on NH 48. Prices for 1 to 3BHK homes, bike and car transport, transit days, delivery areas, vehicle NOC and summer packing tips.";
        $data['crumbs']      = ['city' => 'Where we work', 'Mumbai to Ahmedabad'];
        $data['image']       = 'state/sabarmati-river-ahmedabad';
        $data['service']     = 'Mumbai to Ahmedabad house shifting';
        $data['area']        = ['Navi Mumbai', 'Mumbai', 'Ahmedabad'];
        $data['page']        = 'mumbai-to-ahmedabad';
        $data['module']      = 'city';
        $data['view_file']   = 'Modules\City\Views\route-mumbai-to-ahmedabad';

        return Template::layout2($data);
    }

    public function mumbaiToHyderabad(): string
    {
        $data['title']       = "Mumbai to Hyderabad Packers and Movers: Charges | " . $this->comp['company3'];
        $data['description'] = "Mumbai to Hyderabad house shifting through Pune and Solapur. Charges by home size, car and bike rates, transit time, Hyderabad areas and what to pack yourself.";
        $data['crumbs']      = ['city' => 'Where we work', 'Mumbai to Hyderabad'];
        $data['image']       = 'state/mumbai-to-hyderabad-shifting';
        $data['service']     = 'Mumbai to Hyderabad house shifting';
        $data['area']        = ['Navi Mumbai', 'Mumbai', 'Hyderabad'];
        $data['page']        = 'mumbai-to-hyderabad';
        $data['module']      = 'city';
        $data['view_file']   = 'Modules\City\Views\route-mumbai-to-hyderabad';

        return Template::layout2($data);
    }

    public function mumbaiToPune(): string
    {
        $data['title']       = "Mumbai to Pune Packers and Movers: Charges and Time | " . $this->comp['company3'];
        $data['description'] = "Mumbai to Pune house shifting in a day for most small homes. Charges for 1, 2 and 3BHK, bike and car rates, Pune delivery areas, ghat timing and packing tips.";
        $data['crumbs']      = ['city' => 'Where we work', 'Mumbai to Pune'];
        $data['image']       = 'intercity-shifting-services';
        $data['service']     = 'Mumbai to Pune house shifting';
        $data['area']        = ['Navi Mumbai', 'Mumbai', 'Pune'];
        $data['page']        = 'mumbai-to-pune';
        $data['module']      = 'city';
        $data['view_file']   = 'Modules\City\Views\route-mumbai-to-pune';

        return Template::layout2($data);
    }
}
