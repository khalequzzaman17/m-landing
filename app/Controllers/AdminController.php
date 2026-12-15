<?php

namespace App\Controllers;

use App\Models\Category;
use App\Models\Link;
use App\Models\User;
use App\Models\Visit;
use Core\Controller;

class AdminController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $days = (int)($_GET['days'] ?? 14);
        if (!in_array($days, [7, 14, 30, 90], true)) {
            $days = 14;
        }

        $links = new Link();
        $visits = new Visit();
        $this->view('admin/dashboard/index', [
            'totalLinks' => $links->count(),
            'totalCategories' => (new Category())->count(),
            'totalClicks' => $links->totalClicks(),
            'totalVisits' => $visits->totalVisits(),
            'totalVisitors' => $visits->totalVisitors(),
            'visitorStats' => $visits->lastDays($days),
            'days' => $days,
            'topLinks' => $links->topLinks(5),
            'recentLinks' => $links->paginate(1, 5)['items'],
        ], 'layouts/admin');
    }

    public function password(): void
    {
        $this->requireAuth();
        $this->view('admin/profile/password', ['errors' => errors()], 'layouts/admin');
    }

    public function updateProfile(): void
    {
        $this->requireAuth();
        $userId = (int)auth_user()['id'];
        $bucket = 'profile:' . $userId . ':' . client_ip();
        if (!rate_limit_check($bucket, 10, 900)) {
            render_error(429, 'Too many attempts', 'Too many profile update attempts. Please try again later.');
            exit;
        }

        $name = trim((string)($_POST['name'] ?? ''));
        $email = strtolower(trim((string)($_POST['email'] ?? '')));
        $errors = [];

        if ($name === '' || mb_strlen($name) > 120) {
            $errors['name'] = 'Name is required and must be under 120 characters.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
            $errors['email'] = 'A valid email address is required.';
        } else {
            $userModel = new User();
            $existing = $userModel->findByEmail($email);
            if ($existing && (int)$existing['id'] !== $userId) {
                $errors['email'] = 'This email address is already in use.';
            }
        }

        if ($errors) {
            rate_limit_hit($bucket, 900);
            back_with(['name' => $name, 'email' => $email], $errors);
        }

        $userModel ??= new User();
        $userModel->update($userId, ['name' => $name, 'email' => $email]);
        $_SESSION['user']['name'] = $name;
        $_SESSION['user']['email'] = $email;
        rate_limit_clear($bucket);

        flash('success', 'Profile updated successfully.');
        redirect('/admin/password');
    }

    public function updatePassword(): void
    {
        $this->requireAuth();
        $userId = (int)auth_user()['id'];
        $bucket = 'pwd:' . $userId . ':' . client_ip();
        if (!rate_limit_check($bucket, 5, 900)) {
            render_error(429, 'Too many attempts', 'Too many password change attempts. Please try again later.');
            exit;
        }

        $current = (string)($_POST['current_password'] ?? '');
        $password = (string)($_POST['password'] ?? '');
        $confirmation = (string)($_POST['password_confirmation'] ?? '');
        $errors = [];

        $userModel = new User();
        $user = $userModel->find($userId);

        if (!$user || !password_verify($current, $user['password'])) {
            rate_limit_hit($bucket, 900);
            $errors['current_password'] = 'Current password is incorrect.';
        }
        if (strlen($password) < 8 || strlen($password) > 256) {
            $errors['password'] = 'New password must be between 8 and 256 characters.';
        }
        if ($password === 'password') {
            $errors['password'] = 'You cannot reuse the default password.';
        }
        if ($password !== $confirmation) {
            $errors['password_confirmation'] = 'Password confirmation does not match.';
        }

        if ($errors) {
            back_with([], $errors);
        }

        rate_limit_clear($bucket);
        $userModel->updatePassword((int)$user['id'], $password);
        unset($_SESSION['force_password_change']);
        session_regenerate_id(true);
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        flash('success', 'Password changed successfully.');
        redirect('/admin/password');
    }
}
