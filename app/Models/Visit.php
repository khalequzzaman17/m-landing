<?php

namespace App\Models;

use Core\Model;

class Visit extends Model
{
    protected string $table = 'visits';
    protected array $fillable = ['visitor_id', 'path', 'ip_address', 'user_agent'];

    public function record(string $path): void
    {
        if (str_starts_with($path, '/admin') || str_starts_with($path, '/install') || str_starts_with($path, '/login') || str_starts_with($path, '/logout')) {
            return;
        }

        try {
            $this->create([
                'visitor_id' => visitor_id(),
                'path' => $path,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
                'user_agent' => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 500),
            ]);
        } catch (\Throwable $e) {
            error_log('Visit tracking failed: ' . $e->getMessage());
        }
    }

    public function totalVisits(): int
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM visits')->fetchColumn();
    }

    public function totalVisitors(): int
    {
        return (int)$this->db->query('SELECT COUNT(DISTINCT visitor_id) FROM visits')->fetchColumn();
    }

    public function lastDays(int $days = 14): array
    {
        $stmt = $this->db->prepare(
            'SELECT DATE(created_at) AS visit_date,
                    COUNT(*) AS visits,
                    COUNT(DISTINCT visitor_id) AS visitors
             FROM visits
             WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL :days DAY)
             GROUP BY DATE(created_at)
             ORDER BY visit_date ASC'
        );
        $stmt->bindValue('days', $days - 1, \PDO::PARAM_INT);
        $stmt->execute();

        $rows = [];
        foreach ($stmt->fetchAll() as $row) {
            $rows[$row['visit_date']] = [
                'visits' => (int)$row['visits'],
                'visitors' => (int)$row['visitors'],
            ];
        }

        $labels = [];
        $visits = [];
        $visitors = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-{$i} days"));
            $labels[] = date('M j', strtotime($date));
            $visits[] = $rows[$date]['visits'] ?? 0;
            $visitors[] = $rows[$date]['visitors'] ?? 0;
        }

        return compact('labels', 'visits', 'visitors');
    }
}
