@extends('layouts.app')

@section('title', 'Edit Supplier TI')

@section('content')
<div class="page-header">
    <div>
        <h1>Edit Supplier: {{ $supplier->kode_supplier }}</h1>
        <p>Perbarui informasi kontak dan pasokan vendor {{ $supplier->nama_supplier }}.</p>
    </div>
    <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">&larr; Kembali</a>
</div>

<div class="card" style="max-width:820px;">
    <div class="card-header">
        <h2 class="card-title">Edit Data Supplier</h2>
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

        <form method="POST" action="{{ route('suppliers.update', $supplier) }}">
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="kode_supplier">Kode Supplier <span class="req">*</span></label>
                    <input type="text" id="kode_supplier" name="kode_supplier" class="form-control" value="{{ old('kode_supplier', $supplier->kode_supplier) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="nama_supplier">Nama Perusahaan / Vendor <span class="req">*</span></label>
                    <input type="text" id="nama_supplier" name="nama_supplier" class="form-control" value="{{ old('nama_supplier', $supplier->nama_supplier) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="kontak_person">Kontak Person (PIC)</label>
                    <input type="text" id="kontak_person" name="kontak_person" class="form-control" value="{{ old('kontak_person', $supplier->kontak_person) }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="telepon">No. Telepon / WhatsApp <span class="req">*</span></label>
                    <input type="text" id="telepon" name="telepon" class="form-control" value="{{ old('telepon', $supplier->telepon) }}" placeholder="Contoh: 0812-3456-7890" required>
                    <div class="form-hint">Wajib diisi agar supplier dapat dihubungi langsung melalui WhatsApp.</div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="email">Email Vendor</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $supplier->email) }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="kategori_produk">Kategori Pasokan Utama <span class="req">*</span></label>
                    <input type="text" id="kategori_produk" name="kategori_produk" class="form-control" value="{{ old('kategori_produk', $supplier->kategori_produk) }}" required>
                </div>
                <div class="form-group full">
                    <label class="form-label" for="alamat">Alamat Lengkap</label>
                    <textarea id="alamat" name="alamat" class="form-control">{{ old('alamat', $supplier->alamat) }}</textarea>
                </div>
            </div>

            <div class="form-footer">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
