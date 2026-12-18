<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $kategori = trim((string) $request->query('kategori', ''));
        $supplierId = (int) $request->query('supplier_id', 0);
        $statusStok = trim((string) $request->query('status_stok', ''));

        $items = Item::with('supplier')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('kode_barang', 'like', "%{$q}%")
                        ->orWhere('nama_barang', 'like', "%{$q}%")
                        ->orWhere('merk_tipe', 'like', "%{$q}%")
                        ->orWhere('lokasi_rak', 'like', "%{$q}%");
                });
            })
            ->when($kategori !== '', fn ($query) => $query->where('kategori', $kategori))
            ->when($supplierId > 0, fn ($query) => $query->where('supplier_id', $supplierId))
            ->when($statusStok === 'habis', fn ($query) => $query->where('stok', '<=', 0))
            ->when($statusStok === 'menipis', fn ($query) => $query->where('stok', '>', 0)->whereColumn('stok', '<=', 'stok_minimum'))
            ->when($statusStok === 'aman', fn ($query) => $query->whereColumn('stok', '>', 'stok_minimum'))
            ->orderBy('kode_barang')
            ->get();

        $suppliers = Supplier::orderBy('nama_supplier')->get();
        $kategoriList = Item::KATEGORI_LIST;

        return view('items.index', compact(
            'items',
            'suppliers',
            'kategoriList',
            'q',
            'kategori',
            'supplierId',
            'statusStok'
        ));
    }

    public function show(Item $item): View
    {
        $item->load([
            'supplier',
            'stockTransactions' => fn ($query) => $query->with('user')->latest('tanggal_transaksi')->latest('id'),
        ]);

        return view('items.show', compact('item'));
    }

    public function create(): View
    {
        $suppliers = Supplier::orderBy('nama_supplier')->get();
        $kategoriList = Item::KATEGORI_LIST;

        return view('items.create', compact('suppliers', 'kategoriList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_barang' => ['required', 'string', 'max:40', 'unique:items,kode_barang'],
            'nama_barang' => ['required', 'string', 'max:150'],
            'kategori' => ['required', Rule::in(Item::KATEGORI_LIST)],
            'merk_tipe' => ['required', 'string', 'max:120'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'satuan' => ['required', 'string', 'max:30'],
            'stok' => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
            'harga_satuan' => ['required', 'integer', 'min:0'],
            'lokasi_rak' => ['required', 'string', 'max:100'],
            'spesifikasi' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['kode_barang'] = strtoupper(trim($validated['kode_barang']));

        Item::create($validated);

        return redirect()
            ->route('items.index')
            ->with('success', 'Barang "' . $validated['nama_barang'] . '" berhasil ditambahkan ke katalog stok.');
    }

    public function edit(Item $item): View
    {
        $suppliers = Supplier::orderBy('nama_supplier')->get();
        $kategoriList = Item::KATEGORI_LIST;

        return view('items.edit', compact('item', 'suppliers', 'kategoriList'));
    }

    public function update(Request $request, Item $item): RedirectResponse
    {
        $validated = $request->validate([
            'kode_barang' => ['required', 'string', 'max:40', Rule::unique('items', 'kode_barang')->ignore($item->id)],
            'nama_barang' => ['required', 'string', 'max:150'],
            'kategori' => ['required', Rule::in(Item::KATEGORI_LIST)],
            'merk_tipe' => ['required', 'string', 'max:120'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'satuan' => ['required', 'string', 'max:30'],
            'stok' => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
            'harga_satuan' => ['required', 'integer', 'min:0'],
            'lokasi_rak' => ['required', 'string', 'max:100'],
            'spesifikasi' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['kode_barang'] = strtoupper(trim($validated['kode_barang']));

        $item->update($validated);

        return redirect()
            ->route('items.index')
            ->with('success', 'Data barang "' . $item->nama_barang . '" berhasil diperbarui.');
    }

    public function destroy(Item $item): RedirectResponse
    {
        $name = $item->nama_barang;
        $item->delete();

        return redirect()
            ->route('items.index')
            ->with('success', 'Barang "' . $name . '" beserta riwayat transaksinya berhasil dihapus.');
    }
}