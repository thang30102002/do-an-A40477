<?php

class Adminsystem extends Controller
{
    private function requireAdmin(): void
    {
        if (!auth_check('system_admin')) {
            set_flash('danger', 'Cần đăng nhập admin hệ thống.');
            $this->redirect('Adminsystem/login');
        }
    }

    public function login(): void
    {
        if (auth_check('system_admin')) {
            $this->redirect('Adminsystem/dashboard');
        }
        $this->renderLayout('adminsystem/login', []);
    }

    public function dashboard(): void
    {
        $this->requireAdmin();
        $stats = $this->model('BookingModel')->countByStatus();
        $revenue = $this->model('BookingModel')->revenueTotal();
        $this->renderAdmin('adminsystem/dashboard', ['stats' => $stats, 'revenue' => $revenue]);
    }

    public function users(): void
    {
        $this->requireAdmin();
        $this->renderAdmin('adminsystem/users', ['users' => $this->model('UserModel')->all()]);
    }

    public function userDelete($id): void
    {
        $this->requireAdmin();
        $this->model('UserModel')->delete((int) $id);
        set_flash('success', 'Đã xóa tài khoản khách hàng.');
        $this->redirect('Adminsystem/users');
    }

    public function hotelAdmins(): void
    {
        $this->requireAdmin();
        $this->renderAdmin('adminsystem/hotel_admins', ['admins' => $this->model('AdminHotelModel')->all()]);
    }

    public function hotelAdminDelete($id): void
    {
        $this->requireAdmin();
        $this->model('AdminHotelModel')->delete((int) $id);
        set_flash('success', 'Đã xóa admin khách sạn.');
        $this->redirect('Adminsystem/hotelAdmins');
    }

    public function bookings(): void
    {
        $this->requireAdmin();
        $this->renderAdmin('adminsystem/bookings', ['bookings' => $this->model('BookingModel')->allWithHotel()]);
    }

    public function bookingDelete($id): void
    {
        $this->requireAdmin();
        $this->model('BookingModel')->delete((int) $id);
        set_flash('success', 'Đã xóa đơn đặt phòng.');
        $this->redirect('Adminsystem/bookings');
    }
}
