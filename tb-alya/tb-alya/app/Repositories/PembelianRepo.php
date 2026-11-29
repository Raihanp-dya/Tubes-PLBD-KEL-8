<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database as DB;

final class PembelianRepo
{
    public function insert(string $tanggal, int $userId, string $supplier, string $noNota, int $total): int
    {
        DB::run(
            'INSERT INTO pembelian (tanggal, user_id, supplier, no_nota, total) VALUES (?, ?, ?, ?, ?)',
            [$tanggal, $userId, $supplier, $noNota, $total]
        );
        return DB::lastId();
    }

    public function insertItem(int $pembelianId, int $barangId, int $jml, int $hargaBeli): void
    {
        DB::run(
            'INSERT INTO pembelian_item (pembelian_id, barang_id, jml, harga_beli, subtotal) VALUES (?, ?, ?, ?, ?)',
            [$pembelianId, $barangId, $jml, $hargaBeli, $jml * $hargaBeli]
        );
    }

    public function terbaru(int $limit = 3): array
    {
        return DB::all('SELECT * FROM pembelian ORDER BY id DESC LIMIT ' . $limit);
    }

    /** @return array{jml: int, total: int} */
    public function ringkasan(string $dari, string $sampai): array
    {
        return DB::one(
            'SELECT COUNT(*) AS jml, COALESCE(SUM(total), 0) AS total FROM pembelian WHERE tanggal BETWEEN ? AND ?',
            [$dari, $sampai]
        );
    }

    public function totalHarian(string $dari, string $sampai): array
    {
        $rows = DB::all('SELECT tanggal, SUM(total) AS total FROM pembelian WHERE tanggal BETWEEN ? AND ? GROUP BY tanggal', [$dari, $sampai]);
        return array_column($rows, 'total', 'tanggal');
    }
}
