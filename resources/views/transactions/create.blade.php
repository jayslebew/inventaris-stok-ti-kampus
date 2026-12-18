@extends('layouts.app')

@section('title', 'Catat Transaksi Stok')

@section('content')
<div class="page-header">
    <div>
        <h1>Catat Transaksi Barang Masuk / Keluar</h1>
        <p>Saldo stok barang di katalog akan otomatis bertambah atau berkurang saat transaksi disimpan.</p>
    </div>
    <a href="{{ auth()->user()->isAdmin() ? route('transactions.index') : route('dashboard') }}" class="btn btn-secondary">&larr; Kembali</a>
</div>

<div class="card" style="max-width:820px;">
    <div class="card-header">
        <h2 class="card-title">Formulir Mutasi Stok</h2>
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

        <form method="POST" action="{{ route('transactions.store') }}">
            @csrf
            <div class="form-grid">
                <div class="form-group full">
                    <label class="form-label" for="item_id">Pilih Barang Infrastruktur TI <span class="req">*</span></label>
                    <select id="item_id" name="item_id" class="form-select" required>
                        <option value="">-- Pilih Barang --</option>
                        @foreach ($items as $item)
                            <option value="{{ $item->id }}" {{ (string) old('item_id', $selectedItemId) === (string) $item->id ? 'selected' : '' }}>
                                {{ $item->kode_barang }} — {{ $item->nama_barang }} (Stok tersedia: {{ $item->stok }} {{ $item->satuan }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="jenis">Jenis Transaksi <span class="req">*</span></label>
                    @if (auth()->user()->isAdmin())
                        <select id="jenis" name="jenis" class="form-select" required>
                            <option value="masuk" {{ old('jenis', 'masuk') === 'masuk' ? 'selected' : '' }}>Barang Masuk (Pengadaan / Restock)</option>
                            <option value="keluar" {{ old('jenis') === 'keluar' ? 'selected' : '' }}>Barang Keluar (Distribusi ke Lab/Unit)</option>
                        </select>
                    @else
                        <input type="hidden" name="jenis" value="keluar">
                        <input type="text" class="form-control" value="Barang Keluar (Pengambilan / Distribusi)" disabled>
                        <div class="form-hint">Pengadaan Barang Masuk hanya dapat dicatat oleh Admin.</div>
                    @endif
                </div>

                <div class="form-group">
                    <label class="form-label" for="jumlah">Jumlah <span class="req">*</span></label>
                    <input type="number" id="jumlah" name="jumlah" class="form-control" min="1" value="{{ old('jumlah', 1) }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="tanggal_transaksi">Tanggal Transaksi <span class="req">*</span></label>
                    <input type="date" id="tanggal_transaksi" name="tanggal_transaksi" class="form-control" value="{{ old('tanggal_transaksi', date('Y-m-d')) }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="nomor_referensi">No. PO / Surat Jalan / BAST (Opsional)</label>
                    <input type="text" id="nomor_referensi" name="nomor_referensi" class="form-control" value="{{ old('nomor_referensi') }}" placeholder="Contoh: PO/TKITI/2026/088">
                </div>

                <div class="form-group full">
                    <label class="form-label" for="unit_tujuan">Sumber Pengadaan / Unit Tujuan Distribusi <span class="req">*</span></label>
                    <input type="text" id="unit_tujuan" name="unit_tujuan" class="form-control" value="{{ old('unit_tujuan') }}" placeholder="Contoh: Laboratorium TKITI Lt. 2 atau Pengadaan PT Nusantara Jaringan" required>
                </div>

                <div class="form-group full">
                    <label class="form-label" for="keterangan">Keterangan Tambahan</label>
                    <textarea id="keterangan" name="keterangan" class="form-control" placeholder="Keperluan penggunaan, catatan penerimaan barang, dll.">{{ old('keterangan') }}</textarea>
                </div>
            </div>

            <div class="form-footer">
                <button type="submit" class="btn btn-primary" {{ $items->isEmpty() ? 'disabled' : '' }}>Simpan Transaksi</button>
                <a href="{{ auth()->user()->isAdmin() ? route('transactions.index') : route('dashboard') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
