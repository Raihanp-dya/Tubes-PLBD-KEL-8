<?php
declare(strict_types=1);

namespace App\Core;

use App\Repositories\BarangRepo;

/** Render file di /views ke dalam layout. */
final class View
{
    public static function render(string $view, array $data = [], string $layout = 'main'): void
    {
        $content = self::capture($view, $data);

        $shared = ['content' => $content];
        if ($layout === 'main') {
            $shared['lowCount'] = (new BarangRepo())->jumlahMenipis(); // lencana di menu Stok
        }

        echo self::capture('layouts/' . $layout, $shared + $data);
    }

    public static function partial(string $name, array $data = []): void
    {
        echo self::capture('partials/' . $name, $data);
    }

    private static function capture(string $name, array $data): string
    {
        extract($data, EXTR_SKIP);
        ob_start();
        require BASE_PATH . '/views/' . $name . '.php';
        return (string) ob_get_clean();
    }
}
