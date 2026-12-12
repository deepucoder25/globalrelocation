<?php

namespace Modules\Services\Controllers;

use App\Controllers\BaseController;
use Modules\Template\Controllers\Template;

/**
 * Nayi service: yahan function likhiye, Views/<slug>.php banaiye, Routes.php me route aur Home::sitemap me URL jodiye.
 * Menu, footer, cards, quote form aur gallery me bhi naam likhna hoga (Template/Views/navigation.php, footer.php, Services/Views/service_cards.php, Contacts/Views/quoteform.php).
 */
class Services extends BaseController
{
    public function index(): string
    {
        $data['title']       = "Relocation and Logistics: All Our Services | " . $this->comp['company3'];
        $data['description'] = "All our relocation and logistics services: home and office shifting, car and bike transport, storage, full truck, part load, import-export and shifting abroad.";
        $data['type']        = 'CollectionPage';
        $data['crumbs']      = ['Services'];
        $data['image']       = 'cartons-handled-in-warehouse';
        $data['page']        = 'services';
        $data['module']      = 'services';
        $data['view_file']   = 'Modules\Services\Views\services';

        return Template::layout2($data);
    }

    public function homeShifting(): string
    {
        $data['title']       = "Home Shifting Services in Mumbai | " . $this->comp['company3'];
        $data['description'] = "Home shifting services in Mumbai, Navi Mumbai and Thane for 1RK to 4BHK homes. What is included, room by room packing, prices, time needed and how to prepare.";
        $data['crumbs']      = ['Home shifting'];
        $data['page']        = 'home-shifting';
        $data['module']      = 'services';
        $data['view_file']   = 'Modules\Services\Views\home-shifting';

        return Template::layout2($data);
    }

    public function intercityShifting(): string
    {
        $data['title']       = "Intercity Packers and Movers from Mumbai | " . $this->comp['company3'];
        $data['description'] = "Intercity house shifting from Mumbai to Pune, Ahmedabad, Hyderabad, Delhi and more. Compare part load and full truck, prices, transit days and papers.";
        $data['area']        = ['Navi Mumbai', 'Mumbai', 'Pune', 'Ahmedabad', 'Hyderabad', 'Delhi'];
        $data['crumbs']      = ['Intercity shifting'];
        $data['page']        = 'intercity-shifting';
        $data['module']      = 'services';
        $data['view_file']   = 'Modules\Services\Views\intercity-shifting';

        return Template::layout2($data);
    }

    public function officeRelocation(): string
    {
        $data['title']       = "Office Relocation Services in Mumbai | " . $this->comp['company3'];
        $data['description'] = "Office relocation in Mumbai and Navi Mumbai for startups, clinics, shops and larger offices. Weekend moves, desk labels, IT equipment, timeline and cost factors.";
        $data['crumbs']      = ['Office relocation'];
        $data['page']        = 'office-relocation';
        $data['module']      = 'services';
        $data['view_file']   = 'Modules\Services\Views\office-relocation';

        return Template::layout2($data);
    }

    public function carTransport(): string
    {
        $data['title']       = "Car Transport Services in Mumbai: Rates and Papers | " . $this->comp['company3'];
        $data['description'] = "Car transport from Mumbai and Navi Mumbai to any major city. Rates by distance, open and closed carriers, inspection, papers, NOC and what to do before handover.";
        $data['crumbs']      = ['Car transport'];
        $data['page']        = 'car-transport';
        $data['module']      = 'services';
        $data['view_file']   = 'Modules\Services\Views\car-transport';

        return Template::layout2($data);
    }

    public function bikeTransport(): string
    {
        $data['title']       = "Bike Transport Services in Mumbai: Charges | " . $this->comp['company3'];
        $data['description'] = "Bike transport from Mumbai and Navi Mumbai for scooters and motorcycles. Charges by city, how we wrap and load, train parcel or truck, papers and delivery time.";
        $data['crumbs']      = ['Bike transport'];
        $data['page']        = 'bike-transport';
        $data['module']      = 'services';
        $data['view_file']   = 'Modules\Services\Views\bike-transport';

        return Template::layout2($data);
    }

    public function packingUnpacking(): string
    {
        $data['title']       = "Packing and Unpacking Services in Mumbai | " . $this->comp['company3'];
        $data['description'] = "Packing and unpacking in Mumbai and Navi Mumbai. Materials we use, how fragile items are packed, what unpacking includes, part-packing options and cost factors.";
        $data['crumbs']      = ['Packing and unpacking'];
        $data['page']        = 'packing-unpacking';
        $data['module']      = 'services';
        $data['view_file']   = 'Modules\Services\Views\packing-unpacking';

        return Template::layout2($data);
    }

    public function loadingUnloading(): string
    {
        $data['title']       = "Loading and Unloading Services in Mumbai | " . $this->comp['company3'];
        $data['description'] = "Hire a loading and unloading crew in Mumbai or Navi Mumbai for house goods, office furniture and stock. Crew sizes, stairs, safety and how the price is fixed.";
        $data['crumbs']      = ['Loading and unloading'];
        $data['page']        = 'loading-unloading';
        $data['module']      = 'services';
        $data['view_file']   = 'Modules\Services\Views\loading-unloading';

        return Template::layout2($data);
    }

    public function goodsTransport(): string
    {
        $data['title']       = "Goods Transport in Mumbai: Mini Truck to Container | " . $this->comp['company3'];
        $data['description'] = "Goods transport from Mumbai and Navi Mumbai by mini truck, part load or full truck. Vehicle sizes, how freight is charged, e-way bill, packing and entry timings.";
        $data['area']        = ['Navi Mumbai', 'Mumbai', 'Thane'];
        $data['crumbs']      = ['Goods transport'];
        $data['page']        = 'goods-transport';
        $data['module']      = 'services';
        $data['view_file']   = 'Modules\Services\Views\goods-transport';

        return Template::layout2($data);
    }

    public function fullTruckLoad(): string
    {
        $data['title']       = "Full Truck Load (FTL) Transport from Mumbai | " . $this->comp['company3'];
        $data['description'] = "Book a full truck from Mumbai or Navi Mumbai for factory goods, stock or machines. Truck sizes, how freight is worked out, driver papers and waiting charges.";
        $data['area']        = ['Navi Mumbai', 'Mumbai', 'Thane'];
        $data['crumbs']      = ['Full truck load'];
        $data['page']        = 'full-truck-load';
        $data['module']      = 'services';
        $data['view_file']   = 'Modules\Services\Views\full-truck-load';

        return Template::layout2($data);
    }

    public function partLoad(): string
    {
        $data['title']       = "Part Load Transport from Mumbai (PTL) | " . $this->comp['company3'];
        $data['description'] = "Part load transport from Mumbai and Navi Mumbai for cartons, machines and single items. How weight and volume are charged, time by city, packing and labels.";
        $data['area']        = ['Navi Mumbai', 'Mumbai', 'Thane'];
        $data['crumbs']      = ['Part load transport'];
        $data['page']        = 'part-load';
        $data['module']      = 'services';
        $data['view_file']   = 'Modules\Services\Views\part-load';

        return Template::layout2($data);
    }

    public function businessLogistics(): string
    {
        $data['title']       = "Business Logistics Services in Navi Mumbai | " . $this->comp['company3'];
        $data['description'] = "Logistics for shops, factories and online sellers in Navi Mumbai and Mumbai. Regular trips, stock storage, branch transfers and deliveries at agreed rates.";
        $data['area']        = ['Navi Mumbai', 'Mumbai', 'Thane'];
        $data['crumbs']      = ['Business logistics'];
        $data['page']        = 'business-logistics';
        $data['module']      = 'services';
        $data['view_file']   = 'Modules\Services\Views\business-logistics';

        return Template::layout2($data);
    }

    public function storage(): string
    {
        $data['title']       = "Household Storage in Navi Mumbai: Monthly Rates | " . $this->comp['company3'];
        $data['description'] = "Store furniture, cartons or business stock in Navi Mumbai by the month. Rates by home size, how goods are packed and listed, and how to get them back.";
        $data['crumbs']      = ['Storage and warehousing'];
        $data['page']        = 'storage';
        $data['module']      = 'services';
        $data['view_file']   = 'Modules\Services\Views\storage';

        return Template::layout2($data);
    }

    public function importExport(): string
    {
        $data['title']       = "Import and Export Logistics in Mumbai | " . $this->comp['company3'];
        $data['description'] = "Import and export cargo from Mumbai by sea or air. FCL, LCL and air freight compared, Nhava Sheva port, customs papers, Incoterms and what makes up the cost.";
        $data['area']        = ['Navi Mumbai', 'Mumbai', 'Thane'];
        $data['crumbs']      = ['Import and export'];
        $data['page']        = 'import-export';
        $data['module']      = 'services';
        $data['view_file']   = 'Modules\Services\Views\import-export';

        return Template::layout2($data);
    }

    public function international(): string
    {
        $data['title']       = "International Packers and Movers in Mumbai | " . $this->comp['company3'];
        $data['description'] = "Moving abroad from Mumbai? Compare sea and air freight, shared and full containers, timelines, customs papers, what not to ship and how the cost is worked out.";
        $data['area']        = ['Navi Mumbai', 'Mumbai', 'Thane'];
        $data['crumbs']      = ['International shifting'];
        $data['page']        = 'international';
        $data['module']      = 'services';
        $data['view_file']   = 'Modules\Services\Views\international';

        return Template::layout2($data);
    }
}
