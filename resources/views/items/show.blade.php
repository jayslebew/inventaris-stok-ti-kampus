@extends('layouts.app')

@section('title', 'Detail Barang: ' . $item->nama_barang)

@section('content')
<div class="page-header">
    <div>
        <h1>Detail Barang &amp; Stok Infrastruktur TI</h1>
        <p>Informasi teknis dan posisi stok untuk {{ $item->nama_barang }}.</p>
    </div>
    <div class="page-actions">
        <a href="{{ auth()->user()->isAdmin() ? route('items.index') : route('dashboard') }}" class="btn btn-secondary">&larr; Kembali</a>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('items.edit', $item) }}" class="btn btn-warning">Edit Barang</a>
        @endif
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Spesifikasi &amp; Informasi Stok</h2>
        <div class="btn-group">
            <span class="code-tag">{{ $item->kode_barang }}</span>
            <span class="badge {{ $item->stockBadgeClass() }}">{{ $item->stockStatus() }}</span>
        </div>
    </div>
    <div class="card-body">
        <div class="detail-grid">
            <div class="detail-item">
                <div class="detail-label">Nama Barang</div>
                <div class="detail-value">{{ $item->nama_barang }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Merk &amp; Tipe</div>
                <div class="detail-value">{{ $item->merk_tipe }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Kategori</div>
                <div class="detail-value"><span class="badge badge-teal">{{ $item->kategori }}</span></div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Supplier Utama</div>
                <div class="detail-value">
                    {{ $item->supplier ? $item->supplier->nama_supplier . ' (' . $item->supplier->kode_supplier . ')' : '-' }}
                </div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Stok Saat Ini / Batas Minimum</div>
                <div class="detail-value">
                    <span style="font-size:17px;color:var(--teal-800);">{{ $item->stok }} {{ $item->satuan }}</span>
                    <span style="color:var(--text-muted);font-weight:500;">(Batas min: {{ $item->stok_minimum }} {{ $item->satuan }})</span>
                </div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Lokasi Gudang / Rak</div>
                <div class="detail-value">{{ $item->lokasi_rak }}</div>
            </div>
            @if (auth()->user()->isAdmin())
                <div class="detail-item">
                    <div class="detail-label">Estimasi Harga Satuan</div>
                    <div class="detail-value">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }} / {{ $item->satuan }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Total Nilai Stok Tersedia</div>
                    <div class="detail-value" style="color:var(--success);">
                        Rp {{ number_format($item->stok * $item->harga_satuan, 0, ',', '.') }}
                    </div>
                </div>
            @endif
            <div class="detail-item">
                <div class="detail-label">Spesifikasi Teknis</div>
                <div class="detail-value">{{ $item->spesifikasi ?: '-' }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Dibuat Pada</div>
                <div class="detail-value">{{ $item->created_at?->format('d M Y, H:i') ?? '-' }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Terakhir Diperbarui</div>
                <div class="detail-value">{{ $item->updated_at?->format('d M Y, H:i') ?? '-' }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
