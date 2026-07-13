<?php

namespace Database\Seeders;

use App\Models\ShippingZone;
use Illuminate\Database\Seeder;

class ShippingZoneSeeder extends Seeder
{
    public function run(): void
    {
        $zones = [
            // Tier 1 — closest, cheapest
            ['city_name' => 'Jakarta',      'zone' => 'Tier 1', 'base_cost' => 75000,  'cost_per_kg' => 8000],
            ['city_name' => 'Bandung',      'zone' => 'Tier 1', 'base_cost' => 100000, 'cost_per_kg' => 9000],
            ['city_name' => 'Semarang',     'zone' => 'Tier 2', 'base_cost' => 150000, 'cost_per_kg' => 11000],
            ['city_name' => 'Yogyakarta',   'zone' => 'Tier 2', 'base_cost' => 175000, 'cost_per_kg' => 12000],
            ['city_name' => 'Surabaya',     'zone' => 'Tier 2', 'base_cost' => 200000, 'cost_per_kg' => 13000],
            ['city_name' => 'Medan',        'zone' => 'Tier 3', 'base_cost' => 350000, 'cost_per_kg' => 18000],
        ];

        foreach ($zones as $z) {
            ShippingZone::updateOrCreate(
                ['city_name' => $z['city_name']],
                $z
            );
        }

        $this->command?->info('Seeded ' . count($zones) . ' shipping zones.');
    }
}
