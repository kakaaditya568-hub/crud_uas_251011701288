<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::orderByDesc('id_menu')->get();
        return view('admin.menu.index', compact('menus'));
    }

    public function create()
    {
        return view('admin.menu.create', $this->formData());
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());

        $data['gambar'] = $request->file('gambar')->store('menu', 'public');
        Menu::create($data);

        return redirect()->route('menu.index')->with('success', 'Menu baru berhasil ditambahkan.');
    }

    public function show(Menu $menu)
    {
        return view('admin.menu.show', compact('menu'));
    }

    public function edit(Menu $menu)
    {
        return view('admin.menu.edit', $this->formData() + ['menu' => $menu]);
    }

    public function update(Request $request, Menu $menu)
    {
        $data = $request->validate($this->rules(true), $this->messages());

        if ($request->hasFile('gambar')) {
            if ($menu->gambar) {
                Storage::disk('public')->delete($menu->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('menu', 'public');
        } else {
            unset($data['gambar']);
        }

        $menu->update($data);

        return redirect()->route('menu.index')->with('success', 'Menu "' . $menu->nama_menu . '" berhasil diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        if ($menu->gambar) {
            Storage::disk('public')->delete($menu->gambar);
        }
        $nama = $menu->nama_menu;
        $menu->delete();

        return redirect()->route('menu.index')->with('success', 'Menu "' . $nama . '" berhasil dihapus.');
    }

    public function exportPdf()
    {
        $menus = Menu::orderBy('id_menu')->get();

        $pdf = Pdf::loadView('admin.menu.pdf', [
            'menus'   => $menus,
            'tanggal' => now()->format('d-m-Y H:i'),
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-menu-restoran.pdf');
    }

    private function formData(): array
    {
        return ['kategori' => Menu::KATEGORI, 'levels' => Menu::LEVEL_PEDAS];
    }

    private function rules(bool $update = false): array
    {
        return [
            'nama_menu'   => 'required|string|max:100',
            'kategori'    => ['required', Rule::in(Menu::KATEGORI)],
            'harga'       => 'required|integer|min:0|max:10000000',
            'deskripsi'   => 'required|string|max:1000',
            'level_pedas' => ['required', Rule::in(Menu::LEVEL_PEDAS)],
            'gambar'      => [$update ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    private function messages(): array
    {
        return [
            'nama_menu.required'   => 'Nama menu wajib diisi.',
            'nama_menu.max'        => 'Nama menu maksimal 100 karakter.',
            'kategori.required'    => 'Kategori wajib dipilih.',
            'kategori.in'          => 'Kategori yang dipilih tidak valid.',
            'harga.required'       => 'Harga wajib diisi.',
            'harga.integer'        => 'Harga harus berupa angka bulat tanpa titik/koma.',
            'harga.min'            => 'Harga tidak boleh negatif.',
            'harga.max'            => 'Harga maksimal Rp 10.000.000.',
            'deskripsi.required'   => 'Deskripsi wajib diisi.',
            'deskripsi.max'        => 'Deskripsi maksimal 1000 karakter.',
            'level_pedas.required' => 'Level pedas wajib dipilih.',
            'level_pedas.in'       => 'Level pedas yang dipilih tidak valid.',
            'gambar.required'      => 'Gambar menu wajib diunggah.',
            'gambar.image'         => 'File harus berupa gambar.',
            'gambar.mimes'         => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max'           => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
