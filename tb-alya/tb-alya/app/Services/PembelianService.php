<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Database as DB;
use App\Repositories\{BarangRepo, PembelianRepo};
use DomainException;
use Throwable;

/** Aturan bisnis pembelian dari supplier: stok bertambah, harga beli terbaru tercatat. */
final class PembelianService
{
    public function __construct(
        private BarangRepo $barang = new BarangRepo(),
        private PembelianRepo $pembelian = new PembelianRepo(),
    ) {}

    /**
     * @param array<int, array{id: mixed, jml: mixed, harga: mixed}> $rows
     * @throws DomainException
     */
    public function buat(string $supplier, string $noNota, array $rows, int $userId): int
    {
        $supplier = trim($supplier);
        if ($supplier === '') {
            throw new DomainException('Isi nama supplier terlebih dahulu.');
        }

        $lines = [];
        foreach ($rows as $r) {
            $id    = (int) ($r['id'] ?? 0);
            $jml   = (int) ($r['jml'] ?? 0);
            $harga = $r['harga'] ?? null;
            if ($id < 1 || $jml < 1 || !is_numeric($harga) || $harga < 0) {
                throw new DomainException('Isi jumlah dan harga beli dengan benar.');
            }
            $lines[] = [$id, $jml, (int) round((float) $harga)];
        }
        if (!$lines) {
            throw new DomainException('Belum ada barang pada nota ini.');
        }

        $pdo = DB::pdo();
        $pdo->beginTransaction();
        try {
            $total = 0;
            foreach ($lines as [$id, $jml, $harga]) {
                $this->barang->find($id) ?? throw new DomainException('Barang tidak ditemukan.');
                $total += $jml * $harga;
            }

            $pembelianId = $this->pembelian->insert(date('Y-m-d'), $userId, potong($supplier, 100), potong(trim($noNota), 50), $total);
            foreach ($lines as [$id, $jml, $harga]) {
                $this->pembelian->insertItem($pembelianId, $id, $jml, $harga);
                $this->barang->tambahStok($id, $jml, $harga);
            }

            $pdo->commit();
            return $pembelianId;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}
