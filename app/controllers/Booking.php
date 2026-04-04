<?php

class Booking extends Controller
{
    public function form($roomId): void
    {
        $room = $this->model('RoomModel')->find((int) $roomId);
        if (!$room) {
            set_flash('danger', 'Không tìm thấy phòng.');
            $this->redirect('Home/index');
        }
        $auth = auth();
        $gallery = $this->model('RoomModel')->getRoomImages((int) $roomId);
        $this->renderLayout('booking/form', ['room' => $room, 'auth' => $auth, 'gallery' => $gallery]);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('Home/index');
        }
        $roomId = (int) ($_POST['room_id'] ?? 0);
        $room = $this->model('RoomModel')->find($roomId);
        if (!$room) {
            set_flash('danger', 'Phòng không hợp lệ.');
            $this->redirect('Home/index');
        }
        $checkIn = $_POST['check_in_date'] ?? '';
        $checkOut = $_POST['check_out_date'] ?? '';
        $userName = trim($_POST['user_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['number_phone_user'] ?? '');
        $note = trim($_POST['note'] ?? '');
        if ($checkIn === '' || $checkOut === '' || $userName === '' || $email === '' || $phone === '') {
            set_flash('danger', 'Vui lòng điền đầy đủ thông tin.');
            $this->redirect('Booking/form/' . $roomId);
        }
        $t1 = strtotime($checkIn);
        $t2 = strtotime($checkOut);
        if ($t2 <= $t1) {
            set_flash('danger', 'Ngày trả phòng phải sau ngày nhận phòng.');
            $this->redirect('Booking/form/' . $roomId);
        }
        $nights = (int) ceil(($t2 - $t1) / 86400);
        $priceNight = (int) $room['price_night'];
        $tax = (int) $room['taxes_and_feeds'];
        $total = $nights * ($priceNight + $tax);
        $auth = auth();
        $userId = ($auth && ($auth['role'] ?? '') === 'customer') ? $auth['id'] : null;
        $bid = $this->model('BookingModel')->create([
            'room_id' => $roomId,
            'check_in_date' => $checkIn,
            'check_out_date' => $checkOut,
            'total_price' => $total,
            'note' => $note,
            'user_name' => $userName,
            'email' => $email,
            'number_phone_user' => $phone,
            'status' => 1,
            'user_id' => $userId,
        ]);
        $this->redirect('Booking/payment/' . $bid);
    }

    public function payment($bookingId): void
    {
        $b = $this->model('BookingModel')->find((int) $bookingId);
        if (!$b) {
            set_flash('danger', 'Không tìm thấy đơn.');
            $this->redirect('Home/index');
        }
        $this->renderLayout('booking/payment', ['booking' => $b]);
    }

    public function confirmPayment($bookingId): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('Home/index');
        }
        $id = (int) $bookingId;
        $b = $this->model('BookingModel')->find($id);
        if (!$b) {
            $this->redirect('Home/index');
        }
        $this->model('BookingModel')->updateStatus($id, 2);
        set_flash('success', 'Thanh toán mô phỏng thành công. Đơn đã được xác nhận.');
        $this->redirect('Hotel/detail/' . $b['hotel_id']);
    }
}
