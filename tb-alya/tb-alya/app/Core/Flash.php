<?php
declare(strict_types=1);

namespace App\Core;

/** Pesan satu kali tampil (sukses / galat) yang bertahan melewati redirect. */
final class Flash
{
    public static function ok(string $text): void    { $_SESSION['flash'] = ['type' => 'ok', 'text' => $text]; }
    public static function error(string $text): void { $_SESSION['flash'] = ['type' => 'error', 'text' => $text]; }

    public static function pull(): ?array
    {
        $f = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $f;
    }
}
