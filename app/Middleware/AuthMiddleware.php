<?php

namespace App\Middleware;

use App\Models\User;

class AuthMiddleware
{
    public function handle(): void
    {
        $sessionUser = auth_user();
        if (!$sessionUser || ($sessionUser['role'] ?? '') !== 'admin') {
            if ($sessionUser) {
                destroy_session();
            }
            redirect('/login');
        }

        $dbUser = (new User())->find((int)($sessionUser['id'] ?? 0));
        if (!$dbUser || ($dbUser['role'] ?? '') !== 'admin') {
            destroy_session();
            redirect('/login');
        }

        $path = current_path();
        if (!empty($_SESSION['force_password_change']) && $path !== '/admin/password' && $path !== '/logout') {
            flash('error', 'Please update your default password before accessing the dashboard.');
            redirect('/admin/password');
        }
    }
}
