<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // ── Material prices (per m²) ───────────────────────────
            [
                'key' => 'material.teak.price', 'value' => 1500000, 'type' => 'number',
                'group' => 'material', 'label' => 'Jati (Teak)', 'unit' => 'Rp/m²',
                'description' => 'Harga kayu jati per meter persegi.', 'sort_order' => 1,
            ],
            [
                'key' => 'material.mahogany.price', 'value' => 1000000, 'type' => 'number',
                'group' => 'material', 'label' => 'Mahoni (Mahogany)', 'unit' => 'Rp/m²',
                'description' => 'Harga kayu mahoni per meter persegi.', 'sort_order' => 2,
            ],

            // ── Finishing prices (per unit) ────────────────────────
            [
                'key' => 'finishing.natural.price', 'value' => 200000, 'type' => 'number',
                'group' => 'finishing', 'label' => 'Natural', 'unit' => 'Rp/unit',
                'description' => 'Finishing natural — pernis transparan.', 'sort_order' => 1,
            ],
            [
                'key' => 'finishing.duco.price', 'value' => 350000, 'type' => 'number',
                'group' => 'finishing', 'label' => 'Duco', 'unit' => 'Rp/unit',
                'description' => 'Finishing duco — cat solid warna pilihan.', 'sort_order' => 2,
            ],
            [
                'key' => 'finishing.melamine.price', 'value' => 500000, 'type' => 'number',
                'group' => 'finishing', 'label' => 'Melamine', 'unit' => 'Rp/unit',
                'description' => 'Finishing melamine — lapisan pelindung tahan lama.', 'sort_order' => 3,
            ],

            // ── Labor costs (per unit) ─────────────────────────────
            [
                'key' => 'labor.cabinet.price', 'value' => 500000, 'type' => 'number',
                'group' => 'labor', 'label' => 'Lemari (Cabinet)', 'unit' => 'Rp/unit',
                'description' => 'Biaya jasa pembuatan lemari.', 'sort_order' => 1,
            ],
            [
                'key' => 'labor.door.price', 'value' => 300000, 'type' => 'number',
                'group' => 'labor', 'label' => 'Pintu (Door)', 'unit' => 'Rp/unit',
                'description' => 'Biaya jasa pembuatan pintu.', 'sort_order' => 2,
            ],

            // ── Configurator defaults ──────────────────────────────
            [
                'key' => 'configurator.min_length', 'value' => 10, 'type' => 'number',
                'group' => 'configurator', 'label' => 'Panjang minimum', 'unit' => 'cm',
                'description' => 'Batas bawah input panjang.', 'sort_order' => 1,
            ],
            [
                'key' => 'configurator.max_length', 'value' => 300, 'type' => 'number',
                'group' => 'configurator', 'label' => 'Panjang maksimum', 'unit' => 'cm',
                'description' => 'Batas atas input panjang.', 'sort_order' => 2,
            ],
            [
                'key' => 'configurator.min_width', 'value' => 10, 'type' => 'number',
                'group' => 'configurator', 'label' => 'Lebar minimum', 'unit' => 'cm',
                'description' => 'Batas bawah input lebar.', 'sort_order' => 3,
            ],
            [
                'key' => 'configurator.max_width', 'value' => 200, 'type' => 'number',
                'group' => 'configurator', 'label' => 'Lebar maksimum', 'unit' => 'cm',
                'description' => 'Batas atas input lebar.', 'sort_order' => 4,
            ],
            [
                'key' => 'configurator.min_thickness', 'value' => 1, 'type' => 'number',
                'group' => 'configurator', 'label' => 'Tebal minimum', 'unit' => 'cm',
                'description' => 'Batas bawah input tebal.', 'sort_order' => 5,
            ],
            [
                'key' => 'configurator.max_thickness', 'value' => 10, 'type' => 'number',
                'group' => 'configurator', 'label' => 'Tebal maksimum', 'unit' => 'cm',
                'description' => 'Batas atas input tebal.', 'sort_order' => 6,
            ],
        ];

        foreach ($settings as $s) {
            Setting::updateOrCreate(['key' => $s['key']], $s);
        }

        $this->command?->info('Seeded ' . count($settings) . ' settings.');
    }
}
