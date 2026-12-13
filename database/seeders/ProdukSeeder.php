<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $produks = [
            [
                'id_produk'   => 'UMKM-0001',
                'gambar'      => 'singkong_balado.jpg',
                'nama_produk' => 'Keripik Singkong Balado',
                'kategori'    => 'Camilan',
                'harga'       => 15000,
                'deskripsi'   => 'Keripik singkong renyah dengan bumbu balado pedas manis, dibuat dari singkong pilihan.',
            ],
            [
                'id_produk'   => 'UMKM-0002',
                'gambar'      => 'pisang_coklat.jpg',
                'nama_produk' => 'Keripik Pisang Coklat',
                'kategori'    => 'Camilan',
                'harga'       => 18000,
                'deskripsi'   => 'Keripik pisang tipis dengan lapisan coklat leleh, cocok untuk teman santai.',
            ],
            [
                'id_produk'   => 'UMKM-0003',
                'gambar'      => 'brownies_kukus.jpg',
                'nama_produk' => 'Brownies Kukus',
                'kategori'    => 'Kue',
                'harga'       => 25000,
                'deskripsi'   => 'Brownies kukus lembut dengan rasa coklat pekat, tanpa pengawet.',
            ],
            [
                'id_produk'   => 'UMKM-0004',
                'gambar'      => 'kue_lapis_legit.jpg',
                'nama_produk' => 'Kue Lapis Legit',
                'kategori'    => 'Kue',
                'harga'       => 45000,
                'deskripsi'   => 'Lapis legit berlapis-lapis dengan aroma rempah dan mentega yang harum.',
            ],
            [
                'id_produk'   => 'UMKM-0005',
                'gambar'      => 'sambal_bawang_botol.jpg',
                'nama_produk' => 'Sambal Bawang Botol',
                'kategori'    => 'Makanan',
                'harga'       => 20000,
                'deskripsi'   => 'Sambal bawang homemade dalam kemasan botol, tahan hingga 2 minggu.',
            ],
            [
                'id_produk'   => 'UMKM-0006',
                'gambar'      => 'nasi_kuning_box.jpg',
                'nama_produk' => 'Nasi Kuning Box',
                'kategori'    => 'Makanan',
                'harga'       => 17000,
                'deskripsi'   => 'Nasi kuning lengkap dengan ayam suwir, telur, orek tempe, dan sambal.',
            ],
            [
                'id_produk'   => 'UMKM-0007',
                'gambar'      => 'es_teh_jumbo.jpg',
                'nama_produk' => 'Es Teh Jumbo',
                'kategori'    => 'Minuman',
                'harga'       => 8000,
                'deskripsi'   => 'Es teh manis ukuran jumbo, segar dan cocok diminum kapan saja.',
            ],
            [
                'id_produk'   => 'UMKM-0008',
                'gambar'      => 'es_kopi_susu_gula_aren.jpg',
                'nama_produk' => 'Kopi Susu Gula Aren',
                'kategori'    => 'Minuman',
                'harga'       => 15000,
                'deskripsi'   => 'Kopi susu dengan gula aren asli, rasa manis yang pas dan tidak berlebihan.',
            ],
        ];

        foreach ($produks as $produk) {
            Produk::create($produk);
        }
    }
}
