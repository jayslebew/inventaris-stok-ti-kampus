<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('kode_barang', 40)->unique();
            $table->string('nama_barang', 150);
            $table->enum('kategori', ['Server', 'Jaringan', 'Komputer', 'Komponen', 'Periferal', 'Daya/UPS'])->default('Jaringan');
            $table->string('merk_tipe', 120);
            $table->foreignId('supplier_id')->constrained('suppliers')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('satuan', 30)->default('Unit');
            $table->unsignedInteger('stok')->default(0);
            $table->unsignedInteger('stok_minimum')->default(3);
            $table->unsignedBigInteger('harga_satuan')->default(0);
            $table->string('lokasi_rak', 100)->default('Gudang Lab TKITI');
            $table->text('spesifikasi')->nullable();
            $table->timestamps();

            $table->index('kategori');
            $table->index('stok');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
