<?php
declare(strict_types=1);

// Membaca .env (format INI sederhana). Salin .env.example menjadi .env lalu sesuaikan.
$env = is_file(BASE_PATH . "/.env") ? (parse_ini_file(BASE_PATH . "/.env") ?: []) : [];

return [
    "app" => [
        "debug"    => ($env["APP_DEBUG"] ?? "0") === "1",
        "timezone" => "Asia/Makassar", // WITA, Balikpapan
    ],
    "db" => [
        "host" => $env["DB_HOST"] ?? "127.0.0.1",
        "port" => $env["DB_PORT"] ?? "3306",
        "name" => $env["DB_NAME"] ?? "tb_alya",
        "user" => $env["DB_USER"] ?? "root",
        "pass" => $env["DB_PASS"] ?? "",
    ],
];
