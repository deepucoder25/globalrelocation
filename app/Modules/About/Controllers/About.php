<?php

namespace Modules\About\Controllers;

use App\Controllers\BaseController;
use Modules\Template\Controllers\Template;

class About extends BaseController
{
    public function index(): string
    {
        $data['title']       = "About Us: Relocation and Logistics in Koparkhairane | " . $this->comp['company3'];
        $data['description'] = "About " . $this->comp['company3'] . ", a relocation and logistics company in Koparkhairane, Navi Mumbai. How we work and how to check us before you book.";
        $data['type']        = 'AboutPage';
        $data['crumbs']      = ['About us'];
        $data['image']       = 'cartons-handled-in-warehouse';
        $data['page']        = 'about';
        $data['module']      = 'about';
        $data['view_file']   = 'Modules\About\Views\about';

        return Template::layout2($data);
    }

    public function faqs(): string
    {
        $data['title']       = "Relocation and Logistics FAQs: Price, Booking, Claims | " . $this->comp['company3'];
        $data['description'] = "Answers on house shifting and goods transport from Mumbai: booking, prices, GST, packing, restricted items, delivery time, insurance, claims and storage.";
        $data['crumbs']      = ['FAQs'];
        $data['page']        = 'faq';
        $data['module']      = 'about';
        $data['view_file']   = 'Modules\About\Views\faq';

        return Template::layout2($data);
    }

    public function privacy(): string
    {
        $data['title']       = "Privacy Policy | " . $this->comp['company3'];
        $data['description'] = "How " . $this->comp['company3'] . " collects, uses and protects the personal details you give us for a quote, a booking or a review.";
        $data['crumbs']      = ['Privacy policy'];
        $data['page']        = 'privacy';
        $data['module']      = 'about';
        $data['view_file']   = 'Modules\About\Views\privacy';

        return Template::layout2($data);
    }

    public function terms(): string
    {
        $data['title']       = "Terms and Conditions | " . $this->comp['company3'];
        $data['description'] = "Terms for packing, moving, vehicle transport and storage by " . $this->comp['company3'] . ": quotes, payment, cancellation, liability and claims.";
        $data['crumbs']      = ['Terms and conditions'];
        $data['page']        = 'terms';
        $data['module']      = 'about';
        $data['view_file']   = 'Modules\About\Views\terms';

        return Template::layout2($data);
    }
}
