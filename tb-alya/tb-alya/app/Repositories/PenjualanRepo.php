<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database as DB;

final class PenjualanRepo
{
    public function insert(string $tanggal, int $userId, string $metode, int $total): int
    {
        DB::run('INSERT INTO penjualan (tanggal, user_id, metode, total) VALUES (?, ?, ?, ?)', [$tanggal, $userId, $metode, $total]);
        return DB::lastId();
    }

    public function insertItem(int $penjualanId, int $barangId, int $jml, int $hargaJual, int $hargaBeli): void
    {
        DB::run(
            'INSERT INTO penjualan_item (penjualan_id, barang_id, jml, harga_jual, harga_beli, subtotal) VALUES (?, ?, ?, ?, ?, ?)',
            [$penjualanId, $barangId, $jml, $hargaJual, $hargaBeli, $jml * $hargaJual]
        );
    }

    /** Satu penjualan lengkap dengan item (untuk nota). */
    public function find(int $id): ?array
    {
        $p = DB::one('SELECT p.*, u.nama AS kasir FROM penjualan p JOIN users u ON u.id = p.user_id WHERE p.id = ?', [$id]);
        if ($p === null) {
            return null;
        }
        $p['items'] = DB::all(
            'SELECT i.*, b.nama, b.satuan FROM penjualan_item i JOIN barang b ON b.id = i.barang_id WHERE i.penjualan_id = ? ORDER BY i.id',
            [$id]
        );
        return $p;
    }

    /** Ringkasan satu rentang tanggal: jumlah transaksi, total, laba kotor, total tunai, total digital. */
    public function ringkasan(string $dari, string $sampai): array
    {
        $r = DB::one(
            "SELECT COUNT(*) AS jml,
                    COALESCE(SUM(total), 0) AS total,
                    COALESCE(SUM(CASE WHEN metode = 'tunai'   THEN total END), 0) AS tunai,
                    COALESCE(SUM(CASE WHEN metode = 'digital' THEN total END), 0) AS digital
             FROM penjualan WHERE tanggal BETWEEN ? AND ?",
            [$dari, $sampai]
        );
        $r['laba'] = (int) DB::value(
            'SELECT COALESCE(SUM((i.harga_jual - i.harga_beli) * i.jml), 0)
             FROM penjualan_item i JOIN penjualan p ON p.id = i.penjualan_id
             WHERE p.tanggal BETWEEN ? AND ?',
            [$dari, $sampai]
        );
        return $r;
    }

    /** Total penjualan per tanggal: ['2026-11-26' => 123000, ...] */
    public function totalHarian(string $dari, string $sampai): array
    {
        $rows = DB::all('SELECT tanggal, SUM(total) AS total FROM penjualan WHERE tanggal BETWEEN ? AND ? GROUP BY tanggal', [$dari, $sampai]);
        return array_column($rows, 'total', 'tanggal');
    }

    public function terlaris(int $limit = 4): array
    {
        return DB::all(
            'SELECT b.nama, b.satuan, SUM(i.jml) AS jml
             FROM penjualan_item i JOIN barang b ON b.id = i.barang_id
             GROUP BY b.id, b.nama, b.satuan ORDER BY jml DESC LIMIT ' . $limit
        );
    }

    public function terbaru(int $limit = 4): array
    {
        return DB::all('SELECT p.*, u.nama AS kasir FROM penjualan p JOIN users u ON u.id = p.user_id ORDER BY p.id DESC LIMIT ' . $limit);
    }

    /** Daftar penjualan pada rentang tanggal beserta laba per nota. */
    public function rentang(string $dari, string $sampai): array
    {
        return DB::all(
            'SELECT p.*, u.nama AS kasir, COALESCE(SUM((i.harga_jual - i.harga_beli) * i.jml), 0) AS laba
             FROM penjualan p
             JOIN users u ON u.id = p.user_id
             LEFT JOIN penjualan_item i ON i.penjualan_id = p.id
             WHERE p.tanggal BETWEEN ? AND ?
             GROUP BY p.id, u.nama
             ORDER BY p.id DESC',
            [$dari, $sampai]
        );
    }
}
