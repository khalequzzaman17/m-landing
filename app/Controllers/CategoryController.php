<?php

namespace App\Controllers;

use App\Models\Category;
use Core\Controller;
use PDOException;

class CategoryController extends Controller
{
    private Category $categories;

    public function __construct()
    {
        $this->categories = new Category();
    }

    public function index(): void
    {
        $this->requireAuth();
        $this->view('admin/categories/index', [
            'categories' => $this->categories->orderedWithCounts(),
        ], 'layouts/admin');
    }

    public function create(): void
    {
        $this->requireAuth();
        $this->view('admin/categories/form', ['category' => null, 'errors' => errors()], 'layouts/admin');
    }

    public function store(): void
    {
        $this->requireAuth();
        $data = $this->validate($id);
        try {
            $this->categories->create($data);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                back_with($_POST, ['slug' => 'This slug is already in use.']);
            }
            throw $e;
        }
        flash('success', 'Category created.');
        redirect('/admin/categories');
    }

    public function edit(int $id): void
    {
        $this->requireAuth();
        $category = $this->categories->find($id);
        if (!$category) {
            redirect('/admin/categories');
        }

        $this->view('admin/categories/form', ['category' => $category, 'errors' => errors()], 'layouts/admin');
    }

    public function update(int $id): void
    {
        $this->requireAuth();
        if (!$this->categories->find($id)) {
            flash('error', 'Category not found.');
            redirect('/admin/categories');
        }

        $data = $this->validate($id);
        try {
            $this->categories->update($id, $data);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                back_with($_POST, ['slug' => 'This slug is already in use.']);
            }
            throw $e;
        }
        flash('success', 'Category updated.');
        redirect('/admin/categories');
    }

    public function destroy(int $id): void
    {
        $this->requireAuth();
        if ($this->categories->find($id)) {
            $this->categories->delete($id);
            flash('success', 'Category deleted.');
        }
        redirect('/admin/categories');
    }

    private function validate(?int $ignoreId = null): array
    {
        $name = trim((string)($_POST['name'] ?? ''));
        $slug = strtolower(trim((string)($_POST['slug'] ?? ''))) ?: slugify($name);
        $errors = [];

        if ($name === '' || mb_strlen($name) > 120) {
            $errors['name'] = 'Name is required and must be under 120 characters.';
        }

        if (!preg_match('/^[a-z0-9-]+$/', $slug) || strlen($slug) > 140) {
            $errors['slug'] = 'Slug may contain lowercase letters, numbers, and dashes only.';
        } elseif ($this->categories->slugExists($slug, $ignoreId)) {
            $errors['slug'] = 'This slug is already in use.';
        }

        if ($errors) {
            back_with($_POST, $errors);
        }

        return [
            'name' => $name,
            'slug' => $slug,
            'sort_order' => (int)($_POST['sort_order'] ?? 0),
        ];
    }
}
