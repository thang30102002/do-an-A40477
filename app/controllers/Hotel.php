<?php

class Hotel extends Controller
{
    public function search(): void
    {
        $q = trim($_GET['q'] ?? '');
        $city = trim($_GET['city'] ?? '');
        $stars = (int)($_GET['stars'] ?? 0);
        $minPrice = (int)($_GET['min_price'] ?? 0);
        $maxPrice = (int)($_GET['max_price'] ?? 0);

        $hotels = $this->model('HotelModel')->search($q, $city, $stars, $minPrice, $maxPrice);
        $this->renderLayout('hotel/search_results', [
            'hotels' => $hotels,
            'q' => $q,
            'city' => $city,
            'stars' => $stars,
            'minPrice' => $minPrice,
            'maxPrice' => $maxPrice,
        ]);
    }

    public function detail($hotelId): void
    {
        $id = (int) $hotelId;
        $hotel = $this->model('HotelModel')->find($id);
        if (!$hotel) {
            $this->redirect('Home/index');
        }
        $rooms = $this->model('RoomModel')->byHotel($id);
        
        // Lấy ảnh cho từng phòng
        foreach ($rooms as &$room) {
            $room['gallery'] = $this->model('RoomModel')->getRoomImages((int)$room['room_id']);
        }

        $utilities = $this->model('HotelModel')->utilities($id);
        $reviews = $this->model('ReviewModel')->byHotel($id);
        $gallery = $this->model('HotelModel')->getHotelImages($id);
        $this->renderLayout('hotel/detail', [
            'hotel' => $hotel,
            'rooms' => $rooms,
            'utilities' => $utilities,
            'reviews' => $reviews,
            'gallery' => $gallery,
        ]);
    }
}
