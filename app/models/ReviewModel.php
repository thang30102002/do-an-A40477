<?php

class ReviewModel
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::conn();
    }

    public function byHotel(int $hotelId): array
    {
        $st = $this->db->prepare(
            'SELECT r.*, CONCAT(u.name, " ", IFNULL(u.surname, "")) as user_name FROM reviews r
             INNER JOIN users u ON u.user_id = r.user_id
             WHERE r.hotel_id = ? ORDER BY r.review_id DESC'
        );
        $st->execute([$hotelId]);
        return $st->fetchAll();
    }

    public function create(int $userId, int $hotelId, string $comment, int $rating): void
    {
        $st = $this->db->prepare(
            'INSERT INTO reviews (user_id, hotel_id, coment, review_date, rating) VALUES (?,?,?,?,?)'
        );
        $st->execute([$userId, $hotelId, $comment, date('Y-m-d'), $rating]);
    }
}
