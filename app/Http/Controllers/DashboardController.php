<?php

namespace App\Http\Controllers;

use App\Models\Menu;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'total'       => Menu::count(),
            'rataHarga'   => (int) round(Menu::avg('harga') ?? 0),
            'pedasCount'  => Menu::whereIn('level_pedas', ['Pedas', 'Sangat Pedas'])->count(),
            'perKategori' => Menu::selectRaw('kategori, COUNT(*) as jumlah')->groupBy('kategori')->pluck('jumlah', 'kategori'),
            'terbaru'     => Menu::orderByDesc('id_menu')->limit(5)->get(),
        ]);
    }
}
