@extends('layouts.app')

@section('title', 'Detail Transaksi: ' . $transaction->kode_transaksi)

@section('content')
<div class="page-header">
    <div>
        <h1>Detail Transaksi Mutasi Stok</h1>
        <p>Rincian pencatatan transaksi {{ $transaction->kode_transaksi }}.</p>
    </div>
    <div class="page-actions">
        <a href="{{ auth()->user()->isAdmin() ? route('transactions.index') : route('dashboard', ['tab' => 'transactions']) }}" class="btn btn-secondary">&larr; Kembali</a>
        @if ($canManage)
            <a href="{{ route('transactions.edit', $transaction) }}" class="btn btn-warning">Edit Transaksi</a>
        @endif
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Informasi Transaksi</h2>
        <div class="btn-group">
            <span class="code-tag">{{ $transaction->kode_transaksi }}</span>
            @if ($transaction->jenis === 'masuk')
                <span class="badge badge-success">Barang Masuk (In)</span>
            @else
                <span class="badge badge-warning">Barang Keluar (Out)</span>
            @endif
        </div>
    </div>
    <div class="card-body">
        <div class="detail-grid">
            <div class="detail-item">
                <div class="detail-label">Barang Infrastruktur TI</div>
                <div class="detail-value">
                    <span class="code-tag">{{ $transaction->item->kode_barang }}</span>
                    <span style="margin-left:6px;">{{ $transaction->item->nama_barang }}</span><br>
                    <small style="color:var(--text-muted);font-weight:500;">{{ $transaction->item->kategori }} &bull; {{ $transaction->item->merk_tipe }}</small>
                </div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Jenis Transaksi</div>
                <div class="detail-value">
                    {{ $transaction->jenis === 'masuk' ? 'Barang Masuk (Pengadaan / Restock)' : 'Barang Keluar (Distribusi / Pengambilan)' }}
                </div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Jumlah Mutasi</div>
                <div class="detail-value" style="font-size:18px;color:{{ $transaction->jenis === 'masuk' ? 'var(--success)' : 'var(--warning)' }};">
                    {{ $transaction->jenis === 'masuk' ? '+' : '-' }}{{ $transaction->jumlah }} {{ $transaction->item->satuan }}
                </div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Tanggal Transaksi</div>
                <div class="detail-value">{{ $transaction->tanggal_transaksi->format('d M Y') }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Nomor Referensi (PO / Surat Jalan / BAST)</div>
                <div class="detail-value">{{ $transaction->nomor_referensi ?: '-' }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">{{ $transaction->jenis === 'masuk' ? 'Sumber Pengadaan' : 'Unit / Laboratorium Tujuan' }}</div>
                <div class="detail-value">{{ $transaction->unit_tujuan }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Keterangan / Catatan</div>
                <div class="detail-value">{{ $transaction->keterangan ?: '-' }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Dicatat Oleh</div>
                <div class="detail-value">
                    {{ $transaction->user->name }}
                    <span class="badge badge-teal" style="margin-left:6px;text-transform:uppercase;">{{ $transaction->user->role }}</span><br>
                    <small style="color:var(--text-muted);font-weight:500;">{{ $transaction->user->email }} &bull; {{ $transaction->user->unit_kerja }}</small>
                </div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Waktu Input Sistem</div>
                <div class="detail-value">{{ $transaction->created_at?->format('d M Y, H:i') ?? '-' }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
