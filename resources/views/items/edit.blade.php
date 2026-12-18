@extends('layouts.app')

@section('title', 'Edit Barang Infrastruktur TI')

@section('content')
<div class="page-header">
    <div>
        <h1>Edit Barang: {{ $item->kode_barang }}</h1>
        <p>Perbarui spesifikasi, supplier, harga satuan, atau stok minimum {{ $item->nama_barang }}.</p>
    </div>
    <a href="{{ route('items.index') }}" class="btn btn-secondary">&larr; Kembali</a>
</div>

<div class="card" style="max-width:880px;">
    <div class="card-header">
        <h2 class="card-title">Edit Data Barang</h2>
    </div>
    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul style="margin:0;padding-left:18px;">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('items.update', $item) }}">
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="kode_barang">Kode Barang <span class="req">*</span></label>
                    <input type="text" id="kode_barang" name="kode_barang" class="form-control" value="{{ old('kode_barang', $item->kode_barang) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="nama_barang">Nama Barang <span class="req">*</span></label>
                    <input type="text" id="nama_barang" name="nama_barang" class="form-control" value="{{ old('nama_barang', $item->nama_barang) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="kategori">Kategori <span class="req">*</span></label>
                    <select id="kategori" name="kategori" class="form-select" required>
                        @foreach ($kategoriList as $kat)
                            <option value="{{ $kat }}" {{ old('kategori', $item->kategori) === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="merk_tipe">Merk &amp; Tipe <span class="req">*</span></label>
                    <input type="text" id="merk_tipe" name="merk_tipe" class="form-control" value="{{ old('merk_tipe', $item->merk_tipe) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="supplier_id">Supplier Utama <span class="req">*</span></label>
                    <select id="supplier_id" name="supplier_id" class="form-select" required>
                        @foreach ($suppliers as $sup)
                            <option value="{{ $sup->id }}" {{ (string) old('supplier_id', $item->supplier_id) === (string) $sup->id ? 'selected' : '' }}>
                                {{ $sup->kode_supplier }} — {{ $sup->nama_supplier }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="satuan">Satuan <span class="req">*</span></label>
                    <input type="text" id="satuan" name="satuan" class="form-control" value="{{ old('satuan', $item->satuan) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="stok">Stok Saat Ini <span class="req">*</span></label>
                    <input type="number" id="stok" name="stok" class="form-control" min="0" value="{{ old('stok', $item->stok) }}" required>
                    <div class="form-hint">Untuk audit mutasi yang rapi, disarankan mengubah stok lewat Modul 3 (Transaksi).</div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="stok_minimum">Batas Stok Minimum <span class="req">*</span></label>
                    <input type="number" id="stok_minimum" name="stok_minimum" class="form-control" min="0" value="{{ old('stok_minimum', $item->stok_minimum) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="harga_satuan">Estimasi Harga Satuan (Rp) <span class="req">*</span></label>
                    <input type="number" id="harga_satuan" name="harga_satuan" class="form-control" min="0" value="{{ old('harga_satuan', $item->harga_satuan) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="lokasi_rak">Lokasi Gudang / Rak <span class="req">*</span></label>
                    <input type="text" id="lokasi_rak" name="lokasi_rak" class="form-control" value="{{ old('lokasi_rak', $item->lokasi_rak) }}" required>
                </div>
                <div class="form-group full">
                    <label class="form-label" for="spesifikasi">Spesifikasi Teknis</label>
                    <textarea id="spesifikasi" name="spesifikasi" class="form-control">{{ old('spesifikasi', $item->spesifikasi) }}</textarea>
                </div>
            </div>

            <div class="form-footer">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('items.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
