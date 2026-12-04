<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database as DB;

final class BarangRepo
{
    private const SELECT = 'SELECT b.*, k.nama AS kategori FROM barang b JOIN kategori k ON k.id = b.kategori_id';

    /**
     * Daftar barang dengan pencarian, filter, dan urutan opsional.
     * Parameter default mempertahankan perilaku lama (urut id), sehingga
     * pemanggil lain seperti Kasir dan Pembelian tidak terpengaruh.
     */
    public function semua(
        string $q = '',
        string $status = '',
        int $kategoriId = 0,
        string $urut = ''
    ): array {
        $where = [];
        $params = [];

        if ($q !== '') {
            $like = '%' . $q . '%';
            $where[] = '(b.nama LIKE ? OR b.kode LIKE ?)';
            $params[] = $like;
            $params[] = $like;
        }

        if ($kategoriId > 0) {
            $where[] = 'b.kategori_id = ?';
            $params[] = $kategoriId;
        }

        // Definisi status harus sama dengan helper status_stok().
        switch ($status) {
            case 'habis':
                $where[] = 'b.stok <= 0';
                break;
            case 'menipis':
                $where[] = 'b.stok > 0 AND b.stok <= b.stok_min';
                break;
            case 'aman':
                $where[] = 'b.stok > b.stok_min';
                break;
        }

        // Whitelist urutan: nilai tak dikenal jatuh ke urutan id.
        $order = match ($urut) {
            'stok_asc'  => 'b.stok ASC, b.nama ASC',
            'stok_desc' => 'b.stok DESC, b.nama ASC',
            'nama'      => 'b.nama ASC',
            default     => 'b.id',
        };

        $sql = self::SELECT;
        if ($where !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY ' . $order;

        return DB::all($sql, $params);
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
