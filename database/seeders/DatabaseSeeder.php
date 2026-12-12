<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            ['name' => 'Administrator', 'password' => 'password']
        );

        $data = [
            ['Ayam Geprek Sambal Matah', 'Makanan Utama', 28000, 'Ayam crispy digeprek dengan sambal matah segar khas Bali, disajikan bersama nasi hangat dan lalapan.', 'Pedas'],
            ['Nasi Goreng Kampung', 'Makanan Utama', 25000, 'Nasi goreng bumbu rempah dengan telur mata sapi, ayam suwir, dan kerupuk.', 'Sedang'],
            ['Rendang Sapi', 'Makanan Utama', 38000, 'Daging sapi empuk dimasak perlahan dalam santan dan bumbu Minang selama berjam-jam.', 'Pedas'],
            ['Mie Iblis Level 5', 'Makanan Utama', 24000, 'Mie kuah dengan cabai rawit, bawang goreng, dan topping bakso. Untuk penantang sejati.', 'Sangat Pedas'],
            ['Tahu Crispy Cabai Garam', 'Appetizer', 15000, 'Tahu goreng renyah dilumuri bumbu cabai garam dan daun jeruk.', 'Sedang'],
            ['Lumpia Semarang', 'Appetizer', 16000, 'Lumpia isi rebung dan ayam, digoreng garing, dengan saus kental manis gurih.', 'Tidak Pedas'],
            ['Pisang Goreng Keju Cokelat', 'Dessert', 14000, 'Pisang kepok goreng hangat dengan taburan keju parut dan lelehan cokelat.', 'Tidak Pedas'],
            ['Es Cendol Durian', 'Dessert', 20000, 'Cendol pandan, santan, gula aren, dan daging durian asli.', 'Tidak Pedas'],
            ['Es Teh Serai Jahe', 'Minuman', 9000, 'Teh dingin beraroma serai dan jahe, menyegarkan sekaligus menghangatkan.', 'Tidak Pedas'],
            ['Kentang Goreng Bumbu Balado', 'Snack', 13000, 'Kentang goreng renyah dengan bumbu balado manis pedas.', 'Pedas'],
        ];

        foreach ($data as [$nama, $kat, $harga, $desk, $level]) {
            Menu::firstOrCreate(['nama_menu' => $nama], [
                'kategori' => $kat, 'harga' => $harga, 'deskripsi' => $desk, 'level_pedas' => $level,
            ]);
        }
    }
}
