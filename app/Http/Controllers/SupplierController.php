<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SupplierController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $suppliers = Supplier::withCount('items')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('kode_supplier', 'like', "%{$q}%")
                        ->orWhere('nama_supplier', 'like', "%{$q}%")
                        ->orWhere('kontak_person', 'like', "%{$q}%")
                        ->orWhere('kategori_produk', 'like', "%{$q}%");
                });
            })
            ->orderBy('kode_supplier')
            ->get();

        return view('suppliers.index', compact('suppliers', 'q'));
    }

    public function show(Supplier $supplier): View
    {
        $supplier->load(['items' => fn ($query) => $query->orderBy('kode_barang')]);

        return view('suppliers.show', compact('supplier'));
    }

    public function create(): View
    {
        return view('suppliers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_supplier' => ['required', 'string', 'max:30', 'unique:suppliers,kode_supplier'],
            'nama_supplier' => ['required', 'string', 'max:150'],
            'kontak_person' => ['nullable', 'string', 'max:100'],
            'telepon' => ['required', 'string', 'min:8', 'max:30', 'regex:/^[0-9+\-\s()]+$/'],
            'email' => ['nullable', 'email', 'max:120'],
            'kategori_produk' => ['required', 'string', 'max:100'],
            'alamat' => ['nullable', 'string', 'max:500'],
        ], [
            'telepon.required' => 'No. Telepon / WhatsApp wajib diisi agar supplier dapat dihubungi.',
            'telepon.min' => 'No. Telepon / WhatsApp minimal 8 karakter.',
            'telepon.regex' => 'Format No. Telepon / WhatsApp hanya boleh berisi angka, spasi, +, atau tanda hubung.',
        ]);

        $validated['kode_supplier'] = strtoupper(trim($validated['kode_supplier']));

        Supplier::create($validated);

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Supplier "' . $validated['nama_supplier'] . '" berhasil ditambahkan.');
    }

    public function edit(Supplier $supplier): View
    {
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier): RedirectResponse
    {
        $validated = $request->validate([
            'kode_supplier' => ['required', 'string', 'max:30', Rule::unique('suppliers', 'kode_supplier')->ignore($supplier->id)],
            'nama_supplier' => ['required', 'string', 'max:150'],
            'kontak_person' => ['nullable', 'string', 'max:100'],
            'telepon' => ['required', 'string', 'min:8', 'max:30', 'regex:/^[0-9+\-\s()]+$/'],
            'email' => ['nullable', 'email', 'max:120'],
            'kategori_produk' => ['required', 'string', 'max:100'],
            'alamat' => ['nullable', 'string', 'max:500'],
        ], [
            'telepon.required' => 'No. Telepon / WhatsApp wajib diisi agar supplier dapat dihubungi.',
            'telepon.min' => 'No. Telepon / WhatsApp minimal 8 karakter.',
            'telepon.regex' => 'Format No. Telepon / WhatsApp hanya boleh berisi angka, spasi, +, atau tanda hubung.',
        ]);

        $validated['kode_supplier'] = strtoupper(trim($validated['kode_supplier']));

        $supplier->update($validated);

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Data supplier "' . $supplier->nama_supplier . '" berhasil diperbarui.');
    }

    public function destroy(Supplier $supplier): RedirectResponse
    {
        $itemCount = $supplier->items()->count();
        if ($itemCount > 0) {
            return redirect()
                ->route('suppliers.index')
                ->with('warning', "Supplier tidak dapat dihapus karena masih memasok {$itemCount} jenis barang TI.");
        }

        $name = $supplier->nama_supplier;
        $supplier->delete();

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Supplier "' . $name . '" berhasil dihapus.');
    }
}