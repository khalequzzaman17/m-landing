<?php

namespace App\Controllers;

use App\Models\Category;
use App\Models\Link;
use Core\Controller;

class LinkController extends Controller
{
    private Link $links;
    private Category $categories;

    public function __construct()
    {
        $this->links = new Link();
        $this->categories = new Category();
    }

    public function index(): void
    {
        $this->requireAuth();
        $search = mb_substr(trim((string)($_GET['q'] ?? '')), 0, 100);
        $this->view('admin/links/index', [
            'pagination' => $this->links->paginate((int)($_GET['page'] ?? 1), 10, $search ?: null),
            'search' => $search,
        ], 'layouts/admin');
    }

    public function create(): void
    {
        $this->requireAuth();
        $this->view('admin/links/form', [
            'link' => null,
            'categories' => $this->categories->ordered(),
            'errors' => errors(),
        ], 'layouts/admin');
    }

    public function store(): void
    {
        $this->requireAuth();
        $data = $this->validate();
        $this->links->create($data);
        flash('success', 'Link created.');
        redirect('/admin/links');
    }

    public function edit(int $id): void
    {
        $this->requireAuth();
        $link = $this->links->find($id);
        if (!$link) {
            redirect('/admin/links');
        }

        $this->view('admin/links/form', [
            'link' => $link,
            'categories' => $this->categories->ordered(),
            'errors' => errors(),
        ], 'layouts/admin');
    }

    public function update(int $id): void
    {
        $this->requireAuth();
        if (!$this->links->find($id)) {
            flash('error', 'Link not found.');
            redirect('/admin/links');
        }

        $this->links->update($id, $this->validate());
        flash('success', 'Link updated.');
        redirect('/admin/links');
    }

    public function destroy(int $id): void
    {
        $this->requireAuth();
        if ($this->links->find($id)) {
            $this->links->delete($id);
            flash('success', 'Link deleted.');
        }
        redirect('/admin/links');
    }

    public function toggleStatus(int $id): void
    {
        $this->requireAuth();
        if ($this->links->find($id)) {
            $this->links->toggle($id, 'status');
        }
        redirect('/admin/links');
    }

    public function toggleFeatured(int $id): void
    {
        $this->requireAuth();
        if ($this->links->find($id)) {
            $this->links->toggle($id, 'is_featured');
        }
        redirect('/admin/links');
    }

    public function visit(int $id): void
    {
        $bucket = 'redirect:' . client_ip();
        if (!rate_limit_check($bucket, 60, 60)) {
            render_error(429, 'Too many requests', 'Please wait a moment before opening another link.');
            return;
        }
        rate_limit_hit($bucket, 60);

        $link = $this->links->find($id);
        if (!$link || (int)$link['status'] !== 1) {
            render_error(404, 'Link not found', 'The selected link is not available.');
            return;
        }

        $safeUrl = validate_http_url((string)$link['url']);
        if ($safeUrl === null) {
            render_error(400, 'Invalid destination', 'This link does not point to a valid http or https URL.');
            return;
        }

        $link['url'] = $safeUrl;
        $this->links->incrementClicks($id);
        $this->view('redirect/show', ['link' => $link]);
    }

    private function validate(): array
    {
        $title = trim((string)($_POST['title'] ?? ''));
        $rawUrl = trim((string)($_POST['url'] ?? ''));
        $rawCategoryId = $_POST['category_id'] ?? '';
        $categoryId = $rawCategoryId !== '' ? (int)$rawCategoryId : null;
        $errors = [];

        if ($title === '' || mb_strlen($title) > 160) {
            $errors['title'] = 'Title is required and must be under 160 characters.';
        }

        $safeUrl = validate_http_url($rawUrl);
        if ($safeUrl === null || strlen($safeUrl) > 2048) {
            $errors['url'] = 'A valid http or https URL is required.';
        }

        if ($categoryId !== null && ($categoryId < 1 || !$this->categories->find($categoryId))) {
            $errors['category_id'] = 'Selected category does not exist.';
        }

        if ($errors) {
            back_with($_POST, $errors);
        }

        return [
            'title' => $title,
            'url' => $safeUrl,
            'category_id' => $categoryId,
            'icon' => safe_icon((string)($_POST['icon'] ?? 'link')),
            'is_featured' => (int)(($_POST['is_featured'] ?? '0') === '1'),
            'status' => (int)(($_POST['status'] ?? '0') === '1'),
        ];
    }
}
