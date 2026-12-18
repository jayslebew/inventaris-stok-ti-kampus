@extends('layouts.app')

@section('title', 'Detail Supplier: ' . $supplier->nama_supplier)

@section('content')
<div class="page-header">
    <div>
        <h1>Detail Supplier &amp; Vendor TI</h1>
        <p>Informasi lengkap rekanan {{ $supplier->nama_supplier }}.</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">&larr; Kembali</a>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-warning">Edit Supplier</a>
        @endif
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Informasi Supplier</h2>
        <span class="code-tag">{{ $supplier->kode_supplier }}</span>
    </div>
    <div class="card-body">
        <div class="detail-grid">
            <div class="detail-item">
                <div class="detail-label">Nama Perusahaan / Vendor</div>
                <div class="detail-value">{{ $supplier->nama_supplier }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Kategori Pasokan</div>
                <div class="detail-value"><span class="badge badge-teal">{{ $supplier->kategori_produk }}</span></div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Kontak Person (PIC)</div>
                <div class="detail-value">{{ $supplier->kontak_person ?: '-' }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Telepon / WhatsApp</div>
                <div class="detail-value">
                    {{ $supplier->telepon ?: '-' }}
                    @if ($supplier->whatsappUrl())
                        <div style="margin-top:6px;">
                            <a href="{{ $supplier->whatsappUrl() }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm">
                                Hubungi via WhatsApp &nearr;
                            </a>
                        </div>
                    @endif
                </div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Email Vendor</div>
                <div class="detail-value">{{ $supplier->email ?: '-' }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Total Jenis Barang Dipasok</div>
                <div class="detail-value">{{ $supplier->items->count() }} jenis barang ({{ $supplier->items->sum('stok') }} unit total stok)</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Alamat Lengkap</div>
                <div class="detail-value">{{ $supplier->alamat ?: '-' }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Terdaftar Sejak</div>
                <div class="detail-value">{{ $supplier->created_at?->format('d M Y, H:i') ?? '-' }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Terakhir Diperbarui</div>
                <div class="detail-value">{{ $supplier->updated_at?->format('d M Y, H:i') ?? '-' }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
