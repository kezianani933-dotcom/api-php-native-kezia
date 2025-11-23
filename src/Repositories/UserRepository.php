<?php
namespace Src\Repositories;

use PDO;
use Src\Config\Database;

class UserRepository {
    private PDO $db;

    public function __construct(array $cfg) {
        $this->db = Database::conn($cfg);
    }

    public function paginate($page, $per, $sortBy = 'id', $sortOrder = 'DESC', $search = null) {
        $off = ($page - 1) * $per;

        $sql = 'SELECT id, name, email, role, created_at, updated_at FROM users';
        $countSql = 'SELECT COUNT(*) FROM users';

        $where = [];
        $params = [];
        if ($search) {
            $where[] = '(name LIKE ? OR email LIKE ?)';
            $params[] = "%$search%";
            $params[] = "%$search%";
        }
        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
            $countSql .= ' WHERE ' . implode(' AND ', $where);
        }

        $allowedSort = ['id', 'name', 'email', 'created_at', 'updated_at'];
        $sortBy = in_array($sortBy, $allowedSort) ? $sortBy : 'id';
        $sortOrder = strtoupper($sortOrder) === 'ASC' ? 'ASC' : 'DESC';
        $sql .= " ORDER BY $sortBy $sortOrder LIMIT :per OFFSET :off";

        $stmt = $this->db->prepare($countSql);
        $stmt->execute($params);
        $total = (int)$stmt->fetchColumn();

        $stmt = $this->db->prepare($sql);
        foreach ($params as $i => $param) {
            $stmt->bindValue($i + 1, $param);
        }
        $stmt->bindValue(':per', (int)$per, PDO::PARAM_INT);
        $stmt->bindValue(':off', (int)$off, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'data' => $stmt->fetchAll(),
            'meta' => [
                'total' => $total,
                'page' => $page,
                'per_page' => $per,
                'last_page' => max(1, (int)ceil($total / $per)),
                'sort_by' => $sortBy,
                'sort_order' => $sortOrder,
                'search' => $search
            ]
        ];
    }

    public function find($id) {
        $s = $this->db->prepare('SELECT id, name, email, role, created_at, updated_at FROM users WHERE id = ?');
        $s->execute([$id]);
        return $s->fetch();
    }

    public function create($name, $email, $hash, $role = 'user') {
        $this->db->beginTransaction();
        try {
            $s = $this->db->prepare('INSERT INTO users(name, email, password_hash, role, created_at, updated_at) VALUES(?, ?, ?, ?, NOW(), NOW())');
            $s->execute([$name, $email, $hash, $role]);
            $id = (int)$this->db->lastInsertId();
            $this->db->commit();
            return $this->find($id);
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function update($id, $name, $email, $role) {
        $s = $this->db->prepare('UPDATE users SET name = ?, email = ?, role = ?, updated_at = NOW() WHERE id = ?');
        $s->execute([$name, $email, $role, $id]);
        return $this->find($id);
    }

    public function delete($id) {
        $s = $this->db->prepare('DELETE FROM users WHERE id = ?');
        return $s->execute([$id]);
    }
}
