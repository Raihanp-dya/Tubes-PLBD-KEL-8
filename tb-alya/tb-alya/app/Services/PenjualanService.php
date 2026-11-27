<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Database as DB;
use App\Repositories\{BarangRepo, PenjualanRepo};
use DomainException;
use Throwable;

/** Aturan bisnis penjualan. Harga SELALU diambil dari database, bukan dari browser. */
final class PenjualanService
{
    public function __construct(
        private BarangRepo $barang = new BarangRepo(),
        private PenjualanRepo $penjualan = new PenjualanRepo(),
    ) {}

    /**
     * @param array<int, array{id: mixed, jml: mixed}> $cart
     * @return int id penjualan
     * @throws DomainException bila input atau stok tidak valid
     */
    public function buat(array $cart, string $metode, int $userId): int
    {
        if (!in_array($metode, ['tunai', 'digital'], true)) {
            throw new DomainException('Metode bayar tidak valid.');
        }

        // Gabungkan baris duplikat, buang yang tidak valid.
        $qty = [];
        foreach ($cart as $row) {
            $id  = (int) ($row['id'] ?? 0);
            $jml = (int) ($row['jml'] ?? 0);
            if ($id > 0 && $jml > 0) {
                $qty[$id] = ($qty[$id] ?? 0) + $jml;
            }
        }
        if (!$qty) {
            throw new DomainException('Keranjang masih kosong.');
        }

        $pdo = DB::pdo();
        $pdo->beginTransaction();
        try {
            $lines = [];
            $total = 0;
            foreach ($qty as $id => $jml) {
                $b = $this->barang->find($id) ?? throw new DomainException('Barang tidak ditemukan.');
                if (!$this->barang->kurangiStok($id, $jml)) {
                    $sisa = $this->barang->find($id)['stok'];
                    throw new DomainException("Stok {$b['nama']} tidak cukup. Tersisa {$sisa} {$b['satuan']}.");
                }
                $lines[] = [$id, $jml, (int) $b['harga_jual'], (int) $b['harga_beli']];
                $total  += $jml * (int) $b['harga_jual'];
            }

            $penjualanId = $this->penjualan->insert(date('Y-m-d'), $userId, $metode, $total);
            foreach ($lines as [$id, $jml, $jual, $beli]) {
                $this->penjualan->insertItem($penjualanId, $id, $jml, $jual, $beli);
            }

            $pdo->commit();
            return $penjualanId;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}
