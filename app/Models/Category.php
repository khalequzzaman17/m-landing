<?php

namespace App\Models;

use Core\Model;

class Category extends Model
{
    protected string $table = 'categories';
    protected array $fillable = ['name', 'slug', 'sort_order'];

    public function ordered(): array
    {
        return $this->all('sort_order ASC, name ASC');
    }

    public function orderedWithCounts(): array
    {
        $sql = 'SELECT categories.*, COUNT(links.id) AS link_count
                FROM categories
                LEFT JOIN links ON links.category_id = categories.id AND links.status = 1
                GROUP BY categories.id
                ORDER BY categories.sort_order ASC, categories.name ASC';
        return $this->db->query($sql)->fetchAll();
    }

    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM categories WHERE slug = :slug LIMIT 1');
        $stmt->execute(['slug' => $slug]);
        return $stmt->fetch() ?: null;
    }

    public function slugExists(string $slug, ?int $ignoreId = null): bool
    {
        if ($ignoreId !== null) {
            $stmt = $this->db->prepare('SELECT 1 FROM categories WHERE slug = :slug AND id != :id LIMIT 1');
            $stmt->execute(['slug' => $slug, 'id' => $ignoreId]);
        } else {
            $stmt = $this->db->prepare('SELECT 1 FROM categories WHERE slug = :slug LIMIT 1');
            $stmt->execute(['slug' => $slug]);
        }

        return (bool)$stmt->fetchColumn();
    }
}
