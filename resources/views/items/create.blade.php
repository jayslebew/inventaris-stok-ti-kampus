@extends('layouts.app')

@section('title', 'Tambah Barang Infrastruktur TI')

@section('content')
<div class="page-header">
    <div>
        <h1>Tambah Barang Infrastruktur TI</h1>
        <p>Tambahkan item perangkat keras atau komponen baru ke katalog stok kampus.</p>
    </div>
    <a href="{{ route('items.index') }}" class="btn btn-secondary">&larr; Kembali</a>
</div>

<div class="card" style="max-width:880px;">
    <div class="card-header">
        <h2 class="card-title">Formulir Barang Baru</h2>
    </div>
    <div class="card-body">
        @if ($suppliers->isEmpty())
            <div class="alert alert-warning">
                Belum ada supplier terdaftar. Silakan <a href="{{ route('suppliers.create') }}">tambahkan supplier terlebih dahulu</a>.
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul style="margin:0;padding-left:18px;">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('items.store') }}">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="kode_barang">Kode Barang <span class="req">*</span></label>
                    <input type="text" id="kode_barang" name="kode_barang" class="form-control" value="{{ old('kode_barang') }}" placeholder="Contoh: BRG-NET-004" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="nama_barang">Nama Barang <span class="req">*</span></label>
                    <input type="text" id="nama_barang" name="nama_barang" class="form-control" value="{{ old('nama_barang') }}" placeholder="Contoh: SFP+ Transceiver 10G" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="kategori">Kategori <span class="req">*</span></label>
                    <select id="kategori" name="kategori" class="form-select" required>
                        @foreach ($kategoriList as $kat)
                            <option value="{{ $kat }}" {{ old('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="merk_tipe">Merk &amp; Tipe <span class="req">*</span></label>
                    <input type="text" id="merk_tipe" name="merk_tipe" class="form-control" value="{{ old('merk_tipe') }}" placeholder="Contoh: MikroTik S+85DLC03D" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="supplier_id">Supplier Utama <span class="req">*</span></label>
                    <select id="supplier_id" name="supplier_id" class="form-select" required>
                        <option value="">-- Pilih Supplier --</option>
                        @foreach ($suppliers as $sup)
                            <option value="{{ $sup->id }}" {{ (string) old('supplier_id') === (string) $sup->id ? 'selected' : '' }}>
                                {{ $sup->kode_supplier }} — {{ $sup->nama_supplier }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="satuan">Satuan <span class="req">*</span></label>
                    <input type="text" id="satuan" name="satuan" class="form-control" value="{{ old('satuan', 'Unit') }}" placeholder="Unit / Pcs / Roll / Box" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="stok">Stok Awal <span class="req">*</span></label>
                    <input type="number" id="stok" name="stok" class="form-control" min="0" value="{{ old('stok', 0) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="stok_minimum">Batas Stok Minimum <span class="req">*</span></label>
                    <input type="number" id="stok_minimum" name="stok_minimum" class="form-control" min="0" value="{{ old('stok_minimum', 2) }}" required>
                    <div class="form-hint">Peringatan stok menipis muncul jika stok &le; nilai ini.</div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="harga_satuan">Estimasi Harga Satuan (Rp) <span class="req">*</span></label>
                    <input type="number" id="harga_satuan" name="harga_satuan" class="form-control" min="0" value="{{ old('harga_satuan', 0) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="lokasi_rak">Lokasi Gudang / Rak <span class="req">*</span></label>
                    <input type="text" id="lokasi_rak" name="lokasi_rak" class="form-control" value="{{ old('lokasi_rak', 'Gudang Lab TKITI') }}" required>
                </div>
                <div class="form-group full">
                    <label class="form-label" for="spesifikasi">Spesifikasi Teknis</label>
                    <textarea id="spesifikasi" name="spesifikasi" class="form-control" placeholder="Detail port, kapasitas, kompatibilitas, garansi...">{{ old('spesifikasi') }}</textarea>
                </div>
            </div>

            <div class="form-footer">
                <button type="submit" class="btn btn-primary" {{ $suppliers->isEmpty() ? 'disabled' : '' }}>Simpan Barang</button>
                <a href="{{ route('items.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
