<?php

namespace Modules\About\Controllers;

use App\Controllers\BaseController;
use Modules\Template\Controllers\Template;

class About extends BaseController
{
    /** Har page ka title aur SEO. Page ka HTML Views/<naam>.php me hai */
    private array $pages = [
        'about' => [
            'title'       => 'About Us: Relocation and Logistics in Koparkhairane | {company3}',
            'description' => 'About {company3}, a relocation and logistics company in Koparkhairane, Navi Mumbai. How we work and how to check us before you book.',
            'type'        => 'AboutPage',
            'crumbs'      => ['About us'],
            'image'       => 'cartons-handled-in-warehouse',
        ],
        'faq' => [
            'title'       => 'Relocation and Logistics FAQs: Price, Booking, Claims | {company3}',
            'description' => 'Answers on house shifting and goods transport from Mumbai: booking, prices, GST, packing, restricted items, delivery time, insurance, claims and storage.',
            'crumbs'      => ['FAQs'],
        ],
        'privacy' => [
            'title'       => 'Privacy Policy | {company3}',
            'description' => 'How {company3} collects, uses and protects the personal details you give us for a quote, a booking or a review.',
            'crumbs'      => ['Privacy policy'],
        ],
        'terms' => [
            'title'       => 'Terms and Conditions | {company3}',
            'description' => 'Terms for packing, moving, vehicle transport and storage by {company3}: quotes, payment, cancellation, liability and claims.',
            'crumbs'      => ['Terms and conditions'],
        ],
    ];

    public function page(string $slug): string
    {
        return Template::page("Modules\\About\\Views\\{$slug}", $this->pages[$slug] ?? null);
    }
}
