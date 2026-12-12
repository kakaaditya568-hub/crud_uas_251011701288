<?php

namespace App\Http\Controllers;

use App\Models\Menu;

class HomeController extends Controller
{
    public function index()
    {
        $menus = Menu::orderBy('kategori')->orderBy('nama_menu')->get();

        return view('public.home', [
            'menus'     => $menus,
            'kategori'  => Menu::KATEGORI,
            'levels'    => Menu::LEVEL_PEDAS,
            'total'     => $menus->count(),
        ]);
    }
}
