<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\{Auth, Flash, View};
use App\Repositories\{BarangRepo, PembelianRepo};
use App\Services\PembelianService;
use DomainException;

final class PembelianController
{
    public function index(): void
    {
        $barang = new BarangRepo();

        // Isian form yang gagal disimpan dikembalikan agar tidak diketik ulang.
        $old = $_SESSION['old_pembelian'] ?? [];
        unset($_SESSION['old_pembelian']);
        $rows = json_decode((string) ($old['rows'] ?? '[]'), true) ?: [];

        // Tautan "Restock" dari dashboard: ?restock=ID mengisi satu baris otomatis.
        if (!$old && isset($_GET['restock']) && ($b = $barang->find((int) $_GET['restock']))) {
            $rows = [[
                'id'    => (int) $b['id'],
                'jml'   => max(1, $b['stok_min'] * 2 - $b['stok']),
                'harga' => (int) $b['harga_beli'],
            ]];
        }

        View::render('pembelian/index', [
            'title'    => 'Pembelian',
            'scripts'  => ['pembelian.js'],
            'barang'   => $barang->semua(),
            'riwayat'  => (new PembelianRepo())->terbaru(50),
            'supplier' => $old['supplier'] ?? '',
            'nota'     => $old['nota'] ?? '',
            'rowsJson' => json_encode($rows),
        ]);
    }

    public function simpan(): void
    {
        $rows = json_decode((string) ($_POST['rows'] ?? '[]'), true);

        try {
            (new PembelianService())->buat(
                (string) ($_POST['supplier'] ?? ''),
                (string) ($_POST['nota'] ?? ''),
                is_array($rows) ? $rows : [],
                Auth::id()
            );
        } catch (DomainException $e) {
            $_SESSION['old_pembelian'] = [
                'supplier' => (string) ($_POST['supplier'] ?? ''),
                'nota'     => (string) ($_POST['nota'] ?? ''),
                'rows'     => (string) ($_POST['rows'] ?? '[]'),
            ];
            Flash::error($e->getMessage());
            redirect('pembelian');
        }

        Flash::ok('Pembelian tersimpan. Stok sudah bertambah.');
        redirect('pembelian');
    }
}
