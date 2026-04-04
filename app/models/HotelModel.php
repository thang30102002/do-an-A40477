<?php

class HotelModel
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::conn();
    }

    public function search(string $q, string $city, int $stars = 0, int $minPrice = 0, int $maxPrice = 0): array
    {
        $sql = 'SELECT h.* FROM hotel h WHERE 1=1';
        $params = [];
        if ($city !== '') {
            $sql .= ' AND h.city LIKE ?';
            $params[] = '%' . $city . '%';
        }
        if ($q !== '') {
            $sql .= ' AND (h.hotel_name LIKE ? OR h.address LIKE ? OR h.city LIKE ?)';
            $like = '%' . $q . '%';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }
        if ($stars > 0) {
            $sql .= ' AND h.number_star = ?';
            $params[] = $stars;
        }
        if ($minPrice > 0) {
            $sql .= ' AND h.price_min >= ?';
            $params[] = $minPrice;
        }
        if ($maxPrice > 0) {
            $sql .= ' AND h.price_min <= ?';
            $params[] = $maxPrice;
        }

        $sql .= ' ORDER BY h.hotel_id DESC';
        $st = $this->db->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM hotel WHERE hotel_id = ? LIMIT 1');
        $st->execute([$id]);
        $r = $st->fetch();
        return $r ?: null;
    }

    public function findByAdminHotelId(int $adminHotelId): ?array
    {
        $st = $this->db->prepare('SELECT * FROM hotel WHERE admin_hotel_id = ? LIMIT 1');
        $st->execute([$adminHotelId]);
        $r = $st->fetch();
        return $r ?: null;
    }

    public function utilities(int $hotelId): array
    {
        $st = $this->db->prepare(
            'SELECT u.* FROM utilities u
             INNER JOIN hotel_utilities hu ON hu.utilities_id = u.id
             WHERE hu.hotel_id = ?'
        );
        $st->execute([$hotelId]);
        return $st->fetchAll();
    }

    public function create(int $adminHotelId, array $d): int
    {
        $st = $this->db->prepare(
            'INSERT INTO hotel (hotel_name, hotel_number_phone, city, ward, address, number_star, price_min, default_price, information, admin_hotel_id, number_type_rooms, image)
             VALUES (?,?,?,?,?,?,?,?,?,?,0,?)'
        );
        $st->execute([
            $d['hotel_name'],
            $d['hotel_number_phone'] ?? '',
            $d['city'] ?? '',
            $d['ward'] ?? '',
            $d['address'] ?? '',
            (int) ($d['number_star'] ?? 3),
            (int) ($d['price_min'] ?? 0),
            (int) ($d['default_price'] ?? 0),
            $d['information'] ?? '',
            $adminHotelId,
            $d['image'] ?? null,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $hotelId, array $d): void
    {
        $st = $this->db->prepare(
            'UPDATE hotel SET hotel_name=?, hotel_number_phone=?, city=?, ward=?, address=?, number_star=?, price_min=?, default_price=?, information=?, image=?
             WHERE hotel_id=?'
        );
        $st->execute([
            $d['hotel_name'],
            $d['hotel_number_phone'] ?? '',
            $d['city'] ?? '',
            $d['ward'] ?? '',
            $d['address'] ?? '',
            (int) ($d['number_star'] ?? 3),
            (int) ($d['price_min'] ?? 0),
            (int) ($d['default_price'] ?? 0),
            $d['information'] ?? '',
            $d['image'] ?? ($d['old_image'] ?? null),
            $hotelId,
        ]);
    }

    public function getAllUtilities(): array
    {
        return $this->db->query('SELECT * FROM utilities')->fetchAll();
    }

    public function updateHotelUtilities(int $hotelId, array $utilityIds): void
    {
        // Xóa các tiện ích cũ
        $stDel = $this->db->prepare('DELETE FROM hotel_utilities WHERE hotel_id = ?');
        $stDel->execute([$hotelId]);

        // Thêm mới
        if (!empty($utilityIds)) {
            $stIns = $this->db->prepare('INSERT INTO hotel_utilities (hotel_id, utilities_id) VALUES (?, ?)');
            foreach ($utilityIds as $uid) {
                $stIns->execute([$hotelId, (int)$uid]);
            }
        }
    }

    public function getHotelUtilityIds(int $hotelId): array
    {
        $st = $this->db->prepare('SELECT utilities_id FROM hotel_utilities WHERE hotel_id = ?');
        $st->execute([$hotelId]);
        return $st->fetchAll(PDO::FETCH_COLUMN, 0);
    }

    public function refreshRoomCount(int $hotelId): void
    {
        $st = $this->db->prepare('UPDATE hotel SET number_type_rooms = (SELECT COUNT(*) FROM rooms WHERE hotel_id = ?) WHERE hotel_id = ?');
        $st->execute([$hotelId, $hotelId]);
    }

    public function all(): array
    {
        return $this->db->query('SELECT * FROM hotel ORDER BY hotel_id DESC')->fetchAll();
    }

    public function getHotelImages(int $hotelId): array
    {
        $st = $this->db->prepare('SELECT * FROM hotel_images WHERE hotel_id = ? ORDER BY id ASC');
        $st->execute([$hotelId]);
        return $st->fetchAll();
    }

    public function addHotelImage(int $hotelId, string $image): void
    {
        $st = $this->db->prepare('INSERT INTO hotel_images (hotel_id, image) VALUES (?, ?)');
        $st->execute([$hotelId, $image]);
    }

    public function removeHotelImage(int $hotelId, int $imageId): void
    {
        $st = $this->db->prepare('DELETE FROM hotel_images WHERE hotel_id = ? AND id = ?');
        $st->execute([$hotelId, $imageId]);
    }
}
