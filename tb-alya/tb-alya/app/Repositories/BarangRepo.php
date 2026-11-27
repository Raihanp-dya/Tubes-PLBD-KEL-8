<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database as DB;

final class BarangRepo
{
    private const SELECT = 'SELECT b.*, k.nama AS kategori FROM barang b JOIN kategori k ON k.id = b.kategori_id';

    public function semua(string $q = ''): array
    {
        if ($q === '') {
            return DB::all(self::SELECT . ' ORDER BY b.id');
        }
        $like = '%' . $q . '%';
        return DB::all(self::SELECT . ' WHERE b.nama LIKE ? OR b.kode LIKE ? ORDER BY b.id', [$like, $like]);
    }

    public function find(int $id): ?array
    {
        return DB::one(self::SELECT . ' WHERE b.id = ?', [$id]);
    }

    public function menipis(int $limit = 0): array
    {
        $sql = self::SELECT . ' WHERE b.stok <= b.stok_min ORDER BY b.id';
        if ($limit > 0) {
            $sql .= ' LIMIT ' . $limit; // int, aman diinterpolasi
        }
        return DB::all($sql);
    }

    public function jumlahMenipis(): int
    {
        return (int) DB::value('SELECT COUNT(*) FROM barang WHERE stok <= stok_min');
    }

    /** Kurangi stok secara atomik. False bila stok tidak cukup. */
    public function kurangiStok(int $id, int $jml): bool
    {
        return DB::run('UPDATE barang SET stok = stok - ? WHERE id = ? AND stok >= ?', [$jml, $id, $jml])->rowCount() === 1;
    }

    public function tambahStok(int $id, int $jml, int $hargaBeli): void
    {
        DB::run('UPDATE barang SET stok = stok + ?, harga_beli = ? WHERE id = ?', [$jml, $hargaBeli, $id]);
    }

    public function setStok(int $id, int $stok): void
    {
        DB::run('UPDATE barang SET stok = ? WHERE id = ?', [$stok, $id]);
    }
}
