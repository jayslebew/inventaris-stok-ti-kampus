@extends('layouts.app')

@section('title', 'Edit Transaksi Stok')

@section('content')
<div class="page-header">
    <div>
        <h1>Edit Transaksi: {{ $transaction->kode_transaksi }}</h1>
        <p>Perubahan jumlah atau jenis transaksi akan otomatis menyinkronkan ulang saldo stok barang secara atomik.</p>
    </div>
    <a href="{{ auth()->user()->isAdmin() ? route('transactions.index') : route('dashboard') }}" class="btn btn-secondary">&larr; Kembali</a>
</div>

<div class="card" style="max-width:820px;">
    <div class="card-header">
        <h2 class="card-title">Edit Data Transaksi</h2>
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

        <form method="POST" action="{{ route('transactions.update', $transaction) }}">
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="form-group full">
                    <label class="form-label" for="item_id">Barang Infrastruktur TI <span class="req">*</span></label>
                    <select id="item_id" name="item_id" class="form-select" required>
                        @foreach ($items as $item)
                            <option value="{{ $item->id }}" {{ (string) old('item_id', $transaction->item_id) === (string) $item->id ? 'selected' : '' }}>
                                {{ $item->kode_barang }} — {{ $item->nama_barang }} (Stok saat ini: {{ $item->stok }} {{ $item->satuan }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="jenis">Jenis Transaksi <span class="req">*</span></label>
                    @if (auth()->user()->isAdmin())
                        <select id="jenis" name="jenis" class="form-select" required>
                            <option value="masuk" {{ old('jenis', $transaction->jenis) === 'masuk' ? 'selected' : '' }}>Barang Masuk (Pengadaan / Restock)</option>
                            <option value="keluar" {{ old('jenis', $transaction->jenis) === 'keluar' ? 'selected' : '' }}>Barang Keluar (Distribusi ke Lab/Unit)</option>
                        </select>
                    @else
                        <input type="hidden" name="jenis" value="keluar">
                        <input type="text" class="form-control" value="Barang Keluar (Pengambilan / Distribusi)" disabled>
                    @endif
                </div>

                <div class="form-group">
                    <label class="form-label" for="jumlah">Jumlah <span class="req">*</span></label>
                    <input type="number" id="jumlah" name="jumlah" class="form-control" min="1" value="{{ old('jumlah', $transaction->jumlah) }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="tanggal_transaksi">Tanggal Transaksi <span class="req">*</span></label>
                    <input type="date" id="tanggal_transaksi" name="tanggal_transaksi" class="form-control" value="{{ old('tanggal_transaksi', $transaction->tanggal_transaksi->format('Y-m-d')) }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="nomor_referensi">No. PO / Surat Jalan / BAST</label>
                    <input type="text" id="nomor_referensi" name="nomor_referensi" class="form-control" value="{{ old('nomor_referensi', $transaction->nomor_referensi) }}">
                </div>

                <div class="form-group full">
                    <label class="form-label" for="unit_tujuan">Sumber Pengadaan / Unit Tujuan Distribusi <span class="req">*</span></label>
                    <input type="text" id="unit_tujuan" name="unit_tujuan" class="form-control" value="{{ old('unit_tujuan', $transaction->unit_tujuan) }}" required>
                </div>

                <div class="form-group full">
                    <label class="form-label" for="keterangan">Keterangan Tambahan</label>
                    <textarea id="keterangan" name="keterangan" class="form-control">{{ old('keterangan', $transaction->keterangan) }}</textarea>
                </div>
            </div>

            <div class="form-footer">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ auth()->user()->isAdmin() ? route('transactions.index') : route('dashboard') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
