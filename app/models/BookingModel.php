<?php

class BookingModel
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::conn();
    }

    public function create(array $d): int
    {
        $st = $this->db->prepare(
            'INSERT INTO booking (room_id, check_in_date, check_out_date, total_price, note, user_name, email, number_phone_user, status, user_id)
             VALUES (?,?,?,?,?,?,?,?,?,?)'
        );
        $st->execute([
            (int) $d['room_id'],
            $d['check_in_date'],
            $d['check_out_date'],
            (int) $d['total_price'],
            $d['note'] ?? '',
            $d['user_name'],
            $d['email'],
            $d['number_phone_user'],
            (int) ($d['status'] ?? 1),
            $d['user_id'] !== null && $d['user_id'] !== '' ? (int) $d['user_id'] : null,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare(
            'SELECT b.*, r.room_name, r.hotel_id, h.hotel_name FROM booking b
             INNER JOIN rooms r ON r.room_id = b.room_id
             INNER JOIN hotel h ON h.hotel_id = r.hotel_id
             WHERE b.booking_id = ? LIMIT 1'
        );
        $st->execute([$id]);
        $r = $st->fetch();
        return $r ?: null;
    }

    public function byHotel(int $hotelId): array
    {
        $st = $this->db->prepare(
            'SELECT b.*, r.room_name, sb.name AS status_name FROM booking b
             INNER JOIN rooms r ON r.room_id = b.room_id
             LEFT JOIN status_booking sb ON sb.id = b.status
             WHERE r.hotel_id = ? ORDER BY b.booking_id DESC'
        );
        $st->execute([$hotelId]);
        return $st->fetchAll();
    }

    public function byUser(int $userId): array
    {
        $st = $this->db->prepare(
            'SELECT b.*, r.room_name, h.hotel_name, sb.name AS status_name FROM booking b
             INNER JOIN rooms r ON r.room_id = b.room_id
             INNER JOIN hotel h ON h.hotel_id = r.hotel_id
             LEFT JOIN status_booking sb ON sb.id = b.status
             WHERE b.user_id = ? ORDER BY b.booking_id DESC'
        );
        $st->execute([$userId]);
        return $st->fetchAll();
    }

    public function allWithHotel(): array
    {
        return $this->db->query(
            'SELECT b.*, r.room_name, h.hotel_name, sb.name AS status_name FROM booking b
             INNER JOIN rooms r ON r.room_id = b.room_id
             INNER JOIN hotel h ON h.hotel_id = r.hotel_id
             LEFT JOIN status_booking sb ON sb.id = b.status
             ORDER BY b.booking_id DESC'
        )->fetchAll();
    }

    public function updateStatus(int $bookingId, int $status): void
    {
        $st = $this->db->prepare('UPDATE booking SET status = ? WHERE booking_id = ?');
        $st->execute([$status, $bookingId]);
    }

    public function delete(int $bookingId): void
    {
        $st = $this->db->prepare('DELETE FROM booking WHERE booking_id = ?');
        $st->execute([$bookingId]);
    }

    public function revenueByHotel(int $hotelId): int
    {
        $st = $this->db->prepare(
            'SELECT COALESCE(SUM(b.total_price),0) FROM booking b
             INNER JOIN rooms r ON r.room_id = b.room_id
             WHERE r.hotel_id = ? AND b.status IN (2,3)'
        );
        $st->execute([$hotelId]);
        return (int) $st->fetchColumn();
    }

    public function revenueTotal(): int
    {
        return (int) $this->db->query(
            'SELECT COALESCE(SUM(total_price),0) FROM booking WHERE status IN (2,3)'
        )->fetchColumn();
    }

    public function countByStatus(): array
    {
        return $this->db->query(
            'SELECT sb.name, COUNT(*) c FROM booking b LEFT JOIN status_booking sb ON sb.id = b.status GROUP BY b.status, sb.name'
        )->fetchAll();
    }
}
