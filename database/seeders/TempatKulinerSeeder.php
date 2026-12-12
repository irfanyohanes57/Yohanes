<?php

namespace Database\Seeders;

use App\Models\TempatKuliner;
use Illuminate\Database\Seeder;

class TempatKulinerSeeder extends Seeder
{
    public function run(): void
    {
        if (TempatKuliner::count() > 0) {
            return;
        }

        $data = [
            ['Sate Taichan Bang Jaya', 'Jl. Raya Pamulang No. 12, Pamulang, Tangerang Selatan', 'Sate', 'Setiap hari, 16.00 – 23.00 WIB', 'images/seed/sate.svg',
             'Sate taichan tanpa bumbu kacang dengan sambal pedas level bertingkat. Lontong dan es jeruk jadi teman makan yang pas.'],
            ['Soto Betawi Haji Mansur', 'Jl. Ciputat Raya No. 45, Ciputat, Tangerang Selatan', 'Soto', 'Senin – Sabtu, 07.00 – 15.00 WIB', 'images/seed/soto.svg',
             'Soto Betawi berkuah santan gurih dengan potongan daging dan jeroan. Ramai saat jam makan siang.'],
            ['Kopi Tiam Serpong', 'Jl. Raya Serpong Blok B No. 7, Serpong, Tangerang Selatan', 'Kopi & Roti', 'Setiap hari, 08.00 – 22.00 WIB', 'images/seed/kopi.svg',
             'Kopi hitam ala tiam, roti bakar srikaya, dan telur setengah matang. Tempat santai untuk mengerjakan tugas.'],
            ['Bakso Urat Pak Eko', 'Jl. Pondok Cabe Raya No. 21, Pamulang, Tangerang Selatan', 'Bakso', 'Setiap hari, 10.00 – 21.00 WIB', 'images/seed/bakso.svg',
             'Bakso urat besar dengan kuah kaldu sapi bening, tersedia bakso isi telur dan mie kuning.'],
            ['Nasi Uduk Bu Ratna', 'Jl. Puspitek Raya No. 3, Setu, Tangerang Selatan', 'Nasi', 'Setiap hari, 05.30 – 11.00 WIB', 'images/seed/nasi.svg',
             'Nasi uduk wangi dengan ayam goreng, tempe orek, bihun, dan sambal kacang. Favorit untuk sarapan.'],
            ['Warung Seafood Bintaro', 'Jl. Bintaro Utama Sektor 3, Pondok Aren, Tangerang Selatan', 'Seafood', 'Setiap hari, 17.00 – 24.00 WIB', 'images/seed/seafood.svg',
             'Cumi, kerang, dan udang bakar dengan pilihan saus tiram, asam manis, atau padang.'],
            ['Mie Ayam Jamur Pamulang', 'Jl. Siliwangi No. 88, Pamulang, Tangerang Selatan', 'Mie', 'Setiap hari, 09.00 – 20.00 WIB', 'images/seed/mie.svg',
             'Mie ayam dengan topping jamur dan ayam kecap, pangsit goreng renyah, dan kuah bisa dipisah.'],
            ['Ketoprak Kang Ujang', 'Jl. Dewi Sartika No. 19, Ciputat, Tangerang Selatan', 'Jajanan', 'Senin – Sabtu, 10.00 – 18.00 WIB', 'images/seed/ketoprak.svg',
             'Ketoprak dengan bumbu kacang kental, tahu, bihun, dan kerupuk. Porsi bisa disesuaikan.'],
        ];

        foreach ($data as [$nama, $alamat, $jenis, $jam, $gambar, $deskripsi]) {
            TempatKuliner::create([
                'nama_tempat' => $nama,
                'alamat' => $alamat,
                'jenis_makanan' => $jenis,
                'jam_operasional' => $jam,
                'gambar' => $gambar,
                'deskripsi' => $deskripsi,
            ]);
        }
    }
}
