<?php
declare(strict_types=1);

namespace App\Services;

use App\Repositories\BarangRepo;
use DomainException;

/** Penyesuaian stok (stock opname) bila stok fisik berbeda dari catatan. */
final class StokService
{
    public function __construct(private BarangRepo $barang = new BarangRepo()) {}

    /** @return array<string, mixed> data barang setelah disesuaikan */
    public function sesuaikan(int $id, mixed $stokFisik): array
    {
        $b = $this->barang->find($id) ?? throw new DomainException('Barang tidak ditemukan.');

        if (!is_string($stokFisik) || !ctype_digit($stokFisik)) {
            throw new DomainException('Isi stok fisik yang benar.');
        }

        $this->barang->setStok($id, (int) $stokFisik);
        return $b;
    }
}
