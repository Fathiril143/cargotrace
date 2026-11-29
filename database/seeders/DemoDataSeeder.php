<?php

namespace Database\Seeders;

use App\Models\Carrier;
use App\Models\Location;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['code' => 'CARGOTRACE-AIR', 'name' => 'CargoTrace Air Logistics', 'contact_email' => 'air@example.test'],
            ['code' => 'CARGOTRACE-OCEAN', 'name' => 'CargoTrace Ocean Freight', 'contact_email' => 'ocean@example.test'],
            ['code' => 'CARGOTRACE-GROUND', 'name' => 'CargoTrace Ground Network', 'contact_email' => 'ground@example.test'],
        ] as $carrier) {
            Carrier::updateOrCreate(['code' => $carrier['code']], [...$carrier, 'is_active' => true]);
        }

        foreach ([
            ['name' => 'Jakarta International Port', 'city' => 'Jakarta', 'country' => 'ID', 'latitude' => -6.1040, 'longitude' => 106.8800],
            ['name' => 'Singapore Port', 'city' => 'Singapore', 'country' => 'SG', 'latitude' => 1.2644, 'longitude' => 103.8200],
            ['name' => 'Port of Rotterdam', 'city' => 'Rotterdam', 'country' => 'NL', 'latitude' => 51.9244, 'longitude' => 4.4777],
            ['name' => 'Port Botany', 'city' => 'Sydney', 'country' => 'AU', 'latitude' => -33.9680, 'longitude' => 151.2300],
            ['name' => 'Los Angeles Port', 'city' => 'Los Angeles', 'country' => 'US', 'latitude' => 33.7405, 'longitude' => -118.2775],
        ] as $location) {
            Location::updateOrCreate(['name' => $location['name']], $location);
        }
    }
}
