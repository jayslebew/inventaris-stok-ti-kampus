<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StockTransactionController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $q = trim((string) $request->query('q', ''));
        $jenis = trim((string) $request->query('jenis', ''));
        $scope = trim((string) $request->query('scope', ''));

        $transactions = StockTransaction::with(['item', 'user'])
            ->when(! $user->isAdmin(), fn ($query) => $query->where('user_id', $user->id))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('kode_transaksi', 'like', "%{$q}%")
                        ->orWhere('unit_tujuan', 'like', "%{$q}%")
                        ->orWhere('nomor_referensi', 'like', "%{$q}%")
                        ->orWhereHas('item', function ($itemQuery) use ($q) {
                            $itemQuery->where('nama_barang', 'like', "%{$q}%")
                                ->orWhere('kode_barang', 'like', "%{$q}%");
                        });
                });
            })
            ->when($user->isAdmin() && in_array($jenis, ['masuk', 'keluar'], true), fn ($query) => $query->where('jenis', $jenis))
            ->when($user->isAdmin() && $scope === 'mine', fn ($query) => $query->where('user_id', $user->id))
            ->latest('tanggal_transaksi')
            ->latest('id')
            ->get();

        return view('transactions.index', compact('transactions', 'q', 'jenis', 'scope'));
    }

    public function show(StockTransaction $transaction): View|RedirectResponse
    {
        if (! $this->canManage($transaction)) {
            return redirect()
                ->route($this->redirectRoute())
                ->with('error', 'Anda hanya dapat melihat detail transaksi milik Anda sendiri.');
        }

        $transaction->load(['item.supplier', 'user']);
        $canManage = $this->canManage($transaction);

        return view('transactions.show', compact('transaction', 'canManage'));
    }

    public function create(Request $request): View
    {
        $items = Item::with('supplier')->orderBy('nama_barang')->get();
        $selectedItemId = (int) $request->query('item_id', 0);

        return view('transactions.create', compact('items', 'selectedItemId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $allowedJenis = $user->isAdmin() ? ['masuk', 'keluar'] : ['keluar'];

        $validated = $request->validate([
            'item_id' => ['required', 'exists:items,id'],
            'jenis' => ['required', Rule::in($allowedJenis)],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_transaksi' => ['required', 'date'],
            'unit_tujuan' => ['required', 'string', 'max:150'],
            'nomor_referensi' => ['nullable', 'string', 'max:80'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ], [
            'jenis.in' => 'Peran User hanya diizinkan mencatat transaksi Barang Keluar (pengambilan/distribusi).',
        ]);

        $transaction = DB::transaction(function () use ($validated, $user) {
            $item = Item::lockForUpdate()->findOrFail($validated['item_id']);

            if ($validated['jenis'] === 'keluar' && $item->stok < $validated['jumlah']) {
                throw ValidationException::withMessages([
                    'jumlah' => "Stok {$item->nama_barang} tidak mencukupi (tersisa {$item->stok} {$item->satuan}).",
                ]);
            }

            if ($validated['jenis'] === 'masuk') {
                $item->increment('stok', $validated['jumlah']);
            } else {
                $item->decrement('stok', $validated['jumlah']);
            }

            return StockTransaction::create([
                'kode_transaksi' => StockTransaction::generateCode($validated['jenis']),
                'item_id' => $item->id,
                'user_id' => $user->id,
                'jenis' => $validated['jenis'],
                'jumlah' => $validated['jumlah'],
                'tanggal_transaksi' => $validated['tanggal_transaksi'],
                'unit_tujuan' => $validated['unit_tujuan'],
                'nomor_referensi' => $validated['nomor_referensi'] ?? null,
                'keterangan' => $validated['keterangan'] ?? null,
            ]);
        });

        return redirect()
            ->to($this->redirectUrl())
            ->with('success', "Transaksi {$transaction->kode_transaksi} berhasil disimpan dan saldo stok telah diperbarui otomatis.");
    }

    public function edit(StockTransaction $transaction): View|RedirectResponse
    {
        if (! $this->canManage($transaction)) {
            return redirect()
                ->route($this->redirectRoute())
                ->with('error', 'Anda hanya dapat mengubah transaksi yang Anda catat sendiri.');
        }

        $items = Item::with('supplier')->orderBy('nama_barang')->get();

        return view('transactions.edit', compact('transaction', 'items'));
    }

    public function update(Request $request, StockTransaction $transaction): RedirectResponse
    {
        if (! $this->canManage($transaction)) {
            return redirect()
                ->route($this->redirectRoute())
                ->with('error', 'Anda tidak memiliki izin untuk mengubah transaksi ini.');
        }

        $user = Auth::user();
        $allowedJenis = $user->isAdmin() ? ['masuk', 'keluar'] : ['keluar'];

        $validated = $request->validate([
            'item_id' => ['required', 'exists:items,id'],
            'jenis' => ['required', Rule::in($allowedJenis)],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_transaksi' => ['required', 'date'],
            'unit_tujuan' => ['required', 'string', 'max:150'],
            'nomor_referensi' => ['nullable', 'string', 'max:80'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($transaction, $validated) {
            $oldItem = Item::lockForUpdate()->findOrFail($transaction->item_id);
            if ($transaction->jenis === 'masuk') {
                if ($oldItem->stok < $transaction->jumlah) {
                    throw ValidationException::withMessages([
                        'jumlah' => "Perubahan ditolak karena rollback stok masuk akan membuat stok {$oldItem->nama_barang} menjadi negatif.",
                    ]);
                }
                $oldItem->decrement('stok', $transaction->jumlah);
            } else {
                $oldItem->increment('stok', $transaction->jumlah);
            }

            $newItem = ((int) $validated['item_id'] === (int) $oldItem->id)
                ? $oldItem->fresh()
                : Item::lockForUpdate()->findOrFail($validated['item_id']);

            if ($validated['jenis'] === 'keluar' && $newItem->stok < $validated['jumlah']) {
                throw ValidationException::withMessages([
                    'jumlah' => "Stok {$newItem->nama_barang} tidak mencukupi (tersedia {$newItem->stok} {$newItem->satuan}).",
                ]);
            }

            if ($validated['jenis'] === 'masuk') {
                $newItem->increment('stok', $validated['jumlah']);
            } else {
                $newItem->decrement('stok', $validated['jumlah']);
            }

            $transaction->update($validated);
        });

        return redirect()
            ->to($this->redirectUrl())
            ->with('success', "Transaksi {$transaction->kode_transaksi} berhasil diperbarui dan saldo stok disinkronkan.");
    }

    public function destroy(StockTransaction $transaction): RedirectResponse
    {
        if (! $this->canManage($transaction)) {
            return redirect()
                ->route($this->redirectRoute())
                ->with('error', 'Anda tidak memiliki izin untuk menghapus transaksi ini.');
        }

        $kode = $transaction->kode_transaksi;

        try {
            DB::transaction(function () use ($transaction) {
                $item = Item::lockForUpdate()->findOrFail($transaction->item_id);

                if ($transaction->jenis === 'masuk') {
                    if ($item->stok < $transaction->jumlah) {
                        throw new \RuntimeException("Transaksi masuk {$transaction->kode_transaksi} tidak dapat dihapus karena sebagian stok sudah terpakai (sisa {$item->stok} {$item->satuan}).");
                    }
                    $item->decrement('stok', $transaction->jumlah);
                } else {
                    $item->increment('stok', $transaction->jumlah);
                }

                $transaction->delete();
            });
        } catch (\RuntimeException $e) {
            return redirect()
                ->route($this->redirectRoute())
                ->with('warning', $e->getMessage());
        }

        return redirect()
            ->to($this->redirectUrl())
            ->with('success', "Transaksi {$kode} berhasil dihapus dan saldo stok telah dikembalikan.");
    }

    private function canManage(StockTransaction $transaction): bool
    {
        $user = Auth::user();

        return $user->isAdmin() || (int) $transaction->user_id === (int) $user->id;
    }

    private function redirectRoute(): string
    {
        return Auth::user()->isAdmin() ? 'transactions.index' : 'dashboard';
    }

    private function redirectUrl(): string
    {
        return Auth::user()->isAdmin()
            ? route('transactions.index')
            : route('dashboard', ['tab' => 'transactions']);
    }
}