@extends('layouts.app')

@section('title', 'Dashboard Pengadaan & Stok')

@section('content')
<div class="page-header">
    <div>
        <h1>Dashboard Pengadaan &amp; Stok TI</h1>
        <p>Pantau ketersediaan perangkat infrastruktur TI kampus, peringatan stok menipis, dan arus keluar-masuk barang.</p>
    </div>
</div>

<div class="metrics-grid">
    <div class="metric-card">
        <div>
            <div class="metric-label">Total Katalog &amp; Stok</div>
            <div class="metric-val">{{ number_format($totalStockUnits) }} <span style="font-size:14px;font-weight:600;color:var(--text-muted);">unit</span></div>
            <div class="metric-sub">{{ $totalItems }} jenis barang di {{ $totalSuppliers }} supplier</div>
        </div>
        <div class="metric-icon" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
            </svg>
        </div>
    </div>

    <div class="metric-card amber">
        <div>
            <div class="metric-label">Peringatan Stok Menipis</div>
            <div class="metric-val">{{ $lowStockItems->count() }}</div>
            <div class="metric-sub">Barang dengan stok &le; batas minimum</div>
        </div>
        <div class="metric-icon" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                <line x1="12" y1="9" x2="12" y2="13"></line>
                <line x1="12" y1="17" x2="12.01" y2="17"></line>
            </svg>
        </div>
    </div>

    <div class="metric-card emerald">
        <div>
            <div class="metric-label">Estimasi Nilai Stok</div>
            <div class="metric-val" style="font-size:21px;">Rp {{ number_format($totalInventoryValue, 0, ',', '.') }}</div>
            <div class="metric-sub">Akumulasi stok &times; harga satuan</div>
        </div>
        <div class="metric-icon" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="1" x2="12" y2="23"></line>
                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
            </svg>
        </div>
    </div>

    <div class="metric-card sky">
        <div>
            <div class="metric-label">Arus Barang (In / Out)</div>
            <div class="metric-val">+{{ $totalInUnits }} / -{{ $totalOutUnits }}</div>
            <div class="metric-sub">Total mutasi tercatat di sistem</div>
        </div>
        <div class="metric-icon" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="17 1 21 5 17 9"></polyline>
                <path d="M3 11V9a4 4 0 0 1 4-4h14"></path>
                <polyline points="7 23 3 19 7 15"></polyline>
                <path d="M21 13v2a4 4 0 0 1-4 4H3"></path>
            </svg>
        </div>
    </div>
</div>

<div class="grid-2">
    <div class="card" style="margin-bottom:0;">
        <div class="card-header">
            <h2 class="card-title">Peringatan Stok Menipis &amp; Habis</h2>
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Barang TI</th>
                        <th>Stok / Min</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($lowStockItems as $item)
                        <tr>
                            <td>
                                <strong>{{ $item->nama_barang }}</strong><br>
                                <small style="color:var(--text-muted);">{{ $item->kode_barang }} &bull; {{ $item->supplier?->nama_supplier }}</small>
                            </td>
                            <td>
                                <strong>{{ $item->stok }}</strong> / {{ $item->stok_minimum }} {{ $item->satuan }}
                            </td>
                            <td>
                                <span class="badge {{ $item->stockBadgeClass() }}">{{ $item->stockStatus() }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="empty-state">Seluruh barang berada pada batas stok aman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card" style="margin-bottom:0;">
        <div class="card-header">
            <h2 class="card-title">Distribusi Stok per Kategori</h2>
        </div>
        <div class="card-body">
            @if ($categoryStats->isEmpty())
                <div class="empty-state">Belum ada data barang infrastruktur TI.</div>
            @else
                <div class="bar-list">
                    @foreach ($categoryStats as $stat)
                        @php
                            $pct = $totalStockUnits > 0 ? round(($stat->total_stok / $totalStockUnits) * 100) : 0;
                        @endphp
                        <div>
                            <div class="bar-head">
                                <span>{{ $stat->kategori }} ({{ $stat->jenis_count }} jenis)</span>
                                <span>{{ $stat->total_stok }} unit ({{ $pct }}%)</span>
                            </div>
                            <div class="bar-track">
                                <div class="bar-fill" style="width: {{ $pct }}%;"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Transaksi Barang Masuk &amp; Keluar Terbaru</h2>
    </div>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Kode Transaksi</th>
                    <th>Jenis</th>
                    <th>Barang Infrastruktur TI</th>
                    <th>Jumlah</th>
                    <th>Unit / Sumber</th>
                    <th>Tanggal</th>
                    <th>Pencatat</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentTransactions as $trx)
                    <tr>
                        <td><span class="code-tag">{{ $trx->kode_transaksi }}</span></td>
                        <td>
                            @if ($trx->jenis === 'masuk')
                                <span class="badge badge-success">Barang Masuk</span>
                            @else
                                <span class="badge badge-warning">Barang Keluar</span>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $trx->item->nama_barang }}</strong><br>
                            <small style="color:var(--text-muted);">{{ $trx->item->kode_barang }}</small>
                        </td>
                        <td><strong>{{ $trx->jenis === 'masuk' ? '+' : '-' }}{{ $trx->jumlah }}</strong> {{ $trx->item->satuan }}</td>
                        <td>{{ $trx->unit_tujuan }}</td>
                        <td>{{ $trx->tanggal_transaksi->format('d M Y') }}</td>
                        <td>{{ $trx->user->name }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-state">Belum ada riwayat transaksi stok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
