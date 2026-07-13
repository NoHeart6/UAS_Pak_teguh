<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductPortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name_id'        => 'Meja Tamu Coffee Table Jati Solid',
                'name_en'        => 'Solid Teak Coffee Table',
                'slug'           => 'meja-tamu-coffee-table-jati',
                'description_id' => 'Coffee table dengan top kayu jati solid ber-finishing natural, kaki splay miring untuk kestabilan. Cocok untuk ruang tamu modern maupun klasik.',
                'description_en' => 'Solid teak coffee table with natural finish and splayed legs. Pairs well with both modern and classic living rooms.',
                'category'       => 'table',
                'base_price'     => 2850000,
                'images'         => ['/images/portfolio/1493663284031-b7e3aefcae8e.jpg'],
            ],
            [
                'name_id'        => 'Kursi Bar Jati Natural',
                'name_en'        => 'Natural Teak Bar Stool',
                'slug'           => 'kursi-bar-jati-natural',
                'description_id' => 'Kursi bar kayu jati dengan finishing natural doff. Tinggi 75cm, footrest bawah untuk kenyamanan duduk lama. Cocok untuk kitchen island atau meja tinggi.',
                'description_en' => 'Teak bar stool with a matte natural finish. 75cm seat height with a built-in footrest. Ideal for kitchen islands or standing desks.',
                'category'       => 'chair',
                'base_price'     => 1450000,
                'images'         => ['/images/portfolio/1503602642458-232111445657.jpg'],
            ],
            [
                'name_id'        => 'Meja Makan Bundar 4 Seater',
                'name_en'        => 'Round 4-Seater Dining Table',
                'slug'           => 'meja-makan-bundar-4-seater',
                'description_id' => 'Meja makan bundar kayu jati dengan kaki splay, finishing natural satin. Diameter 110cm, muat 4 orang dengan nyaman.',
                'description_en' => 'Round teak dining table with splayed legs and a satin natural finish. 110cm diameter, comfortably seats four.',
                'category'       => 'table',
                'base_price'     => 4200000,
                'images'         => ['/images/portfolio/1519710164239-da123dc03ef4.jpg'],
            ],
            [
                'name_id'        => 'Kursi Lounge Set 4 Pieces',
                'name_en'        => '4-Piece Lounge Chair Set',
                'slug'           => 'kursi-lounge-set-4-pieces',
                'description_id' => 'Set empat kursi lounge dengan rangka kayu jati dan dudukan busa rebound. Finishing natural satin. Untuk ruang keluarga atau area tunggu kantor.',
                'description_en' => 'Set of four lounge chairs with solid teak frames and high-resilience foam cushions. Satin natural finish.',
                'category'       => 'chair',
                'base_price'     => 9750000,
                'images'         => ['/images/portfolio/1538688525198-9b88f6f53126.jpg'],
            ],
            [
                'name_id'        => 'Kursi Dining Pastel Set',
                'name_en'        => 'Pastel Dining Chair Set',
                'slug'           => 'kursi-dining-pastel-set',
                'description_id' => 'Kursi dining dengan dudukan polypropylene dalam pilihan warna kuning mustard dan pastel sage. Rangka powder-coat steel, kaki kayu solid. Set isi 2 kursi.',
                'description_en' => 'Dining chairs with polypropylene seats in mustard yellow and sage pastel. Powder-coated steel frame with solid wood legs. Sold as a pair.',
                'category'       => 'chair',
                'base_price'     => 1850000,
                'images'         => ['/images/portfolio/1551298370-9d3d53740c72.jpg'],
            ],
            [
                'name_id'        => 'Sofa Velvet Hijau Emerald 3 Seater',
                'name_en'        => 'Emerald Velvet 3-Seater Sofa',
                'slug'           => 'sofa-velvet-hijau-3-seater',
                'description_id' => 'Sofa 3 dudukan dengan kain velvet emerald dan kaki kayu jati. Bantalan rebound foam dengan densitas 32kg/m\u00b3. Untuk ruang tamu utama.',
                'description_en' => 'Three-seater sofa upholstered in emerald velvet on solid teak legs. 32kg/m\u00b3 high-resilience foam cushions.',
                'category'       => 'chair',
                'base_price'     => 8500000,
                'images'         => ['/images/portfolio/1555041469-a586c61ea9bc.jpg'],
            ],
            [
                'name_id'        => 'Lemari Sideboard Mahoni Marmer',
                'name_en'        => 'Mahogany Marble Sideboard',
                'slug'           => 'lemari-sideboard-mahoni-marmer',
                'description_id' => 'Sideboard kayu mahoni solid dengan pintu dua daun, handle logam kuningan. Top marmer Carrara, finishing melamine matte. Untuk ruang makan atau foyer.',
                'description_en' => 'Solid mahogany sideboard with two doors and brass handles. Carrara marble top with matte melamine finish.',
                'category'       => 'cabinet',
                'base_price'     => 7200000,
                'images'         => ['/images/portfolio/1567016526105-22da7c13161a.jpg'],
            ],
            [
                'name_id'        => 'Kursi Accent Tufted Putih',
                'name_en'        => 'White Tufted Accent Chair',
                'slug'           => 'kursi-accent-tufted-putih',
                'description_id' => 'Kursi accent dengan kain linen putih dan detail tufted tangan. Kaki kayu jati unfinished, dudukan busa rebound. Untuk sudut baca atau meja rias.',
                'description_en' => 'Accent chair in white linen with hand-tufted detailing. Unfinished teak legs and high-resilience foam seat.',
                'category'       => 'chair',
                'base_price'     => 2950000,
                'images'         => ['/images/portfolio/1567538096630-e0c55bd6374c.jpg'],
            ],
            [
                'name_id'        => 'Kursi Bar Hitam Eames Style',
                'name_en'        => 'Black Eames-Style Bar Stool',
                'slug'           => 'kursi-bar-hitam-eames-style',
                'description_id' => 'Kursi bar dengan dudukan polypropylene hitam matte dan kaki kayu jati, sambungan cross metal. Footrest chrome untuk sandaran kaki.',
                'description_en' => 'Bar stool with a matte black polypropylene seat, teak legs, metal cross-bracing and a chrome footrest.',
                'category'       => 'chair',
                'base_price'     => 1750000,
                'images'         => ['/images/portfolio/1581539250439-c96689b516dd.jpg'],
            ],
            [
                'name_id'        => 'Kursi Dining Eames Hitam Solid',
                'name_en'        => 'Black Eames Dining Chair',
                'slug'           => 'kursi-dining-eames-hitam-solid',
                'description_id' => 'Kursi dining Eames-style dengan dudukan polypropylene hitam dan kaki kayu jati solid. Untuk meja makan modern, stackable.',
                'description_en' => 'Eames-style dining chair with a black polypropylene seat and solid teak legs. Stackable for easy storage.',
                'category'       => 'chair',
                'base_price'     => 950000,
                'images'         => ['/images/portfolio/1592078615290-033ee584e267.jpg'],
            ],
            [
                'name_id'        => 'Lemari Buku Built-in Dinding',
                'name_en'        => 'Built-in Wall Bookshelf',
                'slug'           => 'lemari-buku-built-in-dinding',
                'description_id' => 'Lemari buku built-in kayu jati dari lantai ke langit-langit, finishing natural satin. 5 kolom vertikal, adjustable shelves, termasuk braket tanam.',
                'description_en' => 'Floor-to-ceiling built-in teak bookcase with a satin natural finish. Five vertical columns with adjustable shelves and concealed mounting.',
                'category'       => 'cabinet',
                'base_price'     => 12500000,
                'images'         => ['/images/portfolio/1594620302200-9a762244a156.jpg'],
            ],
            [
                'name_id'        => 'Meja Makan Jati Solid 8 Seater',
                'name_en'        => 'Solid Teak 8-Seater Dining Table',
                'slug'           => 'meja-makan-jati-solid-8-seater',
                'description_id' => 'Meja makan panjang kayu jati solid, finishing natural satin, dudukan 8 orang. Sambungan mortise-tenon, kaki tapered modern.',
                'description_en' => 'Long solid teak dining table with a satin natural finish. Seats eight. Mortise-and-tenon joinery with modern tapered legs.',
                'category'       => 'table',
                'base_price'     => 11500000,
                'images'         => ['/images/portfolio/1604578762246-41134e37f9cc.jpg'],
            ],
            [
                'name_id'        => 'Meja Samping Kamar Minimalis',
                'name_en'        => 'Minimalist Bedside Table',
                'slug'           => 'meja-samping-kamar-minimalis',
                'description_id' => 'Nightstand kayu mahoni 1 laci dan rak terbuka, finishing natural matte. Kaki splay miring, hardware kuningan satin. Untuk kamar tidur utama.',
                'description_en' => 'Mahogany nightstand with one drawer and an open shelf, matte natural finish. Splayed legs with satin brass hardware.',
                'category'       => 'table',
                'base_price'     => 1750000,
                'images'         => ['/images/portfolio/1615874959474-d609969a20ed.jpg'],
            ],
            [
                'name_id'        => 'Kursi Santai Ruang Tamu Set',
                'name_en'        => 'Living Room Lounge Chair Set',
                'slug'           => 'kursi-santai-ruang-tamu-set',
                'description_id' => 'Set kursi santai dan sofa 2-seater untuk ruang tamu. Rangka kayu jati, kain linen mix, kaki tapered. Finishing natural satin.',
                'description_en' => 'Lounge chair and two-seater sofa set for the living room. Teak frame, linen-blend upholstery and tapered legs.',
                'category'       => 'chair',
                'base_price'     => 6500000,
                'images'         => ['/images/portfolio/1616486338812-3dadae4b4ace.jpg'],
            ],
            [
                'name_id'        => 'Kursi Empuk Scandi Living Room',
                'name_en'        => 'Scandi Living Room Lounge Chair',
                'slug'           => 'kursi-empuk-scandi-living-room',
                'description_id' => 'Kursi empuk single seater dengan gaya Skandinavia modern. Rangka kayu oak, kain boucle cream, dudukan busa rebound. Untuk sudut baca ruang keluarga.',
                'description_en' => 'Single-seater lounge chair in modern Scandinavian style. Oak frame, cream boucle upholstery and high-resilience foam.',
                'category'       => 'chair',
                'base_price'     => 3850000,
                'images'         => ['/images/portfolio/1631679706909-1844bbd07221.jpg'],
            ],
            [
                'name_id'        => 'Pintu Utama Jati Rustic X-Brace',
                'name_en'        => 'Rustic Teak X-Brace Front Door',
                'slug'           => 'pintu-utama-jati-rustic-x-brace',
                'description_id' => 'Pintu utama dobel panel kayu jati dengan rangka silang X, lapisan papan vertikal, dan engsel besi tempa. Finishing natural doff dengan aksen pelapukan alami. Untuk fasad rumah rustic-modern, tahan hujan dan panas.',
                'description_en' => 'Double teak front door with X-brace framing, vertical planks and forged-iron hinges. Matte natural finish with deliberate weathering. Built for rustic-modern facades and outdoor exposure.',
                'category'       => 'door',
                'base_price'     => 14500000,
                'images'         => ['/images/portfolio/door-pintu-rustic-jati-x-brace.jpg'],
            ],
            [
                'name_id'        => 'Pintu Klasik Ukir Double dengan Rosette',
                'name_en'        => 'Classical Carved Double Door with Rosette',
                'slug'           => 'pintu-klasik-ukir-double-rosette',
                'description_id' => 'Pintu dobel kayu jati dengan ukiran klasik pada panel atas dan bawah, bingkai batu marmer, dan handle kuningan. Finishing natural satin. Cocok untuk foyer rumah mewah, villa, atau bangunan heritage.',
                'description_en' => 'Teak double door with classical carvings on the upper and lower panels, marble frame and brass handles. Satin natural finish. Ideal for upscale foyers, villas or heritage buildings.',
                'category'       => 'door',
                'base_price'     => 22500000,
                'images'         => ['/images/portfolio/door-pintu-klasik-ornate-double.jpg'],
            ],
            [
                'name_id'        => 'Pintu Gebyok Ukir Geometri Jepara',
                'name_en'        => 'Jepara Geometric Carved Door',
                'slug'           => 'pintu-gebyok-ukir-geometri-jepara',
                'description_id' => 'Pintu gebyok dobel dengan ukiran geometri khas Jepara, kisi-kisi simetris, dan knop kuningan. Finishing natural satin. Untuk ruang tengah rumah Jawa, gazebo, atau pintu masuk yang butuh statement.',
                'description_en' => 'Jepara-style gebyok double door with symmetric geometric carvings and brass knobs. Satin natural finish. For Javanese main halls, gazebos or statement entryways.',
                'category'       => 'door',
                'base_price'     => 18500000,
                'images'         => ['/images/portfolio/door-pintu-ukir-geometri-jepara.jpg'],
            ],
            [
                'name_id'        => 'Pintu Panel Solid Handle Kuningan',
                'name_en'        => 'Solid Panel Door with Brass Hardware',
                'slug'           => 'pintu-panel-solid-handle-kuningan',
                'description_id' => 'Close-up pintu panel kayu solid dengan ukiran relief di empat sudut dan handle kuningan satin. Finishing natural satin yang menonjolkan grain. Untuk pintu kamar, pintu ruang kerja, atau ruang privasi.',
                'description_en' => 'Close-up of a solid wood panel door with relief carvings in all four corners and a satin brass handle. Natural finish that highlights the wood grain. For bedroom doors, study doors or private rooms.',
                'category'       => 'door',
                'base_price'     => 5500000,
                'images'         => ['/images/portfolio/door-pintu-detail-ornamen-brass.jpg'],
            ],
        ];

        foreach ($products as $p) {
            Product::updateOrCreate(
                ['slug' => $p['slug']],
                array_merge($p, [
                    'material_prices'  => [
                        'teak'     => 1500000,
                        'mahogany' => 1000000,
                    ],
                    'finishing_prices' => [
                        'natural'  => 200000,
                        'duco'     => 350000,
                        'melamine' => 500000,
                    ],
                    'labor_cost' => $p['category'] === 'cabinet' ? 500000 : 300000,
                ])
            );
        }

        $this->command?->info('Seeded ' . count($products) . ' portfolio products.');
    }
}
