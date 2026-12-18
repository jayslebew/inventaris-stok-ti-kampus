@extends('layouts.app')

@section('title', 'Tambah Supplier TI')

@section('content')
<div class="page-header">
    <div>
        <h1>Tambah Supplier / Vendor TI</h1>
        <p>Registrasikan vendor rekanan pengadaan infrastruktur TI kampus.</p>
    </div>
    <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">&larr; Kembali</a>
</div>

<div class="card" style="max-width:820px;">
    <div class="card-header">
        <h2 class="card-title">Formulir Supplier Baru</h2>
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

        <form method="POST" action="{{ route('suppliers.store') }}">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="kode_supplier">Kode Supplier <span class="req">*</span></label>
                    <input type="text" id="kode_supplier" name="kode_supplier" class="form-control" value="{{ old('kode_supplier') }}" placeholder="Contoh: SUP-TI-005" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="nama_supplier">Nama Perusahaan / Vendor <span class="req">*</span></label>
                    <input type="text" id="nama_supplier" name="nama_supplier" class="form-control" value="{{ old('nama_supplier') }}" placeholder="Contoh: PT Teknologi Kampus Mandiri" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="kontak_person">Kontak Person (PIC)</label>
                    <input type="text" id="kontak_person" name="kontak_person" class="form-control" value="{{ old('kontak_person') }}" placeholder="Nama sales / PIC teknis">
                </div>
                <div class="form-group">
                    <label class="form-label" for="telepon">No. Telepon / WhatsApp <span class="req">*</span></label>
                    <input type="text" id="telepon" name="telepon" class="form-control" value="{{ old('telepon') }}" placeholder="Contoh: 0812-3456-7890" required>
                    <div class="form-hint">Wajib diisi agar supplier dapat dihubungi langsung melalui WhatsApp.</div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="email">Email Vendor</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="sales@vendor.co.id">
                </div>
                <div class="form-group">
                    <label class="form-label" for="kategori_produk">Kategori Pasokan Utama <span class="req">*</span></label>
                    <input type="text" id="kategori_produk" name="kategori_produk" class="form-control" value="{{ old('kategori_produk', 'Infrastruktur TI') }}" placeholder="Misal: Perangkat Jaringan & Server" required>
                </div>
                <div class="form-group full">
                    <label class="form-label" for="alamat">Alamat Lengkap</label>
                    <textarea id="alamat" name="alamat" class="form-control" placeholder="Alamat kantor / gudang supplier">{{ old('alamat') }}</textarea>
                </div>
            </div>

            <div class="form-footer">
                <button type="submit" class="btn btn-primary">Simpan Supplier</button>
                <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
