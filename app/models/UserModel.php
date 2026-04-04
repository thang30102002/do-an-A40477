<?php

class UserModel
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::conn();
    }

    public function findByEmail(string $email): ?array
    {
        // Join with roles to get user info and their first role (simplified)
        $st = $this->db->prepare('
            SELECT u.*, u.name AS user_name, r.role_name 
            FROM users u
            LEFT JOIN user_roles ur ON u.user_id = ur.user_id
            LEFT JOIN roles r ON ur.role_id = r.role_id
            WHERE u.email = ? LIMIT 1
        ');
        $st->execute([$email]);
        $r = $st->fetch();
        return $r ?: null;
    }

    public function findById(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM users WHERE user_id = ? LIMIT 1');
        $st->execute([$id]);
        $r = $st->fetch();
        return $r ?: null;
    }

    public function create(string $name, string $email, string $phone, string $passwordHash): int
    {
        $st = $this->db->prepare(
            'INSERT INTO users (name, email, number_phone, password) VALUES (?,?,?,?)'
        );
        $st->execute([$name, $email, $phone, $passwordHash]);
        $uid = (int) $this->db->lastInsertId();
        
        // Assign 'user_booking' role (ID 3)
        $this->db->prepare('INSERT INTO user_roles (user_id, role_id) VALUES (?, 3)')->execute([$uid]);
        
        return $uid;
    }

    public function all(): array
    {
        return $this->db->query('
            SELECT u.user_id, u.name, u.email, u.number_phone 
            FROM users u
            JOIN user_roles ur ON u.user_id = ur.user_id
            WHERE ur.role_id = 3
            ORDER BY u.user_id DESC
        ')->fetchAll();
    }

    public function delete(int $id): void
    {
        $st = $this->db->prepare('DELETE FROM users WHERE user_id = ?');
        $st->execute([$id]);
    }
}
