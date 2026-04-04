<?php

class Adminhotel extends Controller
{
    private function requireHotelAdmin(): void
    {
        if (!auth_check('hotel_admin')) {
            set_flash('danger', 'Cần đăng nhập admin khách sạn.');
            $this->redirect('Adminhotel/login');
        }
    }

    private function uploadImage(string $field, string $folder): ?string
    {
        if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
            $tmp = $_FILES[$field]['tmp_name'];
            $name = time() . '_' . basename($_FILES[$field]['name']);
            $dest = _DIR_ROOT . '/public/assets/uploads/' . $folder . '/' . $name;
            if (move_uploaded_file($tmp, $dest)) {
                return $name;
            }
        }
        return null;
    }

    private function uploadMultiple(string $field, string $folder): array
    {
        $names = [];
        if (isset($_FILES[$field]) && isset($_FILES[$field]['name']) && is_array($_FILES[$field]['name'])) {
            foreach ($_FILES[$field]['name'] as $i => $filename) {
                if ($_FILES[$field]['error'][$i] === UPLOAD_ERR_OK) {
                    $tmp = $_FILES[$field]['tmp_name'][$i];
                    $name = time() . '_' . $i . '_' . basename($filename);
                    $dest = _DIR_ROOT . '/public/assets/uploads/' . $folder . '/' . $name;
                    if (move_uploaded_file($tmp, $dest)) {
                        $names[] = $name;
                    }
                }
            }
        }
        return $names;
    }

    public function login(): void
    {
        if (auth_check('hotel_admin')) {
            $this->redirect('Adminhotel/dashboard');
        }
        $_layout_inner = 'adminhotel/login';
        require_once _DIR_ROOT . '/app/views/layouts/page.php';
    }

    public function partnership(): void
    {
        $auth = auth();
        $targetUrl = '';
        $buttonText = '';
        $hasHotel = false;

        if ($auth) {
            $hotel = $this->model('HotelModel')->findByAdminHotelId((int)$auth['id']);
            if ($hotel) {
                $hasHotel = true;
            }
        }

        if (!$auth) {
            $targetUrl = site_url('Adminhotel/register');
            $buttonText = 'Tham gia hợp tác';
        } elseif ($hasHotel) {
            $targetUrl = site_url('Adminhotel/dashboard');
            $buttonText = 'Đi tới Dashboard';
        } else {
            // Logged in but NO hotel yet
            $targetUrl = site_url('Adminhotel/register');
            $buttonText = 'Đăng ký khách sạn';
        }

        $_layout_inner = 'adminhotel/partnership';
        require_once _DIR_ROOT . '/app/views/layouts/page.php';
    }

    public function register(): void
    {
        $auth = auth();
        if ($auth) {
            $hotel = $this->model('HotelModel')->findByAdminHotelId((int)$auth['id']);
            if ($hotel) {
                set_flash('info', 'Bạn đã có khách sạn trong hệ thống.');
                $this->redirect('Adminhotel/dashboard');
            }
        }
        
        $_layout_inner = 'adminhotel/register';
        require_once _DIR_ROOT . '/app/views/layouts/page.php';
    }

    public function dashboard(): void
    {
        $this->requireHotelAdmin();
        $aid = (int) auth()['id'];
        $hotel = $this->model('HotelModel')->findByAdminHotelId($aid);
        $bookings = [];
        $revenue = 0;
        if ($hotel) {
            $bookings = $this->model('BookingModel')->byHotel((int) $hotel['hotel_id']);
            $revenue = $this->model('BookingModel')->revenueByHotel((int) $hotel['hotel_id']);
        }
        $this->renderAdmin('adminhotel/dashboard', [
            'hotel' => $hotel,
            'bookings' => $bookings,
            'revenue' => $revenue,
        ]);
    }

    public function hotelEdit(): void
    {
        $this->requireHotelAdmin();
        $hotel = $this->model('HotelModel')->findByAdminHotelId((int) auth()['id']);
        if (!$hotel) {
            set_flash('danger', 'Chưa có khách sạn.');
            $this->redirect('Adminhotel/dashboard');
        }
        $hotelId = (int)$hotel['hotel_id'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $d = $_POST;
            
            // Cập nhật ward và địa chỉ chi tiết
            $d['address'] = trim($d['detailed_address'] ?? '');
            $d['ward'] = trim($d['ward'] ?? '');

            $img = $this->uploadImage('image', 'hotels');
            if ($img) $d['image'] = $img;
            $this->model('HotelModel')->update($hotelId, $d);

            // Cập nhật tiện ích
            $utilities = $d['utilities'] ?? [];
            $this->model('HotelModel')->updateHotelUtilities($hotelId, $utilities);

            // Gallery upload
            $gallery = $this->uploadMultiple('gallery', 'hotels');
            foreach ($gallery as $imgName) {
                $this->model('HotelModel')->addHotelImage($hotelId, $imgName);
            }

            // Remove gallery images
            if (!empty($d['remove_gallery'])) {
                foreach ($d['remove_gallery'] as $imgId) {
                    $this->model('HotelModel')->removeHotelImage($hotelId, (int)$imgId);
                }
            }

            set_flash('success', 'Đã cập nhật thông tin khách sạn.');
            $this->redirect('Adminhotel/hotelEdit');
        }

        $hotelImages = $this->model('HotelModel')->getHotelImages($hotelId);
        $allUtilities = $this->model('HotelModel')->getAllUtilities();
        $selectedUtilities = $this->model('HotelModel')->getHotelUtilityIds($hotelId);

        $this->renderAdmin('adminhotel/hotel_form', [
            'hotel' => $hotel,
            'hotelImages' => $hotelImages,
            'allUtilities' => $allUtilities,
            'selectedUtilities' => $selectedUtilities
        ]);
    }

    public function rooms(): void
    {
        $this->requireHotelAdmin();
        $hotel = $this->model('HotelModel')->findByAdminHotelId((int) auth()['id']);
        if (!$hotel) {
            set_flash('danger', 'Chưa có khách sạn.');
            $this->redirect('Adminhotel/dashboard');
        }
        $rooms = $this->model('RoomModel')->byHotel((int) $hotel['hotel_id']);
        $this->renderAdmin('adminhotel/rooms', ['hotel' => $hotel, 'rooms' => $rooms]);
    }

    public function roomAdd(): void
    {
        $this->requireHotelAdmin();
        $hotel = $this->model('HotelModel')->findByAdminHotelId((int) auth()['id']);
        if (!$hotel) {
            $this->redirect('Adminhotel/dashboard');
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $d = $_POST;
            $d['hotel_id'] = (int) $hotel['hotel_id'];
            $img = $this->uploadImage('image', 'rooms');
            if ($img) $d['image'] = $img;
            $roomId = $this->model('RoomModel')->create($d);

            // Multiple images
            $gallery = $this->uploadMultiple('gallery', 'rooms');
            foreach ($gallery as $imgName) {
                $this->model('RoomModel')->addRoomImage($roomId, $imgName);
            }

            $this->model('HotelModel')->refreshRoomCount((int) $hotel['hotel_id']);
            set_flash('success', 'Đã thêm loại phòng.');
            $this->redirect('Adminhotel/rooms');
        }
        $this->renderAdmin('adminhotel/room_form', ['hotel' => $hotel, 'room' => null, 'roomImages' => []]);
    }

    public function roomEdit($roomId): void
    {
        $this->requireHotelAdmin();
        $hotel = $this->model('HotelModel')->findByAdminHotelId((int) auth()['id']);
        $room = $this->model('RoomModel')->find((int) $roomId);
        if (!$hotel || !$room || (int) $room['hotel_id'] !== (int) $hotel['hotel_id']) {
            set_flash('danger', 'Không tìm thấy phòng.');
            $this->redirect('Adminhotel/rooms');
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $d = $_POST;
            $img = $this->uploadImage('image', 'rooms');
            if ($img) $d['image'] = $img;
            $this->model('RoomModel')->update((int) $roomId, $d);

            // Multiple images
            $gallery = $this->uploadMultiple('gallery', 'rooms');
            foreach ($gallery as $imgName) {
                $this->model('RoomModel')->addRoomImage((int)$roomId, $imgName);
            }

            // Remove gallery images
            if (!empty($d['remove_gallery'])) {
                foreach ($d['remove_gallery'] as $imgId) {
                    $this->model('RoomModel')->removeRoomImage((int)$roomId, (int)$imgId);
                }
            }

            $this->model('HotelModel')->refreshRoomCount((int) $hotel['hotel_id']);
            set_flash('success', 'Đã cập nhật phòng.');
            $this->redirect('Adminhotel/rooms');
        }
        $roomImages = $this->model('RoomModel')->getRoomImages((int)$roomId);
        $this->renderAdmin('adminhotel/room_form', ['hotel' => $hotel, 'room' => $room, 'roomImages' => $roomImages]);
    }

    public function roomDelete($roomId): void
    {
        $this->requireHotelAdmin();
        $hotel = $this->model('HotelModel')->findByAdminHotelId((int) auth()['id']);
        $room = $this->model('RoomModel')->find((int) $roomId);
        if (!$hotel || !$room || (int) $room['hotel_id'] !== (int) $hotel['hotel_id']) {
            $this->redirect('Adminhotel/rooms');
        }
        try {
            $this->model('RoomModel')->delete((int) $roomId);
            $this->model('HotelModel')->refreshRoomCount((int) $hotel['hotel_id']);
            set_flash('success', 'Đã xóa phòng.');
        } catch (Throwable $e) {
            set_flash('danger', 'Không xóa được (có thể còn đơn đặt).');
        }
        $this->redirect('Adminhotel/rooms');
    }

    public function bookings(): void
    {
        $this->requireHotelAdmin();
        $hotel = $this->model('HotelModel')->findByAdminHotelId((int) auth()['id']);
        if (!$hotel) {
            $this->redirect('Adminhotel/dashboard');
        }
        $list = $this->model('BookingModel')->byHotel((int) $hotel['hotel_id']);
        $this->renderAdmin('adminhotel/bookings', [
            'hotel' => $hotel,
            'bookings' => $list,
            'pageTitle' => 'Đơn đặt phòng',
        ]);
    }

    public function customers(): void
    {
        $this->requireHotelAdmin();
        $hotel = $this->model('HotelModel')->findByAdminHotelId((int) auth()['id']);
        if (!$hotel) {
            $this->redirect('Adminhotel/dashboard');
        }
        $list = $this->model('BookingModel')->byHotel((int) $hotel['hotel_id']);
        $this->renderAdmin('adminhotel/bookings', [
            'hotel' => $hotel,
            'bookings' => $list,
            'pageTitle' => 'Khách hàng (theo đơn đặt)',
        ]);
    }

    public function bookingStatus($bookingId, $statusId): void
    {
        $this->requireHotelAdmin();
        $hotel = $this->model('HotelModel')->findByAdminHotelId((int) auth()['id']);
        $b = $this->model('BookingModel')->find((int) $bookingId);
        if (!$hotel || !$b || (int) $b['hotel_id'] !== (int) $hotel['hotel_id']) {
            $this->redirect('Adminhotel/bookings');
        }
        $this->model('BookingModel')->updateStatus((int) $bookingId, (int) $statusId);
        set_flash('success', 'Đã cập nhật trạng thái đơn.');
        $this->redirect('Adminhotel/bookings');
    }
}
