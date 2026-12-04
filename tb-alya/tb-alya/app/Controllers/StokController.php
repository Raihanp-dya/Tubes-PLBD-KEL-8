<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\{Flash, View};
use App\Repositories\{BarangRepo, KategoriRepo};
use App\Services\StokService;
use DomainException;

final class StokController
{
    public function index(): void
    {
        $q        = trim((string) ($_GET['q'] ?? ''));
        $status   = (string) ($_GET['status'] ?? '');
        $kategori = (int) ($_GET['kategori'] ?? 0);
        $urut     = (string) ($_GET['urut'] ?? '');

        // Whitelist nilai agar parameter asing tidak memengaruhi query.
        if (!in_array($status, ['', 'habis', 'menipis', 'aman'], true)) {
            $status = '';
        }
        if (!in_array($urut, ['', 'stok_asc', 'stok_desc', 'nama', 'id'], true)) {
            $urut = '';
        }
        if ($kategori < 0) {
            $kategori = 0;
        }

        View::render('stok/index', [
            'title'        => 'Stok barang',
            'q'            => $q,
            'status'       => $status,
            'kategori'     => $kategori,
            'urut'         => $urut,
            'kategoriList' => (new KategoriRepo())->semua(),
            // Halaman stok default diurutkan dari stok terendah.
            'barang'       => (new BarangRepo())->semua($q, $status, $kategori, $urut === '' ? 'stok_asc' : $urut),
        ]);
    }

    public function opname(): void
    {
        $q        = trim((string) ($_POST['q'] ?? ''));
        $status   = (string) ($_POST['status'] ?? '');
        $kategori = (int) ($_POST['kategori'] ?? 0);
        $urut     = (string) ($_POST['urut'] ?? '');

        try {
            $b = (new StokService())->sesuaikan((int) ($_POST['id'] ?? 0), $_POST['stok_fisik'] ?? null);
            Flash::ok("Stok {$b['nama']} disesuaikan menjadi " . (int) $_POST['stok_fisik'] . '.');
        } catch (DomainException $e) {
            Flash::error($e->getMessage());
        }

        // Pertahankan pencarian & filter setelah penyesuaian stok.
        $params = array_filter([
            'q'        => $q,
            'status'   => $status,
            'kategori' => $kategori,
            'urut'     => $urut,
        ], static fn ($v) => $v !== '' && $v !== 0);

        redirect('stok' . ($params !== [] ? '?' . http_build_query($params) : ''));
    }
}
