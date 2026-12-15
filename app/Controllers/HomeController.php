<?php

namespace App\Controllers;

use App\Models\Category;
use App\Models\Link;
use App\Models\Setting;
use Core\Controller;

class HomeController extends Controller
{
    public function index(): void
    {
        $this->render();
    }

    public function category(string $slug): void
    {
        if (!preg_match('/^[a-z0-9-]+$/', $slug)) {
            render_error(404, 'Category not found', 'The selected category does not exist.');
            return;
        }

        $category = (new Category())->findBySlug($slug);
        if (!$category) {
            render_error(404, 'Category not found', 'The selected category does not exist.');
            return;
        }

        $this->render($category);
    }

    private function render(?array $activeCategory = null): void
    {
        $search = mb_substr(trim((string)($_GET['q'] ?? '')), 0, 100);
        if ($search !== '') {
            $bucket = 'search:' . client_ip();
            if (!rate_limit_check($bucket, 60, 60)) {
                render_error(429, 'Too many requests', 'Too many search requests. Please wait a moment.');
                return;
            }
            rate_limit_hit($bucket, 60);
        }

        $categoryModel = new Category();
        $linkModel = new Link();
        $settings = new Setting();
        $template = $settings->get('site_template', 'modern');

        $previewTemplate = null;
        $requestedPreview = (string)($_GET['preview'] ?? '');
        if ($requestedPreview !== '' && auth_check() && (auth_user()['role'] ?? '') === 'admin' && array_key_exists($requestedPreview, Setting::TEMPLATES)) {
            $template = $requestedPreview;
            $previewTemplate = $requestedPreview;
        }

        $viewMap = [
            'modern' => 'home/index',
            'classic' => 'home/classic',
            'bento' => 'home/bento',
            'minimal' => 'home/minimal',
        ];
        $viewName = $viewMap[$template] ?? 'home/index';

        $supportChannel = [
            'enabled' => $settings->get('support_channel_enabled', '0') === '1',
            'label' => $settings->get('support_channel_label', 'Telegram Channel'),
            'url' => $settings->get('support_channel_url', ''),
        ];

        $this->view($viewName, [
            'categories' => $categoryModel->orderedWithCounts(),
            'links' => $linkModel->publicLinks($activeCategory['id'] ?? null, $search ?: null),
            'activeCategory' => $activeCategory,
            'search' => $search,
            'supportChannel' => $supportChannel,
            'previewTemplate' => $previewTemplate,
        ]);
    }
}
