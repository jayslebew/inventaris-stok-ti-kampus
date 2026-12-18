@extends('layouts.app')

@section('title', auth()->user()->isAdmin() ? 'Barang & Stok Infrastruktur TI' : 'Katalog Barang TI')

@section('content')
<div class="page-header">
    <div>
        <h1>{{ auth()->user()->isAdmin() ? 'Barang & Stok Infrastruktur TI' : 'Katalog Ketersediaan Barang TI' }}</h1>
        <p>{{ auth()->user()->isAdmin() ? 'Kelola katalog stok barang gudang TI kampus beserta supplier utama, harga satuan, dan batas stok minimum.' : 'Cek ketersediaan stok perangkat infrastruktur TI beserta lokasi rak penyimpanan sebelum melakukan pengambilan.' }}</p>
    </div>
    <div class="page-actions">
        @if (auth()->user()->isAdmin())
            <a href="{{ route('items.create') }}" class="btn btn-primary">+ Tambah Barang TI</a>
        @else
            <a href="{{ route('transactions.create') }}" class="btn btn-primary">+ Catat Pengambilan Barang</a>
        @endif
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Katalog Stok Barang ({{ $items->count() }})</h2>
    </div>
    <div class="card-body" style="padding-bottom:10px;">
        <form method="GET" action="{{ route('items.index') }}" class="filter-row">
            <input type="text" name="q" class="form-control" style="max-width:230px;" value="{{ $q }}" placeholder="Cari kode, nama, merk, rak...">

            <select name="kategori" class="form-select" style="max-width:165px;">
                <option value="">Semua Kategori</option>
                @foreach ($kategoriList as $kat)
                    <option value="{{ $kat }}" {{ $kategori === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                @endforeach
            </select>

            <select name="supplier_id" class="form-select" style="max-width:220px;">
                <option value="0">Semua Supplier</option>
                @foreach ($suppliers as $sup)
                    <option value="{{ $sup->id }}" {{ $supplierId === $sup->id ? 'selected' : '' }}>{{ $sup->nama_supplier }}</option>
                @endforeach
            </select>

            <select name="status_stok" class="form-select" style="max-width:165px;">
                <option value="">Semua Status Stok</option>
                <option value="aman" {{ $statusStok === 'aman' ? 'selected' : '' }}>Stok Aman</option>
                <option value="menipis" {{ $statusStok === 'menipis' ? 'selected' : '' }}>Stok Menipis</option>
                <option value="habis" {{ $statusStok === 'habis' ? 'selected' : '' }}>Stok Habis</option>
            </select>

            <button type="submit" class="btn btn-secondary">Filter</button>
            @if ($q !== '' || $kategori !== '' || $supplierId > 0 || $statusStok !== '')
                <a href="{{ route('items.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Barang &amp; Spesifikasi</th>
                    <th>Kategori &amp; Supplier</th>
                    <th>Stok / Min</th>
                    <th>Status</th>
                    @if (auth()->user()->isAdmin())
                        <th>Harga Satuan</th>
                    @endif
                    <th>Lokasi Rak</th>
                    <th style="width:{{ auth()->user()->isAdmin() ? '215px' : '155px' }};">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td><span class="code-tag">{{ $item->kode_barang }}</span></td>
                        <td>
                            <a href="{{ route('items.show', $item) }}" style="color:var(--teal-950);">
                                <strong>{{ $item->nama_barang }}</strong>
                            </a><br>
                            <small style="color:var(--text-muted);">{{ $item->merk_tipe }}</small>
                            @if ($item->spesifikasi)
                                <br><small style="color:#4b6762;">{{ $item->spesifikasi }}</small>
                            @endif
                        </td>
                        <td>
                            <span class="badge badge-teal">{{ $item->kategori }}</span><br>
                            <small style="color:var(--text-muted);">{{ $item->supplier?->nama_supplier }}</small>
                        </td>
                        <td style="white-space:nowrap;">
                            <strong style="font-size:15px;">{{ $item->stok }}</strong>
                            <span style="color:var(--text-muted);">/ min {{ $item->stok_minimum }} {{ $item->satuan }}</span>
                        </td>
                        <td>
                            <span class="badge {{ $item->stockBadgeClass() }}">{{ $item->stockStatus() }}</span>
                        </td>
                        @if (auth()->user()->isAdmin())
                            <td style="white-space:nowrap;">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                        @endif
                        <td>{{ $item->lokasi_rak }}</td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('items.show', $item) }}" class="btn btn-info btn-sm">Detail</a>
                                @if (auth()->user()->isAdmin())
                                    <a href="{{ route('items.edit', $item) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('items.destroy', $item) }}" data-confirm="Hapus barang {{ $item->nama_barang }} beserta riwayat transaksinya?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                @elseif ($item->stok > 0)
                                    <a href="{{ route('transactions.create', ['item_id' => $item->id]) }}" class="btn btn-primary btn-sm">Ambil</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->isAdmin() ? 8 : 7 }}" class="empty-state">Tidak ada barang infrastruktur TI yang cocok dengan filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
