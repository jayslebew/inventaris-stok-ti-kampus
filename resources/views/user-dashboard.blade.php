@extends('layouts.app')

@section('title', 'Dashboard Pengguna')

@section('content')
@php
    $activeTab = request()->query('tab') === 'transactions' ? 'transactions' : 'catalog';
@endphp

<div class="user-welcome-banner">
    <div>
        <span class="badge badge-info" style="margin-bottom:8px;">Portal Pengguna Lab TKITI</span>
        <h1>Halo, {{ auth()->user()->name }}</h1>
        <p>{{ auth()->user()->unit_kerja }} &bull; {{ auth()->user()->email }} &mdash; Pilih tombol di bawah kartu untuk melihat katalog pengambilan barang atau laporan transaksi Anda.</p>
    </div>
</div>

<div class="metrics-grid" style="grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));">
    <div class="metric-card">
        <div>
            <div class="metric-label">Barang Siap Diambil</div>
            <div class="metric-val">{{ $availableItemsCount }} <span style="font-size:14px;font-weight:600;color:var(--text-muted);">jenis</span></div>
            <div class="metric-sub">Perangkat TI yang memiliki stok tersedia</div>
        </div>
        <div class="metric-icon" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
            </svg>
        </div>
    </div>

    <div class="metric-card sky">
        <div>
            <div class="metric-label">Laporan Transaksi Saya</div>
            <div class="metric-val">{{ $myTransactionsCount }} <span style="font-size:14px;font-weight:600;color:var(--text-muted);">transaksi</span></div>
            <div class="metric-sub">Total laporan pengambilan yang Anda catat</div>
        </div>
        <div class="metric-icon" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                <polyline points="14 2 14 8 20 8"></polyline>
                <line x1="16" y1="13" x2="8" y2="13"></line>
                <line x1="16" y1="17" x2="8" y2="17"></line>
            </svg>
        </div>
    </div>

    <div class="metric-card emerald">
        <div>
            <div class="metric-label">Total Unit Diambil</div>
            <div class="metric-val">{{ $myTakenUnits }} <span style="font-size:14px;font-weight:600;color:var(--text-muted);">unit</span></div>
            <div class="metric-sub">Akumulasi perangkat yang telah diambil</div>
        </div>
        <div class="metric-icon" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
        </div>
    </div>
</div>

<!-- Tombol Switcher di Bawah Kartu agar Halaman Ringkas & Tidak Panjang ke Bawah -->
<div class="user-tabs" role="tablist" aria-label="Menu Dashboard Pengguna">
    <button type="button" class="user-tab-btn {{ $activeTab === 'catalog' ? 'active' : '' }}" data-tab-target="panel-catalog" role="tab" aria-selected="{{ $activeTab === 'catalog' ? 'true' : 'false' }}">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
        </svg>
        <span>Katalog Perangkat TI &amp; Pengambilan</span>
        <span class="user-tab-count">{{ $availableItems->count() }}</span>
    </button>

    <button type="button" class="user-tab-btn {{ $activeTab === 'transactions' ? 'active' : '' }}" data-tab-target="panel-transactions" role="tab" aria-selected="{{ $activeTab === 'transactions' ? 'true' : 'false' }}">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
            <polyline points="14 2 14 8 20 8"></polyline>
            <line x1="16" y1="13" x2="8" y2="13"></line>
            <line x1="16" y1="17" x2="8" y2="17"></line>
        </svg>
        <span>Laporan Transaksi Saya</span>
        <span class="user-tab-count">{{ $myTransactions->count() }}</span>
    </button>
</div>

<!-- Panel 1: Katalog Barang Tersedia & Pengambilan Barang -->
<div id="panel-catalog" class="tab-panel {{ $activeTab === 'catalog' ? 'active' : '' }}" role="tabpanel">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Katalog Perangkat TI &amp; Pengambilan Barang ({{ $availableItems->count() }})</h2>
            <form method="GET" action="{{ route('dashboard') }}" class="filter-row">
                <input type="text" name="q" class="form-control" style="width:220px;" value="{{ $q }}" placeholder="Cari nama, kode, rak...">
                <select name="kategori" class="form-select" style="width:165px;">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoriList as $kat)
                        <option value="{{ $kat }}" {{ $kategori === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-secondary">Filter</button>
                @if ($q !== '' || $kategori !== '')
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">Reset</a>
                @endif
            </form>
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Barang &amp; Merk</th>
                        <th>Kategori</th>
                        <th>Lokasi Rak</th>
                        <th>Stok Tersedia</th>
                        <th>Status</th>
                        <th style="width:160px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($availableItems as $item)
                        <tr>
                            <td><span class="code-tag">{{ $item->kode_barang }}</span></td>
                            <td>
                                <strong>{{ $item->nama_barang }}</strong><br>
                                <small style="color:var(--text-muted);">{{ $item->merk_tipe }}</small>
                            </td>
                            <td><span class="badge badge-teal">{{ $item->kategori }}</span></td>
                            <td>{{ $item->lokasi_rak }}</td>
                            <td style="white-space:nowrap;"><strong>{{ $item->stok }}</strong> {{ $item->satuan }}</td>
                            <td><span class="badge {{ $item->stockBadgeClass() }}">{{ $item->stockStatus() }}</span></td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('items.show', $item) }}" class="btn btn-info btn-sm">Detail</a>
                                    @if ($item->stok > 0)
                                        <a href="{{ route('transactions.create', ['item_id' => $item->id]) }}" class="btn btn-primary btn-sm">Ambil</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-state">Tidak ada perangkat TI yang sesuai pencarian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Panel 2: Laporan Transaksi Pengambilan Saya -->
<div id="panel-transactions" class="tab-panel {{ $activeTab === 'transactions' ? 'active' : '' }}" role="tabpanel">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Laporan Transaksi Pengambilan Saya ({{ $myTransactions->count() }})</h2>
            <a href="{{ route('transactions.create') }}" class="btn btn-primary btn-sm">+ Catat Pengambilan Barang</a>
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode Transaksi</th>
                        <th>Barang Infrastruktur TI</th>
                        <th>Jumlah</th>
                        <th>Unit Tujuan</th>
                        <th>Tanggal</th>
                        <th style="width:205px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($myTransactions as $trx)
                        <tr>
                            <td>
                                <span class="code-tag">{{ $trx->kode_transaksi }}</span>
                                @if ($trx->nomor_referensi)
                                    <br><small style="color:var(--text-muted);">Ref: {{ $trx->nomor_referensi }}</small>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $trx->item->nama_barang }}</strong><br>
                                <small style="color:var(--text-muted);">{{ $trx->item->kode_barang }}</small>
                            </td>
                            <td style="white-space:nowrap;">
                                <strong style="color:var(--warning);">-{{ $trx->jumlah }}</strong> {{ $trx->item->satuan }}
                            </td>
                            <td>
                                <strong>{{ $trx->unit_tujuan }}</strong>
                                @if ($trx->keterangan)
                                    <br><small style="color:var(--text-muted);">{{ $trx->keterangan }}</small>
                                @endif
                            </td>
                            <td style="white-space:nowrap;">{{ $trx->tanggal_transaksi->format('d M Y') }}</td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('transactions.show', $trx) }}" class="btn btn-info btn-sm">Detail</a>
                                    <a href="{{ route('transactions.edit', $trx) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('transactions.destroy', $trx) }}" data-confirm="Hapus transaksi {{ $trx->kode_transaksi }}? Saldo stok akan dikembalikan otomatis.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">Belum ada laporan transaksi pengambilan yang Anda catat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabBtns = document.querySelectorAll('.user-tab-btn');
    const panels = document.querySelectorAll('.tab-panel');

    tabBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const targetId = btn.getAttribute('data-tab-target');
            tabBtns.forEach(function (b) {
                b.classList.remove('active');
                b.setAttribute('aria-selected', 'false');
            });
            panels.forEach(function (p) {
                p.classList.remove('active');
            });

            btn.classList.add('active');
            btn.setAttribute('aria-selected', 'true');
            const panel = document.getElementById(targetId);
            if (panel) panel.classList.add('active');
        });
    });
});
</script>
@endsection
