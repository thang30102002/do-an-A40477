<?php

class RoomModel
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::conn();
    }

    public function byHotel(int $hotelId): array
    {
        $st = $this->db->prepare('SELECT * FROM rooms WHERE hotel_id = ? ORDER BY room_id');
        $st->execute([$hotelId]);
        return $st->fetchAll();
    }

    public function find(int $roomId): ?array
    {
        $st = $this->db->prepare(
            'SELECT r.*, h.hotel_name, h.city FROM rooms r INNER JOIN hotel h ON h.hotel_id = r.hotel_id WHERE r.room_id = ? LIMIT 1'
        );
        $st->execute([$roomId]);
        $r = $st->fetch();
        return $r ?: null;
    }

    public function create(array $d): int
    {
        $st = $this->db->prepare(
            'INSERT INTO rooms (hotel_id, room_name, information, quantity_client, price_night, room_width, type_bed, taxes_and_feeds, number_rooms, image)
             VALUES (?,?,?,?,?,?,?,?,?,?)'
        );
        $rw = $d['room_width'] ?? null;
        $rw = ($rw !== '' && $rw !== null) ? (float) $rw : null;
        $st->execute([
            (int) $d['hotel_id'],
            $d['room_name'],
            $d['information'] ?? '',
            (int) ($d['quantity_client'] ?? 2),
            (int) $d['price_night'],
            $rw,
            $d['type_bed'] ?? '',
            (int) ($d['taxes_and_feeds'] ?? 0),
            (int) ($d['number_rooms'] ?? 1),
            $d['image'] ?? null,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $roomId, array $d): void
    {
        $st = $this->db->prepare(
            'UPDATE rooms SET room_name=?, information=?, quantity_client=?, price_night=?, room_width=?, type_bed=?, taxes_and_feeds=?, number_rooms=?, image=?
             WHERE room_id=?'
        );
        $rw = $d['room_width'] ?? null;
        $rw = ($rw !== '' && $rw !== null) ? (float) $rw : null;
        $st->execute([
            $d['room_name'],
            $d['information'] ?? '',
            (int) ($d['quantity_client'] ?? 2),
            (int) $d['price_night'],
            $rw,
            $d['type_bed'] ?? '',
            (int) ($d['taxes_and_feeds'] ?? 0),
            (int) ($d['number_rooms'] ?? 1),
            $d['image'] ?? ($d['old_image'] ?? null),
            $roomId,
        ]);
    }

    public function delete(int $roomId): void
    {
        $st = $this->db->prepare('DELETE FROM rooms WHERE room_id = ?');
        $st->execute([$roomId]);
    }

    public function getRoomImages(int $roomId): array
    {
        $st = $this->db->prepare('SELECT * FROM room_images WHERE room_id = ? ORDER BY id ASC');
        $st->execute([$roomId]);
        return $st->fetchAll();
    }

    public function addRoomImage(int $roomId, string $image): void
    {
        $st = $this->db->prepare('INSERT INTO room_images (room_id, image) VALUES (?, ?)');
        $st->execute([($roomId), $image]);
    }

    public function removeRoomImage(int $roomId, int $imageId): void
    {
        $st = $this->db->prepare('DELETE FROM room_images WHERE room_id = ? AND id = ?');
        $st->execute([$roomId, $imageId]);
    }
}
