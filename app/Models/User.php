<?php

namespace App\Models;

use App\Core\Model;

class User extends Model
{
    private $table = 'users';

    public function findByEmail($email)
    {
        return $this->db->fetch("SELECT * FROM `$this->table` WHERE email=? LIMIT 1", [$email]);
    }

    public function find($id)
    {
        return $this->db->fetch("SELECT id, name, email, role, status, last_login, created_at FROM `$this->table` WHERE id=? LIMIT 1", [(int)$id]);
    }

    public function getAll($page, $perPage, $search, $role)
    {
        $where = ['1=1'];
        $params = [];
        if ($search !== '') {
            $where[] = "(name LIKE ? OR email LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }
        if ($role !== '') {
            $where[] = "role = ?";
            $params[] = $role;
        }

        $offset = ($page - 1) * $perPage;
        $whereClause = implode(' AND ', $where);
        return $this->db->fetchAll(
            "SELECT id, name, email, role, status, last_login, created_at FROM `$this->table` WHERE $whereClause ORDER BY created_at DESC LIMIT ? OFFSET ?",
            array_merge($params, [(int)$perPage, (int)$offset])
        );
    }

    public function getCount($search, $role)
    {
        $where = ['1=1'];
        $params = [];
        if ($search !== '') {
            $where[] = "(name LIKE ? OR email LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }
        if ($role !== '') {
            $where[] = "role = ?";
            $params[] = $role;
        }
        return (int)$this->db->fetchColumn("SELECT COUNT(*) FROM `$this->table` WHERE " . implode(' AND ', $where), $params);
    }

    public function create($name, $email, $password)
    {
        return $this->db->insert($this->table, [
            'name' => $name, 'email' => $email, 'password' => $password,
            'role' => 'user', 'status' => 'active',
            'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function updateRole($id, $role)
    {
        $this->db->query("UPDATE `$this->table` SET role=?, updated_at=? WHERE id=?", [$role, date('Y-m-d H:i:s'), (int)$id]);
    }

    public function updateStatus($id, $status)
    {
        $this->db->query("UPDATE `$this->table` SET status=?, updated_at=? WHERE id=?", [$status, date('Y-m-d H:i:s'), (int)$id]);
    }

    public function updateLoginActivity($userId, $ip)
    {
        $this->db->query("UPDATE `$this->table` SET last_login=?, last_ip=?, login_count=login_count+1 WHERE id=?", [date('Y-m-d H:i:s'), $ip, (int)$userId]);
    }

    public function delete($id)
    {
        $this->db->delete($this->table, "id=?", [(int)$id]);
    }

    public function getTopUsers($limit)
    {
        return $this->db->fetchAll("SELECT name, email, login_count FROM `$this->table` WHERE status='active' ORDER BY login_count DESC LIMIT ?", [(int)$limit]);
    }
}
