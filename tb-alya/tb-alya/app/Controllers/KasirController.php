<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\{Auth, Flash, View};
use App\Repositories\{BarangRepo, PenjualanRepo};
use App\Services\PenjualanService;
use DomainException;

final class KasirController
{
    public function index(): void
    {
        $clearCart = !empty($_SESSION['clear_cart']); // true setelah penjualan berhasil disimpan
        unset($_SESSION['clear_cart']);

        $lastId = $_SESSION['last_sale_id'] ?? null;

        View::render('kasir/index', [
            'title'     => 'Kasir',
            'scripts'   => ['kasir.js'],
            'barang'    => (new BarangRepo())->semua(),
            'last'      => $lastId ? (new PenjualanRepo())->find((int) $lastId) : null,
            'clearCart' => $clearCart,
        ]);
    }

    public function simpan(): void
    {
        $cart = json_decode((string) ($_POST['cart'] ?? '[]'), true);

        try {
            $id = (new PenjualanService())->buat(
                is_array($cart) ? $cart : [],
                (string) ($_POST['metode'] ?? ''),
                Auth::id()
            );
        } catch (DomainException $e) {
            Flash::error($e->getMessage());
            redirect('kasir');
        }

        $sale = (new PenjualanRepo())->find($id);
        $_SESSION['last_sale_id'] = $id;
        $_SESSION['clear_cart']   = true;
        Flash::ok('Penjualan ' . nomorNota($sale['tanggal'], $id) . ' tersimpan. Stok sudah dikurangi.');
        redirect('kasir');
    }
}
