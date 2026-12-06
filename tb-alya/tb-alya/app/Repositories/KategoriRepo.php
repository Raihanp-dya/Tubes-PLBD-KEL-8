<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database as DB;

final class KategoriRepo
{
    /** @return array<int, array<string, mixed>> */
    public function semua(): array
    {
        return DB::all('SELECT id, nama FROM kategori ORDER BY nama');
    }
}
