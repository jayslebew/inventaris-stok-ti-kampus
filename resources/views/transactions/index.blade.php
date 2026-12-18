@extends('layouts.app')

@section('title', auth()->user()->isAdmin() ? 'Laporan Transaksi' : 'Laporan Pengambilan Saya')

@section('content')
<div class="page-header">
    <div>
        <h1>{{ auth()->user()->isAdmin() ? 'Laporan Transaksi' : 'Laporan Pengambilan Saya' }}</h1>
        <p>{{ auth()->user()->isAdmin() ? 'Pencatatan pengadaan barang masuk dari supplier dan distribusi barang keluar ke laboratorium dengan sinkronisasi stok otomatis.' : 'Daftar pengambilan barang infrastruktur TI yang Anda catat untuk kebutuhan laboratorium atau unit kerja.' }}</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('transactions.create') }}" class="btn btn-primary">
            {{ auth()->user()->isAdmin() ? '+ Catat Masuk / Keluar' : '+ Catat Pengambilan Barang' }}
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">{{ auth()->user()->isAdmin() ? 'Riwayat Mutasi Stok' : 'Riwayat Pengambilan Saya' }} ({{ $transactions->count() }})</h2>
    </div>
    <div class="card-body" style="padding-bottom:10px;">
        <form method="GET" action="{{ route('transactions.index') }}" class="filter-row">
            <input type="text" name="q" class="form-control" style="max-width:260px;" value="{{ $q }}" placeholder="Cari kode, barang, unit tujuan...">

            @if (auth()->user()->isAdmin())
                <select name="jenis" class="form-select" style="max-width:175px;">
                    <option value="">Semua Jenis</option>
                    <option value="masuk" {{ $jenis === 'masuk' ? 'selected' : '' }}>Barang Masuk (In)</option>
                    <option value="keluar" {{ $jenis === 'keluar' ? 'selected' : '' }}>Barang Keluar (Out)</option>
                </select>

                <select name="scope" class="form-select" style="max-width:175px;">
                    <option value="">Semua Pencatat</option>
                    <option value="mine" {{ $scope === 'mine' ? 'selected' : '' }}>Transaksi Saya Saja</option>
                </select>
            @endif

            <button type="submit" class="btn btn-secondary">Filter</button>
            @if ($q !== '' || $jenis !== '' || $scope !== '')
                <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Kode Transaksi</th>
                    <th>Jenis</th>
                    <th>Barang Infrastruktur TI</th>
                    <th>Jumlah</th>
                    <th>Sumber / Unit Tujuan</th>
                    <th>Tanggal &amp; Pencatat</th>
                    <th style="width:215px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transactions as $trx)
                    @php
                        $canManage = auth()->user()->isAdmin() || (int) $trx->user_id === (int) auth()->id();
                    @endphp
                    <tr>
                        <td>
                            <a href="{{ route('transactions.show', $trx) }}" class="code-tag">{{ $trx->kode_transaksi }}</a>
                            @if ($trx->nomor_referensi)
                                <br><small style="color:var(--text-muted);">Ref: {{ $trx->nomor_referensi }}</small>
                            @endif
                        </td>
                        <td>
                            @if ($trx->jenis === 'masuk')
                                <span class="badge badge-success">Barang Masuk</span>
                            @else
                                <span class="badge badge-warning">Barang Keluar</span>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $trx->item->nama_barang }}</strong><br>
                            <small style="color:var(--text-muted);">{{ $trx->item->kode_barang }} (Stok kini: {{ $trx->item->stok }} {{ $trx->item->satuan }})</small>
                        </td>
                        <td style="white-space:nowrap;">
                            <strong style="font-size:15px;color:{{ $trx->jenis === 'masuk' ? 'var(--success)' : 'var(--warning)' }};">
                                {{ $trx->jenis === 'masuk' ? '+' : '-' }}{{ $trx->jumlah }}
                            </strong>
                            {{ $trx->item->satuan }}
                        </td>
                        <td>
                            <strong>{{ $trx->unit_tujuan }}</strong>
                            @if ($trx->keterangan)
                                <br><small style="color:var(--text-muted);">{{ $trx->keterangan }}</small>
                            @endif
                        </td>
                        <td style="white-space:nowrap;">
                            {{ $trx->tanggal_transaksi->format('d M Y') }}<br>
                            <small style="color:var(--text-muted);">{{ $trx->user->name }}</small>
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('transactions.show', $trx) }}" class="btn btn-info btn-sm">Detail</a>
                                @if ($canManage)
                                    <a href="{{ route('transactions.edit', $trx) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('transactions.destroy', $trx) }}" data-confirm="Hapus transaksi {{ $trx->kode_transaksi }}? Saldo stok akan dikembalikan otomatis.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-state">Belum ada transaksi barang masuk atau keluar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
