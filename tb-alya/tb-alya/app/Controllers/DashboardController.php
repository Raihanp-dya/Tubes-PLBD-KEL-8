<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Repositories\{BarangRepo, PembelianRepo, PenjualanRepo};

final class DashboardController
{
    public function index(): void
    {
        $penjualan = new PenjualanRepo();
        $pembelian = new PembelianRepo();
        $barang    = new BarangRepo();

        $today = tanggal(0);
        $days  = array_map('tanggal', [6, 5, 4, 3, 2, 1, 0]);

        $jual = $penjualan->totalHarian($days[0], $today);
        $beli = $pembelian->totalHarian($days[0], $today);

        View::render('dashboard/index', [
            'title'      => 'Dashboard',
            'today'      => $today,
            'hariIni'    => $penjualan->ringkasan($today, $today),
            'jumlahLow'  => $barang->jumlahMenipis(),
            'menipis'    => $barang->menipis(6),
            'terlaris'   => $penjualan->terlaris(4),
            'transaksi'  => $penjualan->terbaru(4),
            'pembelian'  => $pembelian->terbaru(3),
            'series'     => array_map(fn (string $d) => [
                'tgl'  => $d,
                'jual' => (int) ($jual[$d] ?? 0),
                'beli' => (int) ($beli[$d] ?? 0),
            ], $days),
        ]);
    }
}
