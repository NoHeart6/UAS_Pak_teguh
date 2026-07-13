<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            [
                'customer_name' => 'Andini Pratiwi',
                'content'       => 'Pesan lemari built-in untuk ruang kerja di rumah. Dari awal diskusi sampai pemasangan, komunikasinya jelas dan detailnya rapi. Update foto perkembangan tiap minggu bikin saya tenang, karena bisa lihat sendiri hasilnya. Hasilnya presisi, finishingnya halus, dan pas di dinding tanpa cela.',
                'rating'        => 5,
                'photo_url'     => null,
                'product_name'  => 'Lemari Buku Built-in Dinding',
                'is_published'  => true,
            ],
            [
                'customer_name' => 'Budi Santoso',
                'content'       => 'Meja makan jati solid pesanan saya datang tanpa goresan, packing-nya juga sangat aman. Yang saya suka, semuanya transparan dari awal: dimensi, material, finishing, sampai ongkir ke Surabaya. Tidak ada biaya misterius di tengah jalan. Worth it kualitasnya.',
                'rating'        => 5,
                'photo_url'     => null,
                'product_name'  => 'Meja Makan Jati Solid 8 Seater',
                'is_published'  => true,
            ],
            [
                'customer_name' => 'Citra Maharani',
                'content'       => 'Awalnya ragu pesan furnitur custom secara online tanpa lihat langsung. Tapi setelah dapat update foto tiap tahap dan kualitas sample finishingnya, saya jadi percaya. Kursinya kokoh, kainnya tidak gampang kusut, dan cushion-nya masih nyaman setelah 6 bulan dipakai.',
                'rating'        => 4,
                'photo_url'     => null,
                'product_name'  => 'Kursi Lounge Set 4 Pieces',
                'is_published'  => true,
            ],
            [
                'customer_name' => 'Dimas Wibowo',
                'content'       => 'Konfigurator di web-nya membantu banget. Saya bisa hitung estimasi harga sebelum commit, dan angkanya cocok dengan invoice final. Sofa velvet hijaunya juga cepat sampai ke Bandung, hanya butuh dua minggu produksi. Tim workshop-nya responsif kalau saya tanya progress.',
                'rating'        => 5,
                'photo_url'     => null,
                'product_name'  => 'Sofa Velvet Hijau Emerald 3 Seater',
                'is_published'  => true,
            ],
            [
                'customer_name' => 'Erika Salsabila',
                'content'       => 'Sideboard marmer untuk foyer rumah baru. Jahitannya rapi, lacinya lancar, dan top marmer-nya benar-benar asli, bukan laminasi. Saya suka pendekatan Mebel Maaff yang diskusi dulu sebelum produksi, jadi tidak ada kejutan soal bentuk akhir.',
                'rating'        => 5,
                'photo_url'     => null,
                'product_name'  => 'Lemari Sideboard Mahoni Marmer',
                'is_published'  => true,
            ],
            [
                'customer_name' => 'Fajar Nugroho',
                'content'       => 'Pesan coffee table dan satu set kursi dining sekaligus. Prosesnya dua bulan, tapi worth karena kualitasnya konsisten. Cuma perlu sabar karena bukan barang ready stock, semuanya dibuat setelah order. Untuk yang butuh cepat mungkin perlu dipertimbangkan, tapi kalau mau hasil custom yang serius, recommended.',
                'rating'        => 4,
                'photo_url'     => null,
                'product_name'  => 'Meja Tamu Coffee Table Jati Solid',
                'is_published'  => true,
            ],
        ];

        foreach ($testimonials as $t) {
            Testimonial::updateOrCreate(
                [
                    'customer_name' => $t['customer_name'],
                    'product_name'  => $t['product_name'],
                ],
                $t
            );
        }

        $this->command?->info('Seeded ' . count($testimonials) . ' testimonials.');
    }
}
