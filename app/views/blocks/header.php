<?php
$a = auth();
$theme = asset_url('public/assets/clients/css/theme.css');
?>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= htmlspecialchars($theme) ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body class="hh-body">
<?php require _DIR_ROOT . '/app/views/blocks/flash.php'; ?>

<nav class="navbar navbar-expand-lg hh-navbar sticky-top" id="main-nav">
    <div class="container">
        <a class="navbar-brand hh-brand py-0 d-flex align-items-center gap-2" href="<?= htmlspecialchars(site_url('Home/index')) ?>">
            <div class="hh-logo-icon animate-float">H</div>
            <span class="fw-bold tracking-tight text-hh-secondary">Hotel Hive</span>
        </a>
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4 gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link active" href="<?= htmlspecialchars(site_url('Home/index')) ?>">Trang chủ</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= htmlspecialchars(site_url('Hotel/search')) ?>">Tìm khách sạn</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center gap-1" href="<?= htmlspecialchars(site_url('Adminhotel/partnership')) ?>">
                        <i class="fa fa-handshake-o small opacity-50"></i> Hợp tác
                    </a>
                </li>
            </ul>
            <div class="hh-nav-actions ms-lg-auto">
                <?php if (!$a): ?>
                    <button type="button" class="btn btn-hh-outline btn-sm px-3" id="show-login-form">Đăng nhập</button>
                    <button type="button" class="btn btn-hh-primary btn-sm px-4" id="show-register-form">Tham gia ngay</button>
                <?php else: ?>
                    <div class="dropdown">
                        <button class="btn btn-hh-outline btn-sm dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                            <i class="fa fa-user-circle-o fa-lg text-primary"></i>
                            <span><?= htmlspecialchars($a['name'] ?? 'Tài khoản') ?></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-2 mt-2 rounded-3">
                            <?php if (($a['role'] ?? '') === 'hotel_admin'): ?>
                                <li><a class="dropdown-item rounded-2 py-2" href="<?= htmlspecialchars(site_url('Adminhotel/dashboard')) ?>"><i class="fa fa-th-large me-2"></i> Quản lý KS</a></li>
                            <?php elseif (($a['role'] ?? '') === 'system_admin'): ?>
                                <li><a class="dropdown-item rounded-2 py-2" href="<?= htmlspecialchars(site_url('Adminsystem/dashboard')) ?>"><i class="fa fa-tachometer me-2"></i> Admin HT</a></li>
                            <?php elseif (($a['role'] ?? '') === 'customer'): ?>
                                <li><a class="dropdown-item rounded-2 py-2" href="<?= htmlspecialchars(site_url('Account/bookings')) ?>"><i class="fa fa-calendar-check-o me-2"></i> Đơn đặt của tôi</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider opacity-10"></li>
                            <li><a class="dropdown-item rounded-2 py-2 text-danger" href="<?= htmlspecialchars(site_url('Auth/logout')) ?>"><i class="fa fa-sign-out me-2"></i> Đăng xuất</a></li>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<style>
.hh-logo-icon {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, var(--hh-primary), var(--hh-primary-hover));
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-weight: 800;
    font-size: 1.25rem;
    box-shadow: 0 8px 16px rgba(37, 99, 235, 0.2);
}
.hh-navbar.scrolled {
    padding-top: 0.5rem;
    padding-bottom: 0.5rem;
    box-shadow: var(--hh-shadow-lg) !important;
}
</style>
<script>
window.addEventListener('scroll', function() {
    const nav = document.getElementById('main-nav');
    if (window.scrollY > 50) {
        nav.classList.add('scrolled');
    } else {
        nav.classList.remove('scrolled');
    }
});
</script>

<?php if (!$a): ?>
<?php require _DIR_ROOT . '/app/views/element/auth_modals.php'; ?>
<script>
document.getElementById('show-login-form')?.addEventListener('click', function () {
    window.hhOpenAuthModal('login');
});
document.getElementById('show-register-form')?.addEventListener('click', function () {
    window.hhOpenAuthModal('register');
});
</script>
<?php endif; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
