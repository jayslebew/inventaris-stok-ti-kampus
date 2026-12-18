<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    protected $fillable = [
        'kode_supplier',
        'nama_supplier',
        'kontak_person',
        'telepon',
        'email',
        'kategori_produk',
        'alamat',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }

    public function whatsappUrl(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->telepon);
        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }

        $text = rawurlencode("Halo {$this->nama_supplier}, saya dari Laboratorium TKITI ingin menanyakan terkait pengadaan infrastruktur TI.");

        return "https://wa.me/{$digits}?text={$text}";
    }
}
