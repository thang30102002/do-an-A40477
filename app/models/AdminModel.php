<?php

class AdminModel
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::conn();
    }

    public function findByEmail(string $email): ?array
    {
        $st = $this->db->prepare('
            SELECT u.*, u.user_id AS admin_id, r.role_name 
            FROM users u
            JOIN user_roles ur ON u.user_id = ur.user_id
            JOIN roles r ON ur.role_id = r.role_id
            WHERE u.email = ? AND r.role_name = "admin"
            LIMIT 1
        ');
        $st->execute([$email]);
        $r = $st->fetch();
        return $r ?: null;
    }
}
