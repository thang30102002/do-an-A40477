<?php
$isHotel = auth_check('hotel_admin');
$isSys = auth_check('system_admin');
$current_url = $_SERVER['REQUEST_URI'];

function is_active($path) {
    global $current_url;
    return strpos($current_url, $path) !== false ? 'active' : '';
}
?>
<div class="nav flex-column gap-1">
<?php if ($isHotel): ?>
    <a class="hh-admin-nav-link <?= is_active('Adminhotel/dashboard') ?>" href="<?= htmlspecialchars(site_url('Adminhotel/dashboard')) ?>">
        <i class="fa fa-th-large"></i> Tổng quan
    </a>
    <a class="hh-admin-nav-link <?= is_active('Adminhotel/hotelEdit') ?>" href="<?= htmlspecialchars(site_url('Adminhotel/hotelEdit')) ?>">
        <i class="fa fa-building"></i> Thông tin khách sạn
    </a>
    <a class="hh-admin-nav-link <?= is_active('Adminhotel/rooms') ?>" href="<?= htmlspecialchars(site_url('Adminhotel/rooms')) ?>">
        <i class="fa fa-bed"></i> Quản lý loại phòng
    </a>
    <a class="hh-admin-nav-link <?= is_active('Adminhotel/bookings') ?>" href="<?= htmlspecialchars(site_url('Adminhotel/bookings')) ?>">
        <i class="fa fa-calendar-check-o"></i> Đơn đặt phòng
    </a>
    <a class="hh-admin-nav-link <?= is_active('Adminhotel/customers') ?>" href="<?= htmlspecialchars(site_url('Adminhotel/customers')) ?>">
        <i class="fa fa-users"></i> Khách hàng
    </a>
    
    <div class="mt-4 pt-4 border-top border-white border-opacity-10">
        <a class="hh-admin-nav-link text-white-50" href="<?= htmlspecialchars(site_url('Home/index')) ?>">
            <i class="fa fa-arrow-left small"></i> Trang công khai
        </a>
    </div>
<?php elseif ($isSys): ?>
    <a class="hh-admin-nav-link <?= is_active('Adminsystem/dashboard') ?>" href="<?= htmlspecialchars(site_url('Adminsystem/dashboard')) ?>">
        <i class="fa fa-tachometer"></i> Dashboard Tổng
    </a>
    <a class="hh-admin-nav-link <?= is_active('Adminsystem/users') ?>" href="<?= htmlspecialchars(site_url('Adminsystem/users')) ?>">
        <i class="fa fa-user-circle"></i> Người dùng hệ thống
    </a>
    <a class="hh-admin-nav-link <?= is_active('Adminsystem/hotelAdmins') ?>" href="<?= htmlspecialchars(site_url('Adminsystem/hotelAdmins')) ?>">
        <i class="fa fa-user-md"></i> Quản lý đối tác
    </a>
    <a class="hh-admin-nav-link <?= is_active('Adminsystem/bookings') ?>" href="<?= htmlspecialchars(site_url('Adminsystem/bookings')) ?>">
        <i class="fa fa-list-alt"></i> Tất cả đơn đặt
    </a>
    
    <div class="mt-4 pt-4 border-top border-white border-opacity-10">
        <a class="hh-admin-nav-link text-white-50" href="<?= htmlspecialchars(site_url('Home/index')) ?>">
            <i class="fa fa-arrow-left small"></i> Trang công khai
        </a>
    </div>
<?php endif; ?>
</div>
