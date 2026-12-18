<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockTransaction;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();

        // Tampilan All-in-One Dashboard khusus User (Staf Lab / Pemohon)
        if (! $user->isAdmin()) {
            $q = trim((string) $request->query('q', ''));
            $kategori = trim((string) $request->query('kategori', ''));

            $availableItemsCount = Item::where('stok', '>', 0)->count();
            $myTransactionsCount = StockTransaction::where('user_id', $user->id)->count();
            $myTakenUnits = (int) StockTransaction::where('user_id', $user->id)
                ->where('jenis', 'keluar')
                ->sum('jumlah');

            $availableItems = Item::with('supplier')
                ->when($q !== '', function ($query) use ($q) {
                    $query->where(function ($sub) use ($q) {
                        $sub->where('kode_barang', 'like', "%{$q}%")
                            ->orWhere('nama_barang', 'like', "%{$q}%")
                            ->orWhere('merk_tipe', 'like', "%{$q}%")
                            ->orWhere('lokasi_rak', 'like', "%{$q}%");
                    });
                })
                ->when($kategori !== '', fn ($query) => $query->where('kategori', $kategori))
                ->orderByDesc('stok')
                ->orderBy('kode_barang')
                ->get();

            $myTransactions = StockTransaction::with('item')
                ->where('user_id', $user->id)
                ->latest('tanggal_transaksi')
                ->latest('id')
                ->get();

            $kategoriList = Item::KATEGORI_LIST;

            return view('user-dashboard', compact(
                'availableItemsCount',
                'myTransactionsCount',
                'myTakenUnits',
                'availableItems',
                'myTransactions',
                'kategoriList',
                'q',
                'kategori'
            ));
        }

        // Tampilan Dashboard khusus Admin (Pengelola Gudang & Pengadaan)
        $totalItems = Item::count();
        $totalStockUnits = (int) Item::sum('stok');
        $totalSuppliers = Supplier::count();
        $lowStockItems = Item::with('supplier')
            ->whereColumn('stok', '<=', 'stok_minimum')
            ->orderBy('stok')
            ->get();

        $totalInventoryValue = (int) Item::selectRaw('COALESCE(SUM(stok * harga_satuan), 0) as total')
            ->value('total');

        $totalInUnits = (int) StockTransaction::where('jenis', 'masuk')->sum('jumlah');
        $totalOutUnits = (int) StockTransaction::where('jenis', 'keluar')->sum('jumlah');

        $categoryStats = Item::select('kategori', DB::raw('COUNT(*) as jenis_count'), DB::raw('SUM(stok) as total_stok'))
            ->groupBy('kategori')
            ->orderByDesc('total_stok')
            ->get();

        $recentTransactions = StockTransaction::with(['item', 'user'])
            ->latest('tanggal_transaksi')
            ->latest('id')
            ->take(6)
            ->get();

        return view('dashboard', compact(
            'totalItems',
            'totalStockUnits',
            'totalSuppliers',
            'lowStockItems',
            'totalInventoryValue',
            'totalInUnits',
            'totalOutUnits',
            'categoryStats',
            'recentTransactions'
        ));
    }
}
