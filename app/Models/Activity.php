<?php

namespace App\Models;

use App\Core\Model;

class Activity extends Model
{
    private $table = 'activities';

    public function log($userId, $action, $description, $ip = '')
    {
        $this->db->insert($this->table, [
            'user_id' => (int)$userId,
            'action' => $action,
            'description' => $description,
            'ip_address' => $ip ?: ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function getRecent($limit)
    {
        return $this->db->fetchAll(
            "SELECT a.*, u.name as user_name FROM `$this->table` a LEFT JOIN users u ON a.user_id=u.id ORDER BY a.created_at DESC LIMIT ?",
            [(int)$limit]
        );
    }

    public function getByUser($userId, $limit)
    {
        return $this->db->fetchAll("SELECT * FROM `$this->table` WHERE user_id=? ORDER BY created_at DESC LIMIT ?", [(int)$userId, (int)$limit]);
    }
}
