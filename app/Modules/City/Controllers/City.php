<?php

namespace Modules\City\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;
use Modules\Template\Controllers\Template;

/**
 * Locations kaise chalu karein:
 * 1. Neeche $allStates me state ki line se // hataiye.
 * 2. Views/data/<state>.php me jo shehar chahiye, unki line se // hataiye.
 * Wahi state /city, menu aur footer me dikhega, aur har shehar ka page city_view.php ke design me banega.
 */
class City extends BaseController
{
    private static array $allStates = [
       ['slug' => 'maharashtra',       'name' => 'Maharashtra',       'code' => 'MH'],
        // ['slug' => 'gujarat',           'name' => 'Gujarat',           'code' => 'GJ'],
        // ['slug' => 'goa',               'name' => 'Goa',               'code' => 'GA'],
        // ['slug' => 'karnataka',         'name' => 'Karnataka',         'code' => 'KA'],
        // ['slug' => 'telangana',         'name' => 'Telangana',         'code' => 'TG'],
        // ['slug' => 'andhra-pradesh',    'name' => 'Andhra Pradesh',    'code' => 'AP'],
        // ['slug' => 'tamil-nadu',        'name' => 'Tamil Nadu',        'code' => 'TN'],
        // ['slug' => 'kerala',            'name' => 'Kerala',            'code' => 'KL'],
        // ['slug' => 'madhya-pradesh',    'name' => 'Madhya Pradesh',    'code' => 'MP'],
        // ['slug' => 'chhattisgarh',      'name' => 'Chhattisgarh',      'code' => 'CT'],
        // ['slug' => 'rajasthan',         'name' => 'Rajasthan',         'code' => 'RJ'],
        // ['slug' => 'delhi',             'name' => 'Delhi',             'code' => 'DL'],
        // ['slug' => 'haryana',           'name' => 'Haryana',           'code' => 'HR'],
        // ['slug' => 'punjab',            'name' => 'Punjab',            'code' => 'PB'],
        // ['slug' => 'uttar-pradesh',     'name' => 'Uttar Pradesh',     'code' => 'UP'],
        // ['slug' => 'uttarakhand',       'name' => 'Uttarakhand',       'code' => 'UT'],
        // ['slug' => 'jammu-and-kashmir', 'name' => 'Jammu and Kashmir', 'code' => 'JK'],
        // ['slug' => 'bihar',             'name' => 'Bihar',             'code' => 'BR'],
        // ['slug' => 'jharkhand',         'name' => 'Jharkhand',         'code' => 'JH'],
        // ['slug' => 'odisha',            'name' => 'Odisha',            'code' => 'OR'],
        // ['slug' => 'west-bengal',       'name' => 'West Bengal',       'code' => 'WB'],
        // ['slug' => 'sikkim',            'name' => 'Sikkim',            'code' => 'SK'],
        // ['slug' => 'assam',             'name' => 'Assam',             'code' => 'AS'],
        // ['slug' => 'arunachal-pradesh', 'name' => 'Arunachal Pradesh', 'code' => 'AR'],
    ];

    /**
     * All States Listing Page (/city)
     */
    public function index(): string
    {
        $data['title']       = "Packers and Movers by State | " . $this->comp['company3'];
        $data['description'] = "Choose your state to see the cities we move to and from. House shifting and goods transport from our office in Koparkhairane, Navi Mumbai.";
        $data['crumbs']      = ['Locations'];
        $data['states']      = self::stateList();
        $data['page']        = 'city';
        $data['module']      = 'city';
        $data['view_file']   = 'Modules\City\Views\states';

        return Template::layout2($data);
    }

    /**
     * State Cities Listing Page (/city/maharashtra, etc.)
     */
    public function state(string $stateSlug): string
    {
        $stateName = self::stateName($stateSlug);
        $cities    = self::cityList($stateSlug);
        if ($stateName === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $data['title']       = "Packers and Movers in " . $stateName . " | " . $this->comp['company3'];
        $data['description'] = "Cities in " . $stateName . " we shift homes and goods to and from, starting at our office in Koparkhairane, Navi Mumbai. Pick your city for details.";
        $data['crumbs']      = ['city' => 'Locations', $stateName];
        $data['stateSlug']   = $stateSlug;
        $data['stateName']   = $stateName;
        $data['cities']      = $cities;
        $data['page']        = 'city';
        $data['module']      = 'city';
        $data['view_file']   = 'Modules\City\Views\city_list';

        return Template::layout2($data);
    }

    /**
     * Dedicated City Shifting Page (/city/maharashtra/pune, etc.)
     */
    public function cityDetail(string $stateSlug, string $citySlug): string
    {
        $stateName = self::stateName($stateSlug);
        $cities    = self::cityList($stateSlug);
        if ($stateName === null || ! isset($cities[$citySlug])) { // sirf uncomment kiye shehar ka page bane
            throw PageNotFoundException::forPageNotFound();
        }
        $cityName = $cities[$citySlug];

        $data['title']        = "Packers and Movers in " . $cityName . ", " . $stateName . " | " . $this->comp['company3'];
        $data['description']  = "House shifting and goods transport for " . $cityName . ", " . $stateName . ", planned from our office in Koparkhairane, Navi Mumbai. Ask for a written quote.";
        $data['crumbs']       = ['city' => 'Locations', "city/{$stateSlug}" => $stateName, $cityName];
        $data['service']      = "Packers and movers in " . $cityName;
        $data['area']         = ['Navi Mumbai', 'Mumbai', $cityName];
        $data['stateSlug']    = $stateSlug;
        $data['stateName']    = $stateName;
        $data['citySlug']     = $citySlug;
        $data['cityName']     = $cityName;
        $data['nearbyCities'] = array_slice(array_diff_key($cities, [$citySlug => '']), 0, 8, true);
        $data['page']         = 'city';
        $data['module']       = 'city';
        $data['view_file']    = 'Modules\City\Views\city_view';

        return Template::layout2($data);
    }

    /** $allStates ke uncomment kiye states: slug => [naam, shehar ginti, photo URL ya ''] */
    public static function stateList(): array
    {
        $states = [];
        foreach (self::$allStates as $state) {
            $states[$state['slug']] = [$state['name'], count(self::cityList($state['slug'])), self::stateImage($state['slug'])];
        }

        return $states;
    }

    /** Views/data/<state>.php ke uncomment kiye shehar: slug => naam */
    public static function cityList(string $stateSlug): array
    {
        $dataFile = APPPATH . "Modules/City/Views/data/{$stateSlug}.php";
        if (self::stateName($stateSlug) === null || ! is_file($dataFile)) {
            return [];
        }
        $cities = [];
        include $dataFile; // sets $cities array

        $list = [];
        foreach ($cities as $city) {
            $list[url_title(strtolower($city['nm']), '-', true)] = $city['nm'];
        }

        return $list;
    }

    /** public/assets/img/state/<slug>.jpg (ya jpeg, png, webp) ho to uska URL */
    private static function stateImage(string $stateSlug): string
    {
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            if (is_file(FCPATH . "assets/img/state/{$stateSlug}.{$ext}")) {
                return base_url("assets/img/state/{$stateSlug}.{$ext}");
            }
        }

        return '';
    }

    /** $allStates me uncomment kiya state ho to uska naam, warna null */
    private static function stateName(string $stateSlug): ?string
    {
        foreach (self::$allStates as $state) {
            if ($state['slug'] === $stateSlug) {
                return $state['name'];
            }
        }

        return null;
    }
}
