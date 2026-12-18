<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    public const KATEGORI_LIST = [
        'Server',
        'Jaringan',
        'Komputer',
        'Komponen',
        'Periferal',
        'Daya/UPS',
    ];

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'kategori',
        'merk_tipe',
        'supplier_id',
        'satuan',
        'stok',
        'stok_minimum',
        'harga_satuan',
        'lokasi_rak',
        'spesifikasi',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function stockTransactions(): HasMany
    {
        return $this->hasMany(StockTransaction::class);
    }

    public function stockStatus(): string
    {
        if ($this->stok <= 0) {
            return 'Habis';
        }
        if ($this->stok <= $this->stok_minimum) {
            return 'Menipis';
        }
        return 'Aman';
    }

    public function stockBadgeClass(): string
    {
        return match ($this->stockStatus()) {
            'Habis' => 'badge-danger',
            'Menipis' => 'badge-warning',
            default => 'badge-success',
        };
    }
}
