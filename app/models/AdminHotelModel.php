<?php

class AdminHotelModel
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::conn();
    }

    public function findByEmail(string $email): ?array
    {
        $st = $this->db->prepare('
            SELECT u.*, u.user_id AS admin_hotel_id, r.role_name 
            FROM users u
            JOIN user_roles ur ON u.user_id = ur.user_id
            JOIN roles r ON ur.role_id = r.role_id
            WHERE u.email = ? AND r.role_name = "admin_hotel"
            LIMIT 1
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

    public function create(string $email, string $phone, string $hash, string $surname, string $name): int
    {
        $st = $this->db->prepare(
            'INSERT INTO users (email, number_phone, password, surname, name) VALUES (?,?,?,?,?)'
        );
        $st->execute([$email, $phone, $hash, $surname, $name]);
        $uid = (int) $this->db->lastInsertId();
        
        // Assign 'admin_hotel' role (ID 2)
        $this->db->prepare('INSERT INTO user_roles (user_id, role_id) VALUES (?, 2)')->execute([$uid]);
        
        return $uid;
    }

    public function all(): array
    {
        return $this->db->query('
            SELECT u.user_id AS admin_hotel_id, u.email, u.number_phone, u.surname, u.name 
            FROM users u
            JOIN user_roles ur ON u.user_id = ur.user_id
            WHERE ur.role_id = 2
            ORDER BY u.user_id DESC
        ')->fetchAll();
    }

    public function delete(int $id): void
    {
        $st = $this->db->prepare('DELETE FROM users WHERE user_id = ?');
        $st->execute([$id]);
    }
}
