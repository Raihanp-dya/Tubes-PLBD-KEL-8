<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\{Flash, View};
use App\Repositories\BarangRepo;
use App\Services\StokService;
use DomainException;

final class StokController
{
    public function index(): void
    {
        $q = trim((string) ($_GET['q'] ?? ''));

        View::render('stok/index', [
            'title'  => 'Stok barang',
            'q'      => $q,
            'barang' => (new BarangRepo())->semua($q),
        ]);
    }

    public function opname(): void
    {
        $q = trim((string) ($_POST['q'] ?? ''));

        try {
            $b = (new StokService())->sesuaikan((int) ($_POST['id'] ?? 0), $_POST['stok_fisik'] ?? null);
            Flash::ok("Stok {$b['nama']} disesuaikan menjadi " . (int) $_POST['stok_fisik'] . '.');
        } catch (DomainException $e) {
            Flash::error($e->getMessage());
        }

        redirect('stok' . ($q !== '' ? '?q=' . urlencode($q) : ''));
    }
}
