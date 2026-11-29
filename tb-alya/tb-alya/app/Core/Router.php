<?php
declare(strict_types=1);

namespace App\Core;

/** Router sederhana: cocokkan METHOD + path, cek akses, cek CSRF, panggil controller. */
final class Router
{
    /** @var array<string, array<string, array{0: array, 1: string}>> */
    private array $routes = [];

    public function get(string $path, array $handler, string $access = 'auth'): void
    {
        $this->routes['GET'][$path] = [$handler, $access];
    }

    public function post(string $path, array $handler, string $access = 'auth'): void
    {
        $this->routes['POST'][$path] = [$handler, $access];
    }

    public function dispatch(string $method, string $path): void
    {
        $route = $this->routes[$method][$path] ?? null;
        if ($route === null) {
            $this->error(404, 'Halaman tidak ditemukan.');
        }

        [[$class, $action], $access] = $route;

        if ($access !== 'guest' && !Auth::check()) {
            redirect('login');
        }
        if ($access === 'pemilik' && !Auth::isOwner()) {
            $this->error(403, 'Halaman ini khusus pemilik.');
        }
        if ($method === 'POST' && !Csrf::verify()) {
            $this->error(419, 'Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.');
        }

        (new $class())->$action();
    }

    private function error(int $code, string $pesan): never
    {
        http_response_code($code);
        View::render('errors/error', ['code' => $code, 'pesan' => $pesan, 'title' => "Error $code"], Auth::check() ? 'main' : 'bare');
        exit;
    }
}
