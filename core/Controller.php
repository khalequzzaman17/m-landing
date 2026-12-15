<?php

namespace Core;

class Controller
{
    protected function view(string $view, array $data = [], string $layout = 'layouts/app'): void
    {
        extract($data, EXTR_SKIP);
        $viewPath = dirname(__DIR__) . '/app/Views/' . $view . '.php';
        $layoutPath = dirname(__DIR__) . '/app/Views/' . $layout . '.php';

        if (!is_file($viewPath)) {
            throw new \RuntimeException("View not found: {$view}");
        }

        ob_start();
        require $viewPath;
        $content = ob_get_clean();

        require $layoutPath;
        unset($_SESSION['_old']);
    }

    protected function requireAuth(): void
    {
        $sessionUser = auth_user();
        if (!$sessionUser || ($sessionUser['role'] ?? '') !== 'admin') {
            if ($sessionUser) {
                destroy_session();
            }
            redirect('/login');
        }

        $dbUser = (new \App\Models\User())->find((int)($sessionUser['id'] ?? 0));
        if (!$dbUser || ($dbUser['role'] ?? '') !== 'admin') {
            destroy_session();
            redirect('/login');
        }
    }
}
