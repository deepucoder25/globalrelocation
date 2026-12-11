<?php

namespace Modules\Services\Controllers;

use App\Controllers\BaseController;
use Modules\Services\Models\Services_mdl;
use Modules\Template\Controllers\Template;

class Services extends BaseController
{
    public function index(): string
    {
        return Template::page('Modules\Services\Views\services', [
            'title'       => 'Relocation and Logistics: All Our Services | {company3}',
            'description' => 'All our relocation and logistics services: home and office shifting, car and bike transport, storage, full truck, part load, import-export and shifting abroad.',
            'type'        => 'CollectionPage',
            'crumbs'      => ['Services'],
            'image'       => 'cartons-handled-in-warehouse',
        ]);
    }

    public function detail(string $slug): string
    {
        $page = Services_mdl::all()[$slug] ?? null;
        if ($page) {
            $page['crumbs'] = ['services' => 'Services', $page['service']];
        }

        return Template::page("Modules\\Services\\Views\\{$slug}", $page);
    }
}
