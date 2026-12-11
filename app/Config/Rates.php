<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Price ranges (INR). Charges page, city / route pages aur calculator sab yahin se chalte hain.
 * local      : same-city move [min, max]
 * base + km  : intercity = base + (km x per-km) [min, max]
 * storage    : per month [min, max]
 */
class Rates extends BaseConfig
{
    public array $homes = [
        'few'  => ['label' => 'Few items / 1 RK', 'local' => [3500, 6500],   'base' => [5500, 9000],   'km' => [4, 6],       'storage' => [1200, 2000]],
        '1bhk' => ['label' => '1 BHK',            'local' => [5000, 9500],   'base' => [8500, 13500],  'km' => [7.5, 10.5],  'storage' => [2000, 3500]],
        '2bhk' => ['label' => '2 BHK',            'local' => [8000, 14000],  'base' => [11500, 19000], 'km' => [10.5, 14.5], 'storage' => [3500, 5500]],
        '3bhk' => ['label' => '3 BHK',            'local' => [12000, 20000], 'base' => [16000, 26500], 'km' => [14, 20],     'storage' => [5000, 8500]],
        '4bhk' => ['label' => '4 BHK / villa',    'local' => [18000, 32000], 'base' => [24000, 38000], 'km' => [19, 28],     'storage' => [8000, 13000]],
    ];

    public array $vehicles = [
        'bike' => ['label' => 'Bike or scooter', 'base' => [2800, 4200], 'km' => [1.3, 2.2]],
        'car'  => ['label' => 'Car',             'base' => [5500, 8000], 'km' => [4.2, 5.8]],
    ];

    /** Navi Mumbai office se approx road distance (km) aur transit days */
    public array $cities = [
        'Pune'      => [130, '1 day'],
        'Nashik'    => [160, '1 day'],
        'Surat'     => [290, '1 to 2 days'],
        'Ahmedabad' => [530, '2 to 3 days'],
        'Goa'       => [570, '2 to 3 days'],
        'Hyderabad' => [690, '2 to 3 days'],
        'Nagpur'    => [810, '2 to 4 days'],
        'Jaipur'    => [1150, '3 to 5 days'],
        'Chennai'   => [1320, '3 to 5 days'],
        'Delhi'     => [1420, '4 to 6 days'],
        'Kolkata'   => [1900, '5 to 7 days'],
    ];

    /** Distance wali charge range: "₹12,000 - ₹18,000" */
    public function intercity(array $item, int $km): string
    {
        return $this->range([$item['base'][0] + $item['km'][0] * $km, $item['base'][1] + $item['km'][1] * $km]);
    }

    public function range(array $pair): string
    {
        [$min, $max] = array_map(static fn ($v) => number_format(round($v / 100) * 100), $pair);

        return "₹{$min} - ₹{$max}";
    }

    /** Local charge + ek ya zyada cities ki table rows */
    public function homeRows(array $cities, bool $local = true): array
    {
        $rows = [];
        foreach ($this->homes as $home) {
            $row = [$home['label']];
            if ($local) {
                $row[] = $this->range($home['local']);
            }
            foreach ($cities as $city) {
                $row[] = $this->intercity($home, $this->cities[$city][0]);
            }
            $rows[] = $row;
        }

        return $rows;
    }

    public function vehicleRows(array $cities): array
    {
        $rows = [];
        foreach ($cities as $city) {
            [$km, $days] = $this->cities[$city];
            $rows[]      = [$city, "$km km", $this->intercity($this->vehicles['bike'], $km), $this->intercity($this->vehicles['car'], $km), $days];
        }

        return $rows;
    }
}
