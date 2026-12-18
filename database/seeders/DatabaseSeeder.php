<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\StockTransaction;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::whereIn('email', [
            'admin@tkiti.ac.id',
            'staf@tkiti.ac.id',
            'admin.tkiti@gmail.com',
            'user.tkiti@gmail.com',
        ])->delete();

        $admin = User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Administrator Gudang TI',
                'username' => 'admin@gmail.com',
                'password' => Hash::make('123456'),
                'role' => 'admin',
                'unit_kerja' => 'Laboratorium TKITI',
            ]
        );

        $user = User::updateOrCreate(
            ['email' => 'user@gmail.com'],
            [
                'name' => 'Gian Faiq',
                'username' => 'user@gmail.com',
                'password' => Hash::make('123456'),
                'role' => 'user',
                'unit_kerja' => 'Peserta Magang TKITI',
            ]
        );

        $supNet = Supplier::updateOrCreate(
            ['kode_supplier' => 'SUP-TI-001'],
            [
                'nama_supplier' => 'PT Nusantara Jaringan Solusi',
                'kontak_person' => 'Budi Hartono',
                'telepon' => '0812-3456-7890',
                'email' => 'sales@nusantarajaringan.co.id',
                'kategori_produk' => 'Perangkat Jaringan & Kabel',
                'alamat' => 'Jl. Soekarno Hatta No. 142, Bandung',
            ]
        );

        $supSrv = Supplier::updateOrCreate(
            ['kode_supplier' => 'SUP-TI-002'],
            [
                'nama_supplier' => 'CV Enterprise Server Indonesia',
                'kontak_person' => 'Dewi Lestari',
                'telepon' => '0813-9876-5432',
                'email' => 'procurement@enterpriseserver.id',
                'kategori_produk' => 'Server, Storage & Rack',
                'alamat' => 'Jl. Mangga Dua Raya Blok C-12, Jakarta',
            ]
        );

        $supPc = Supplier::updateOrCreate(
            ['kode_supplier' => 'SUP-TI-003'],
            [
                'nama_supplier' => 'PT Kampus Digital Pratama',
                'kontak_person' => 'Agus Setiawan',
                'telepon' => '0821-5544-3322',
                'email' => 'cs@kampusdigital.co.id',
                'kategori_produk' => 'PC Workstation, Monitor & Periferal',
                'alamat' => 'Jl. Diponegoro No. 58, Yogyakarta',
            ]
        );

        $supPwr = Supplier::updateOrCreate(
            ['kode_supplier' => 'SUP-TI-004'],
            [
                'nama_supplier' => 'CV Daya Prima Elektrikal',
                'kontak_person' => 'Rina Kartika',
                'telepon' => '0856-7788-9900',
                'email' => 'order@dayaprima.id',
                'kategori_produk' => 'UPS, PDU & Baterai Cadangan',
                'alamat' => 'Jl. Ahmad Yani No. 89, Surabaya',
            ]
        );

        $itemsData = [
            [
                'kode_barang' => 'BRG-NET-001',
                'nama_barang' => 'Managed Switch 24-Port Gigabit PoE+',
                'kategori' => 'Jaringan',
                'merk_tipe' => 'MikroTik CRS328-24P-4S+RM',
                'supplier_id' => $supNet->id,
                'satuan' => 'Unit',
                'stok' => 6,
                'stok_minimum' => 2,
                'harga_satuan' => 6450000,
                'lokasi_rak' => 'Rak A-01 Gudang TKITI',
                'spesifikasi' => '24x Gigabit PoE-out, 4x 10G SFP+, Rackmount 1U',
            ],
            [
                'kode_barang' => 'BRG-NET-002',
                'nama_barang' => 'Kabel UTP Cat6 Outdoor Belden',
                'kategori' => 'Jaringan',
                'merk_tipe' => 'Belden 7814A Cat6 (305m)',
                'supplier_id' => $supNet->id,
                'satuan' => 'Roll',
                'stok' => 2,
                'stok_minimum' => 3,
                'harga_satuan' => 2150000,
                'lokasi_rak' => 'Rak A-03 Gudang TKITI',
                'spesifikasi' => '305 meter per box, Pure Copper 23 AWG',
            ],
            [
                'kode_barang' => 'BRG-NET-003',
                'nama_barang' => 'Access Point Wi-Fi 6 Dual-Band',
                'kategori' => 'Jaringan',
                'merk_tipe' => 'Ubiquiti UniFi U6 Pro',
                'supplier_id' => $supNet->id,
                'satuan' => 'Unit',
                'stok' => 8,
                'stok_minimum' => 3,
                'harga_satuan' => 2750000,
                'lokasi_rak' => 'Rak A-02 Gudang TKITI',
                'spesifikasi' => 'Wi-Fi 6 (802.11ax), 4x4 MU-MIMO, PoE+',
            ],
            [
                'kode_barang' => 'BRG-SRV-001',
                'nama_barang' => 'Server Rackmount Node Proxmox',
                'kategori' => 'Server',
                'merk_tipe' => 'Dell PowerEdge R650xs',
                'supplier_id' => $supSrv->id,
                'satuan' => 'Unit',
                'stok' => 3,
                'stok_minimum' => 1,
                'harga_satuan' => 48500000,
                'lokasi_rak' => 'Ruang Data Center Rak 02',
                'spesifikasi' => 'Intel Xeon Silver 4314, 64GB ECC, 2x 1.92TB Enterprise SSD',
            ],
            [
                'kode_barang' => 'BRG-KMP-001',
                'nama_barang' => 'SSD NVMe Enterprise 1TB',
                'kategori' => 'Komponen',
                'merk_tipe' => 'Kingston DC2000B 960GB M.2',
                'supplier_id' => $supSrv->id,
                'satuan' => 'Pcs',
                'stok' => 2,
                'stok_minimum' => 4,
                'harga_satuan' => 1950000,
                'lokasi_rak' => 'Lemari Komponen B-01',
                'spesifikasi' => 'PCIe Gen4 NVMe, Power-Loss Protection (PLP)',
            ],
            [
                'kode_barang' => 'BRG-PC-001',
                'nama_barang' => 'PC Praktikum Laboratorium',
                'kategori' => 'Komputer',
                'merk_tipe' => 'Lenovo ThinkCentre M70t Gen 4',
                'supplier_id' => $supPc->id,
                'satuan' => 'Unit',
                'stok' => 14,
                'stok_minimum' => 5,
                'harga_satuan' => 9800000,
                'lokasi_rak' => 'Gudang Lab TKITI Zona C',
                'spesifikasi' => 'Core i5-13500, RAM 16GB DDR4, SSD 512GB, Monitor 24" IPS',
            ],
            [
                'kode_barang' => 'BRG-PRF-001',
                'nama_barang' => 'Proyektor Ruang Kelas & Lab',
                'kategori' => 'Periferal',
                'merk_tipe' => 'Epson EB-E500 XGA 3300 Lumens',
                'supplier_id' => $supPc->id,
                'satuan' => 'Unit',
                'stok' => 5,
                'stok_minimum' => 2,
                'harga_satuan' => 5600000,
                'lokasi_rak' => 'Lemari Periferal C-02',
                'spesifikasi' => '3LCD Technology, HDMI/VGA, Garansi Lampu 1 Tahun',
            ],
            [
                'kode_barang' => 'BRG-UPS-001',
                'nama_barang' => 'UPS Backup Rack & Workstation 1500VA',
                'kategori' => 'Daya/UPS',
                'merk_tipe' => 'APC Smart-UPS SMC1500I',
                'supplier_id' => $supPwr->id,
                'satuan' => 'Unit',
                'stok' => 0,
                'stok_minimum' => 2,
                'harga_satuan' => 4850000,
                'lokasi_rak' => 'Rak D-01 Gudang Daya',
                'spesifikasi' => '1500VA / 900W, Pure Sine Wave, LCD Status Display',
            ],
        ];

        $items = [];
        foreach ($itemsData as $data) {
            $items[$data['kode_barang']] = Item::updateOrCreate(
                ['kode_barang' => $data['kode_barang']],
                $data
            );
        }

        $transactions = [
            [
                'kode_transaksi' => 'TRX-IN-2026-001',
                'item_id' => $items['BRG-NET-001']->id,
                'user_id' => $admin->id,
                'jenis' => 'masuk',
                'jumlah' => 8,
                'tanggal_transaksi' => '2026-11-12',
                'unit_tujuan' => 'Pengadaan PO PT Nusantara Jaringan Solusi',
                'nomor_referensi' => 'PO/TKITI/2026/041',
                'keterangan' => 'Pengadaan switch distribusi untuk peremajaan Lab Fakultas Teknik',
            ],
            [
                'kode_transaksi' => 'TRX-OUT-2026-001',
                'item_id' => $items['BRG-NET-001']->id,
                'user_id' => $user->id,
                'jenis' => 'keluar',
                'jumlah' => 2,
                'tanggal_transaksi' => '2026-11-18',
                'unit_tujuan' => 'Laboratorium Jaringan Lt. 3',
                'nomor_referensi' => 'BAST/LAB/2026/019',
                'keterangan' => 'Pemasangan switch baru untuk praktikum VLAN dan Routing',
            ],
            [
                'kode_transaksi' => 'TRX-IN-2026-002',
                'item_id' => $items['BRG-PC-001']->id,
                'user_id' => $admin->id,
                'jenis' => 'masuk',
                'jumlah' => 15,
                'tanggal_transaksi' => '2026-11-25',
                'unit_tujuan' => 'Pengadaan PO PT Kampus Digital Pratama',
                'nomor_referensi' => 'PO/TKITI/2026/052',
                'keterangan' => 'Batch pengadaan PC praktikum semester genap',
            ],
            [
                'kode_transaksi' => 'TRX-OUT-2026-002',
                'item_id' => $items['BRG-NET-002']->id,
                'user_id' => $user->id,
                'jenis' => 'keluar',
                'jumlah' => 1,
                'tanggal_transaksi' => '2026-12-02',
                'unit_tujuan' => 'Gedung Perpustakaan Lt. 2',
                'nomor_referensi' => 'REQ/TI/2026/108',
                'keterangan' => 'Penarikan jalur kabel Access Point area baca mahasiswa',
            ],
            [
                'kode_transaksi' => 'TRX-OUT-2026-003',
                'item_id' => $items['BRG-KMP-001']->id,
                'user_id' => $admin->id,
                'jenis' => 'keluar',
                'jumlah' => 2,
                'tanggal_transaksi' => '2026-12-06',
                'unit_tujuan' => 'Ruang Server Pusat (Cluster Proxmox)',
                'nomor_referensi' => 'BAST/DC/2026/033',
                'keterangan' => 'Upgrade storage boot mirror VM Proxmox',
            ],
        ];

        foreach ($transactions as $trx) {
            StockTransaction::updateOrCreate(
                ['kode_transaksi' => $trx['kode_transaksi']],
                $trx
            );
        }
    }
}
