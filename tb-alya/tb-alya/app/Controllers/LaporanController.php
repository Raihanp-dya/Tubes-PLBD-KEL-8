<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Repositories\{PembelianRepo, PenjualanRepo};
use DateTime;

final class LaporanController
{
    public function index(): void
    {
        $dari   = $this->tanggalValid($_GET['dari'] ?? null) ?? tanggal(6);
        $sampai = $this->tanggalValid($_GET['sampai'] ?? null) ?? tanggal(0);

        $penjualan = new PenjualanRepo();

        View::render('laporan/index', [
            'title'     => 'Laporan',
            'dari'      => $dari,
            'sampai'    => $sampai,
            'jual'      => $penjualan->ringkasan($dari, $sampai),
            'beli'      => (new PembelianRepo())->ringkasan($dari, $sampai),
            'transaksi' => $penjualan->rentang($dari, $sampai),
        ]);
    }

    private function tanggalValid(mixed $v): ?string
    {
        if (!is_string($v)) {
            return null;
        }
        $d = DateTime::createFromFormat('Y-m-d', $v);
        return $d && $d->format('Y-m-d') === $v ? $v : null;
    }
}
