<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            ShippingZoneSeeder::class,
            SettingSeeder::class,
            ProductPortfolioSeeder::class,
            TestimonialSeeder::class,
        ]);
    }
}
