<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Company details: sirf yahin badliye, poori website (header, footer, content, schema) update ho jayegi.
 * Jis value ko khali '' chhodenge, uska content / section website par nahi dikhega.
 */
class Site extends BaseConfig
{
    public array $comp = [
        'company3'      => 'Global Relocation & Logistics',
        'companydomain' => '',   // apna domain, e.g. globalrelocation.com
        'phone'         => '123456789',
        'phonehtml'     => 'href="tel:123456789"',   // phone badle to yahan bhi badliye
        'mail'          => 'info@example.com',   // apna asli email yahan likhiye
        'mailhtml'      => 'mailto:info@example.com',
        'replyToMail'   => 'info@example.com',
        'whatsapp'      => '91123456789',   // country code ke saath, e.g. 919876543210
        'whatsapphtml'  => 'https://wa.me/91123456789',
        'address'       => 'Plot No. 9, Shop No. 4, City Inclave, Sec. 2A, Koparkhairne, Mumbai, Maharashtra 400709',
        'address1'      => 'Plot No. 9, Shop No. 4, City Inclave, Sec. 2A, Koparkhairne',
        'address2'      => 'Mumbai - 400709, Maharashtra, India',
        'addressRegion' => 'Mumbai',
        'postalCode'    => '400709',
        'companystate'  => 'Maharashtra',
        'workingHours'  => '',   // e.g. Mon - Sun: 8:00 AM - 9:00 PM
        'mapEmbed'      => '',   // Google Maps embed URL

        'startYear'     => '2012',
        'happyClients'  => '10K+',
        'googleRating'  => '4.9',
        'googleReviews' => '345+',
        'googleLink'    => '',   // Google Business Profile link
        'gstNumber'     => '',

        'themeColor'    => '#0F2B46',
        // Abhi sirf app ke home page ke link hain. Yahan apne page ka poora link daaliye
        'facebook'      => 'https://www.facebook.com/',
        'instagram'     => 'https://www.instagram.com/',
        'youtube'       => 'https://www.youtube.com/',
        'linkedin'      => 'https://www.linkedin.com/',
        'twitter'       => 'https://x.com/',
    ];

    public function getComp(): array
    {
        return $this->comp;
    }

    public function __get($key)
    {
        return $this->comp[$key] ?? '';
    }

    public function __isset($key)
    {
        return ! empty($this->comp[$key]);
    }
}
