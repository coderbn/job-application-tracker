<?php

namespace App\Models;

use App\Core\Model;

class Application extends Model
{
    public function getRecentForUser(int $userId): array|false
    {
        $sql = "SELECT 
                    applications.id,
                    applications.company,
                    applications.job_title,
                    statuses.name AS status_name
                FROM applications
                JOIN statuses ON applications.status_id = statuses.id
                WHERE applications.user_id = ?
                ORDER BY applications.applied_date DESC
                LIMIT 5";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function getStatsForUser(int $userId): array|false
    {
        $sql = "SELECT 
                    COUNT(*) AS total,
                    COALESCE(SUM(CASE WHEN statuses.name = 'Interview' THEN 1 ELSE 0 END), 0) AS interviews,
                    COALESCE(SUM(CASE WHEN statuses.name = 'Offer' THEN 1 ELSE 0 END), 0) AS offers,
                    COALESCE(SUM(CASE WHEN statuses.name = 'Rejected' THEN 1 ELSE 0 END), 0) AS rejected
                FROM applications
                JOIN statuses ON applications.status_id = statuses.id
                WHERE applications.user_id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetch();
    }

    public function getStatusBreakdownForUser(int $userId): array|false
    {
        $sql = "SELECT 
                    statuses.name AS status_name,
                    COUNT(*) AS count
                FROM applications
                JOIN statuses ON applications.status_id = statuses.id
                WHERE applications.user_id = ?
                GROUP BY statuses.name";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
}