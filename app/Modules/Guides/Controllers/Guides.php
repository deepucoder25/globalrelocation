<?php

namespace Modules\Guides\Controllers;

use App\Controllers\BaseController;
use Modules\Template\Controllers\Template;

class Guides extends BaseController
{
    public function charges(): string
    {
        $data['title']       = "Packers and Movers Charges in Mumbai: Price List | " . $this->comp['company3'];
        $data['description'] = "Packers and movers charges for local and intercity moves from Mumbai and Navi Mumbai. Price list by BHK, car and bike rates, extra charges, GST and quotes.";
        $data['crumbs']      = ['Packers and movers charges'];
        $data['image']       = 'packers-and-movers-charges';
        $data['page']        = 'packers-and-movers-charges';
        $data['module']      = 'guides';
        $data['view_file']   = 'Modules\Guides\Views\packers-and-movers-charges';

        return Template::layout2($data);
    }

    public function calculator(): string
    {
        $data['title']       = "Packers and Movers Cost Calculator, Mumbai | " . $this->comp['company3'];
        $data['description'] = "Free moving cost calculator for Mumbai and Navi Mumbai. Choose home size, distance, floors and vehicles to see a price range. No phone number needed.";
        $data['crumbs']      = ['Cost calculator'];
        $data['page']        = 'cost-calculator';
        $data['module']      = 'guides';
        $data['view_file']   = 'Modules\Guides\Views\cost-calculator';

        return Template::layout2($data);
    }

    public function checklist(): string
    {
        $data['title']       = "House Moving Checklist: 4 Weeks to Moving Day | " . $this->comp['company3'];
        $data['description'] = "A week by week house moving checklist for India. What to do four weeks before, one week before, on moving day and after, plus address changes and a first-night box.";
        $data['crumbs']      = ['Moving checklist'];
        $data['image']       = 'moving-checklist-notebook';
        $data['page']        = 'moving-checklist';
        $data['module']      = 'guides';
        $data['view_file']   = 'Modules\Guides\Views\moving-checklist';

        return Template::layout2($data);
    }

    public function tips(): string
    {
        $data['title']       = "Packing and Moving Tips for Indian Homes | " . $this->comp['company3'];
        $data['description'] = "Practical packing and moving tips: how to pack dishes, TV and clothes, choose honest packers and movers, avoid scams, move in the monsoon and settle in faster.";
        $data['crumbs']      = ['Moving tips'];
        $data['image']       = 'packing-tips-cardboard-box';
        $data['page']        = 'moving-tips';
        $data['module']      = 'guides';
        $data['view_file']   = 'Modules\Guides\Views\moving-tips';

        return Template::layout2($data);
    }

    public function howItWorks(): string
    {
        $data['title']       = "How Our Packing and Moving Process Works | " . $this->comp['company3'];
        $data['description'] = "See how a move works from first call to final check: survey, written quote, packing, loading, transit, delivery and claims, with what you do at each stage.";
        $data['crumbs']      = ['How it works'];
        $data['image']       = 'packing-and-unpacking-services';
        $data['page']        = 'how-it-works';
        $data['module']      = 'guides';
        $data['view_file']   = 'Modules\Guides\Views\how-it-works';

        return Template::layout2($data);
    }

    public function insurance(): string
    {
        $data['title']       = "Transit Insurance for House Shifting Explained | " . $this->comp['company3'];
        $data['description'] = "What transit insurance covers when you move house, what it leaves out, how the premium and declared value work, and how to file a claim step by step.";
        $data['crumbs']      = ['Transit insurance'];
        $data['image']       = 'transit-insurance-goods-truck';
        $data['page']        = 'transit-insurance';
        $data['module']      = 'guides';
        $data['view_file']   = 'Modules\Guides\Views\transit-insurance';

        return Template::layout2($data);
    }
}
