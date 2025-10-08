<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'nama_product' => 'Dimsum',
                'kategori'     => 'makanan',
                'deskripsi'    => 'Dimsum kukus isi ayam dan udang.',
                'stok'         => 50,
                'harga'        => 15000.00,
                'gambar'       => 'dimsum.jpg',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'nama_product' => 'Spageti',
                'kategori'     => 'makanan',
                'deskripsi'    => 'Spageti saus bolognaise.',
                'stok'         => 30,
                'harga'        => 20000.00,
                'gambar'       => 'spageti.jpg',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'nama_product' => 'Odeng',
                'kategori'     => 'makanan',
                'deskripsi'    => 'Odeng ala Korea, kuah hangat.',
                'stok'         => 40,
                'harga'        => 12000.00,
                'gambar'       => 'odeng.jpg',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'nama_product' => 'Donat',
                'kategori'     => 'snack',
                'deskripsi'    => 'Donat tabur gula halus.',
                'stok'         => 60,
                'harga'        => 8000.00,
                'gambar'       => 'donat.jpg',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'nama_product' => 'pop Ice',
                'kategori'     => 'minuman',
                'deskripsi'    => 'Minuman Pop Ice berbagai rasa.',
                'stok'         => 70,
                'harga'        => 5000.00,
                'gambar'       => 'popice.jpg',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'nama_product' => 'Es Teh',
                'kategori'     => 'minuman',
                'deskripsi'    => 'Es teh manis segar.',
                'stok'         => 100,
                'harga'        => 4000.00,
                'gambar'       => 'esteh.jpg',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
        ]);
    }
}
