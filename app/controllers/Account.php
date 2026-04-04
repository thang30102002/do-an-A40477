<?php

class Account extends Controller
{
    public function __construct()
    {
        if (!auth_check('customer')) {
            set_flash('danger', 'Vui lòng đăng nhập để xem đơn đặt.');
            $this->redirect('Home/index');
        }
    }

    public function bookings(): void
    {
        $uid = (int) auth()['id'];
        $list = $this->model('BookingModel')->byUser($uid);
        $this->renderLayout('account/bookings', [
            'bookings' => $list,
            'pageTitle' => 'Đơn đặt của tôi'
        ]);
    }

    public function cancelBooking($id): void
    {
        $id = (int) $id;
        $uid = (int) auth()['id'];
        $b = $this->model('BookingModel')->find($id);
        if (!$b || (int) $b['user_id'] !== $uid) {
            $this->redirect('Account/bookings');
        }
        if ($b['status'] == 1 || $b['status'] == 2) {
            $this->model('BookingModel')->updateStatus($id, 4); // Cancel
            set_flash('success', 'Đã hủy đơn đặt.');
        } else {
            set_flash('danger', 'Không thể hủy đơn ở trạng thái này.');
        }
        $this->redirect('Account/bookings');
    }
}
