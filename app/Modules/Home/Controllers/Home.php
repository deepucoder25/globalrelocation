<?php

namespace Modules\Home\Controllers;

use App\Controllers\BaseController;
use Modules\City\Controllers\City;
use Modules\Services\Models\Services_mdl;
use Modules\Template\Controllers\Template;

class Home extends BaseController
{
    public function index(): string
    {
        return Template::page('Modules\Home\Views\home', [
            'title'       => 'Relocation and Logistics Services in Mumbai | {company3}',
            'description' => 'Home and office shifting, car and bike transport, full truck, part load and import-export from Navi Mumbai. See how each works, the cost and get a written quote.',
            'image'       => 'relocation-and-logistics-truck',
            'service'     => 'Relocation and logistics services',
            'area'        => ['Navi Mumbai', 'Mumbai', 'Thane'],
        ]);
    }

    public function sitemap()
    {
        $urls = ['' => null];
        foreach (['about', 'services', 'city', 'packers-and-movers-charges', 'cost-calculator', 'moving-checklist', 'moving-tips', 'how-it-works', 'transit-insurance', 'faq', 'reviews', 'blog', 'photo-gallery', 'video-gallery', 'contact', 'privacy', 'terms'] as $path) {
            $urls[$path] = null;
        }
        foreach (['services' => Services_mdl::all(), 'city' => City::CITIES, 'route' => City::ROUTES] as $path => $pages) {
            foreach (array_keys($pages) as $slug) {
                $urls["{$path}/{$slug}"] = null;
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
