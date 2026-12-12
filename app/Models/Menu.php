<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $table = 'menus';
    protected $primaryKey = 'id_menu';

    protected $fillable = [
        'gambar', 'nama_menu', 'kategori', 'harga', 'deskripsi', 'level_pedas',
    ];

    public const KATEGORI = ['Makanan Utama', 'Appetizer', 'Dessert', 'Minuman', 'Snack'];
    public const LEVEL_PEDAS = ['Tidak Pedas', 'Sedang', 'Pedas', 'Sangat Pedas'];

    /** Contoh: MN-001 */
    public function getKodeMenuAttribute(): string
    {
        return 'MN-' . str_pad($this->id_menu, 3, '0', STR_PAD_LEFT);
    }

    public function getHargaRupiahAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    public function getGambarUrlAttribute(): string
    {
        return $this->gambar
            ? asset('storage/' . $this->gambar)
            : asset('images/no-image.svg');
    }

    /** Angka 0-3 sesuai urutan level pedas (untuk ikon cabai). */
    public function getLevelIndexAttribute(): int
    {
        $i = array_search($this->level_pedas, self::LEVEL_PEDAS, true);
        return $i === false ? 0 : $i;
    }

    /** Gambar dalam bentuk base64 agar bisa tampil di PDF (dompdf tidak mendukung webp). */
    public function getGambarBase64Attribute(): ?string
    {
        if (!$this->gambar) {
            return null;
        }
        $path = storage_path('app/public/' . $this->gambar);
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if (!is_file($path) || !in_array($ext, ['jpg', 'jpeg', 'png'], true)) {
            return null;
        }
        $mime = $ext === 'png' ? 'image/png' : 'image/jpeg';
        return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($path));
    }
}
