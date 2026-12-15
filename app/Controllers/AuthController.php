<?php

namespace App\Controllers;

use App\Models\User;
use Core\Controller;

class AuthController extends Controller
{
    private const MAX_ATTEMPTS_PER_ACCOUNT = 5;
    private const MAX_ATTEMPTS_PER_IP = 15;
    private const WINDOW_SECONDS = 900;

    public function showLogin(): void
    {
        if (auth_check() && (auth_user()['role'] ?? '') === 'admin') {
            redirect('/admin');
        }

        $this->view('auth/login', ['errors' => errors()], 'layouts/auth');
    }

    public function login(): void
    {
        $ip = client_ip();
        $rawEmail = strtolower(trim((string)($_POST['email'] ?? '')));
        $email = filter_var($rawEmail, FILTER_VALIDATE_EMAIL);
        $password = (string)($_POST['password'] ?? '');

        $ipBucket = 'login:ip:' . $ip;
        $accountBucket = 'login:acct:' . $ip . ':' . ($email ?: 'invalid');

        if (!rate_limit_check($ipBucket, self::MAX_ATTEMPTS_PER_IP, self::WINDOW_SECONDS)
            || !rate_limit_check($accountBucket, self::MAX_ATTEMPTS_PER_ACCOUNT, self::WINDOW_SECONDS)) {
            render_error(429, 'Too many attempts', 'Too many login attempts. Please wait a few minutes and try again.');
            exit;
        }

        if (!$email || $password === '' || strlen($password) > 256) {
            rate_limit_hit($ipBucket, self::WINDOW_SECONDS);
            rate_limit_hit($accountBucket, self::WINDOW_SECONDS);
            flash('error', 'Invalid email or password.');
            back_with(['email' => $_POST['email'] ?? '']);
        }

        $userModel = new User();
        $user = $userModel->findByEmail($email);
        if (!$user || !password_verify($password, $user['password']) || ($user['role'] ?? '') !== 'admin') {
            rate_limit_hit($ipBucket, self::WINDOW_SECONDS);
            rate_limit_hit($accountBucket, self::WINDOW_SECONDS);
            flash('error', 'Invalid email or password.');
            back_with(['email' => $email]);
        }

        if (password_needs_rehash($user['password'], User::hashAlgorithm())) {
            $userModel->updatePassword((int)$user['id'], $password);
        }

        rate_limit_clear($ipBucket);
        rate_limit_clear($accountBucket);

        session_regenerate_id(true);
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        $_SESSION['_session_created_at'] = time();
        $_SESSION['_last_activity'] = time();
        $_SESSION['user'] = [
            'id' => (int)$user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];

        if ($password === 'password') {
            $_SESSION['force_password_change'] = true;
            flash('error', 'Default password detected. You must change your password before continuing.');
            redirect('/admin/password');
        }

        redirect('/admin');
    }

    public function logout(): void
    {
        destroy_session();
        redirect('/login');
    }
}
