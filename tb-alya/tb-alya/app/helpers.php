<?php
declare(strict_types=1);

// Fungsi bantu global. Dipakai di controller dan view.

/** Konfigurasi dengan notasi titik: config('db.host') */
function config(string $key, mixed $default = null): mixed
{
    static $cfg = null;
    $cfg ??= require BASE_PATH . '/config/config.php';
    $value = $cfg;
    foreach (explode('.', $key) as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return $default;
        }
        $value = $value[$part];
    }
    return $value;
}

/** Escape output HTML. Wajib untuk setiap data yang ditampilkan. */
function e(mixed $v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES, "UTF-8");
}

/** Format rupiah. Nilai uang disimpan sebagai integer rupiah. */
function rp(int|float|string $n): string
{
    return "Rp" . number_format((int) round((float) $n), 0, ",", ".");
}

/**
 * Status stok barang: Habis (<= 0), Menipis (<= stok_min), atau Aman.
 * Satu sumber logika agar label & warna badge konsisten di semua view.
 * @return array{label: string, badge: string, perlu_restock: bool}
 */
function status_stok(int|string $stok, int|string $stokMin): array
{
    $s = (int) $stok;
    $min = (int) $stokMin;
    if ($s <= 0) {
        return ["label" => "Habis", "badge" => "badge--habis", "perlu_restock" => true];
    }
    if ($s <= $min) {
        return ["label" => "Menipis", "badge" => "badge--low", "perlu_restock" => true];
    }
    return ["label" => "Aman", "badge" => "badge--ok", "perlu_restock" => false];
}

/** Potong teks ke $maks karakter (aman untuk UTF-8, tanpa ekstensi mbstring). */
function potong(string $s, int $maks): string
{
    preg_match('/^.{0,' . $maks . '}/su', $s, $m);
    return $m[0] ?? '';
}

function nomorNota(string $tanggal, int|string $id): string
{
    return "TBA-" . str_replace("-", "", $tanggal) . "-" . str_pad((string) $id, 4, "0", STR_PAD_LEFT);
}

/** Tanggal Y-m-d, mundur $hari hari dari hari ini. */
function tanggal(int $hari = 0): string
{
    return date("Y-m-d", strtotime("-{$hari} days"));
}

function base_url(): string
{
    return rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"])), "/");
}

function url(string $path = ""): string
{
    return base_url() . "/" . ltrim($path, "/");
}

function asset(string $path): string
{
    return url("assets/" . ltrim($path, "/"));
}

/** Path request saat ini, relatif terhadap folder aplikasi. Contoh: "/kasir" */
function current_path(): string
{
    $path = parse_url($_SERVER["REQUEST_URI"] ?? "/", PHP_URL_PATH) ?: "/";
    $base = base_url();
    if ($base !== "" && str_starts_with($path, $base)) {
        $path = substr($path, strlen($base));
    }
    return "/" . trim($path, "/");
}

function redirect(string $path): never
{
    header("Location: " . url($path));
    exit;
}

// Jembatan ke kelas Core, supaya view tidak perlu namespace.
function partial(string $name, array $data = []): void { \App\Core\View::partial($name, $data); }
function csrf_field(): string { return \App\Core\Csrf::field(); }
function flash_pull(): ?array { return \App\Core\Flash::pull(); }
function auth_user(): ?array { return \App\Core\Auth::user(); }
function is_owner(): bool { return \App\Core\Auth::isOwner(); }
