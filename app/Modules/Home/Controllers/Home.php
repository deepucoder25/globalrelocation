<?php

namespace Modules\Home\Controllers;

use App\Controllers\BaseController;
use Modules\City\Controllers\City;
use Modules\Template\Controllers\Template;

class Home extends BaseController
{
    public function index(): string
    {
        $data['title']       = "Relocation and Logistics Services in Mumbai | " . $this->comp['company3'];
        $data['description'] = "Home and office shifting, car and bike transport, full truck, part load and import-export from Navi Mumbai. See how each works, the cost and get a written quote.";
        $data['image']       = 'relocation-and-logistics-truck';
        $data['service']     = 'Relocation and logistics services';
        $data['area']        = ['Navi Mumbai', 'Mumbai', 'Thane'];
        $data['page']        = 'home';
        $data['module']      = 'home';
        $data['view_file']   = 'Modules\Home\Views\home';

        return Template::layout2($data);
    }

    public function sitemap()
    {
        $urls = ['' => null];
        foreach (['about', 'services', 'home-shifting', 'intercity-shifting', 'office-relocation', 'car-transport', 'bike-transport', 'packing-unpacking', 'loading-unloading', 'goods-transport', 'full-truck-load', 'part-load', 'business-logistics', 'storage', 'import-export', 'international', 'city', 'packers-and-movers-charges', 'cost-calculator', 'moving-checklist', 'moving-tips', 'how-it-works', 'transit-insurance', 'faq', 'reviews', 'blog', 'photo-gallery', 'video-gallery', 'contact', 'privacy', 'terms'] as $path) {
            $urls[$path] = null;
        }
        foreach (City::stateList() as $state => [, $count]) {
            if (! $count) {
                continue; // bina shehar wali state sitemap me nahi
            }
            $urls["city/{$state}"] = null;
            foreach (array_keys(City::cityList($state)) as $city) {
                $urls["city/{$state}/{$city}"] = null;
            }
        }
        foreach ($this->db->table('blog')->select('slug, timestamp')->get()->getResult() as $post) {
            $urls["blog/{$post->slug}"] = date('Y-m-d', strtotime($post->timestamp));
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
        foreach ($urls as $path => $date) {
            $xml .= '<url><loc>' . esc(site_url($path)) . '</loc>' . ($date ? "<lastmod>{$date}</lastmod>" : '') . "</url>\n";
        }

        return $this->response->setContentType('application/xml')->setBody($xml . '</urlset>');
    }

    public function robots()
    {
        return $this->response->setContentType('text/plain')
            ->setBody("User-agent: *\nDisallow: /admin\n\nSitemap: " . site_url('sitemap.xml') . "\n");
    }
}
