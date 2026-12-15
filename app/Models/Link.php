<?php

namespace App\Models;

use Core\Model;

class Link extends Model
{
    protected string $table = 'links';
    protected array $fillable = ['title', 'url', 'category_id', 'icon', 'is_featured', 'status', 'clicks'];

    public function publicLinks(?int $categoryId = null, ?string $search = null): array
    {
        $sql = 'SELECT links.*, categories.name AS category_name, categories.slug AS category_slug
                FROM links
                LEFT JOIN categories ON categories.id = links.category_id
                WHERE links.status = 1';
        $params = [];

        if ($categoryId) {
            $sql .= ' AND links.category_id = :category_id';
            $params['category_id'] = $categoryId;
        }

        if ($search) {
            $sql .= ' AND links.title LIKE :search';
            $params['search'] = '%' . $search . '%';
        }

        $sql .= ' ORDER BY links.is_featured DESC, categories.sort_order ASC, links.title ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function paginate(int $page = 1, int $perPage = 10, ?string $search = null): array
    {
        $page = max(1, $page);
        $offset = ($page - 1) * $perPage;
        $where = '';
        $params = [];

        if ($search !== null && $search !== '') {
            $where = 'WHERE links.title LIKE :search OR links.url LIKE :search';
            $params['search'] = '%' . $search . '%';
        }

        $countStmt = $this->db->prepare("SELECT COUNT(*) FROM links {$where}");
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();

        $stmt = $this->db->prepare(
            "SELECT links.*, categories.name AS category_name
             FROM links
             LEFT JOIN categories ON categories.id = links.category_id
             {$where}
             ORDER BY links.created_at DESC
             LIMIT :limit OFFSET :offset"
        );
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value, \PDO::PARAM_STR);
        }
        $stmt->bindValue('limit', $perPage, \PDO::PARAM_INT);
        $stmt->bindValue('offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();

        return [
            'items' => $stmt->fetchAll(),
            'page' => $page,
            'pages' => max(1, (int)ceil($total / $perPage)),
            'total' => $total,
        ];
    }

    public function topLinks(int $limit = 5): array
    {
        $stmt = $this->db->prepare(
            'SELECT links.*, categories.name AS category_name
             FROM links
             LEFT JOIN categories ON categories.id = links.category_id
             ORDER BY links.clicks DESC, links.title ASC
             LIMIT :limit'
        );
        $stmt->bindValue('limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function incrementClicks(int $id): void
    {
        $stmt = $this->db->prepare('UPDATE links SET clicks = clicks + 1 WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public function totalClicks(): int
    {
        return (int)$this->db->query('SELECT COALESCE(SUM(clicks), 0) FROM links')->fetchColumn();
    }

    public function toggle(int $id, string $column): void
    {
        if (!in_array($column, ['status', 'is_featured'], true)) {
            throw new \InvalidArgumentException('Invalid toggle column.');
        }
        $stmt = $this->db->prepare("UPDATE links SET {$column} = 1 - {$column} WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}
