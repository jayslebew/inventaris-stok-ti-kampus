@extends('layouts.app')

@section('title', auth()->user()->isAdmin() ? 'Supplier / Vendor TI' : 'Direktori Supplier TI')

@section('content')
<div class="page-header">
    <div>
        <h1>{{ auth()->user()->isAdmin() ? 'Supplier & Vendor TI' : 'Direktori Supplier TI' }}</h1>
        <p>{{ auth()->user()->isAdmin() ? 'Kelola rekanan penyedia perangkat server, jaringan, komputer, dan komponen infrastruktur TI kampus.' : 'Daftar informasi kontak rekanan penyedia perangkat infrastruktur TI kampus (hanya lihat).' }}</p>
    </div>
    @if (auth()->user()->isAdmin())
        <div class="page-actions">
            <a href="{{ route('suppliers.create') }}" class="btn btn-primary">+ Tambah Supplier</a>
        </div>
    @endif
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Daftar Supplier TI ({{ $suppliers->count() }})</h2>
        <form method="GET" action="{{ route('suppliers.index') }}" class="filter-row">
            <input type="text" name="q" class="form-control" style="width:260px;" value="{{ $q }}" placeholder="Cari kode, nama vendor, PIC, kategori...">
            <button type="submit" class="btn btn-secondary">Cari</button>
            @if ($q !== '')
                <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Supplier &amp; Alamat</th>
                    <th>Kontak PIC</th>
                    <th>Kategori Pasokan</th>
                    <th>Barang Dipasok</th>
                    <th style="width:210px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($suppliers as $supplier)
                    <tr>
                        <td><span class="code-tag">{{ $supplier->kode_supplier }}</span></td>
                        <td>
                            <a href="{{ route('suppliers.show', $supplier) }}" style="color:var(--teal-950);">
                                <strong>{{ $supplier->nama_supplier }}</strong>
                            </a>
                            @if ($supplier->alamat)
                                <br><small style="color:var(--text-muted);">{{ $supplier->alamat }}</small>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $supplier->kontak_person ?: '-' }}</strong><br>
                            <small style="color:var(--text-muted);">{{ $supplier->telepon ?: '-' }} &bull; {{ $supplier->email ?: '-' }}</small>
                        </td>
                        <td><span class="badge badge-teal">{{ $supplier->kategori_produk }}</span></td>
                        <td>
                            <a href="{{ route('items.index', ['supplier_id' => $supplier->id]) }}" class="badge badge-info">
                                {{ $supplier->items_count }} jenis barang
                            </a>
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('suppliers.show', $supplier) }}" class="btn btn-info btn-sm">Detail</a>
                                @if (auth()->user()->isAdmin())
                                    <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('suppliers.destroy', $supplier) }}" data-confirm="Hapus supplier {{ $supplier->nama_supplier }}?">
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
                        <td colspan="6" class="empty-state">Tidak ada data supplier ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection