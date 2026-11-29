<?php
declare(strict_types=1);

// Front controller: semua request masuk lewat sini.

define("BASE_PATH", dirname(__DIR__));

require BASE_PATH . "/app/helpers.php";

spl_autoload_register(function (string $class): void {
    $file = BASE_PATH . "/app/" . str_replace(["App\\", "\\"], ["", "/"], $class) . ".php";
    if (is_file($file)) {
        require $file;
    }
});

use App\Core\Router;
use App\Controllers\{AuthController, DashboardController, KasirController, StokController, PembelianController, LaporanController};

date_default_timezone_set(config("app.timezone"));
ini_set("display_errors", config("app.debug") ? "1" : "0");
ini_set("log_errors", "1");
ini_set("error_log", BASE_PATH . "/storage/logs/php-error.log");

set_exception_handler(function (Throwable $e): void {
    error_log((string) $e);
    http_response_code(500);
    echo config("app.debug") ? "<pre>" . e((string) $e) . "</pre>" : "Terjadi kesalahan pada server.";
});

session_set_cookie_params(["httponly" => true, "samesite" => "Lax"]);
session_start();

// Akses: guest = belum login, auth = semua yang login, pemilik = khusus pemilik
$router = new Router();
$router->get("/login",  [AuthController::class, "showLogin"], "guest");
$router->post("/login", [AuthController::class, "login"],     "guest");
$router->post("/logout",[AuthController::class, "logout"]);

$router->get("/",                [DashboardController::class, "index"]);
$router->get("/kasir",           [KasirController::class, "index"]);
$router->post("/kasir/simpan",   [KasirController::class, "simpan"]);
$router->get("/stok",            [StokController::class, "index"]);
$router->post("/stok/opname",    [StokController::class, "opname"]);
$router->get("/pembelian",       [PembelianController::class, "index"]);
$router->post("/pembelian/simpan",[PembelianController::class, "simpan"]);
$router->get("/laporan",         [LaporanController::class, "index"], "pemilik");

$router->dispatch($_SERVER["REQUEST_METHOD"], current_path());
