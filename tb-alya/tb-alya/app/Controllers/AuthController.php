<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\{Auth, Flash, View};

final class AuthController
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            redirect('/');
        }
        View::render('auth/login', ['title' => 'Masuk'], 'bare');
    }

    public function login(): void
    {
        $ok = Auth::attempt(trim((string) ($_POST['username'] ?? '')), (string) ($_POST['password'] ?? ''));

        if (!$ok) {
            Flash::error('Nama pengguna atau kata sandi salah.');
            redirect('login');
        }
        redirect('/');
    }

    public function logout(): void
    {
        Auth::logout();
        redirect('login');
    }
}
