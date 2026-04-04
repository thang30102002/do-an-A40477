<div class="hh-partner-register-wrapper min-vh-100 d-flex align-items-stretch overflow-hidden">
    <!-- Left Panel: Branding & Benefits -->
    <div class="col-lg-5 d-none d-lg-flex bg-primary text-white p-5 flex-column justify-content-center position-relative overflow-hidden">
        <div class="h-100 d-flex flex-column justify-content-between py-5 animate-up">
            <div>
                <a class="text-decoration-none d-flex align-items-center gap-2 mb-5" href="<?= site_url('Home/index') ?>">
                    <div class="hh-logo-icon bg-white text-primary">H</div>
                    <span class="fw-bold tracking-tight text-white fs-4">Hotel Hive</span>
                </a>
                
                <h1 class="display-5 fw-800 mb-4 lh-1">Bắt đầu hành trình <br><span class="text-hh-accent">kinh doanh mới</span></h1>
                <p class="lead opacity-75 mb-5 pe-lg-5">Hàng ngàn chủ khách sạn đã lựa chọn Hotel Hive để tối ưu hóa doanh thu và quy trình vận hành. Bạn đã sẵn sàng?</p>
                
                <div class="benefits-list">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:32px; height:32px; background: rgba(255,255,255,0.2)"><i class="fa fa-check text-white"></i></div>
                        <span class="fw-600">Đăng ký và duyệt hồ sơ trong 24h</span>
                    </div>
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:32px; height:32px; background: rgba(255,255,255,0.2)"><i class="fa fa-check text-white"></i></div>
                        <span class="fw-600">Tiếp cận 2M+ khách hàng tiềm năng</span>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:32px; height:32px; background: rgba(255,255,255,0.2)"><i class="fa fa-check text-white"></i></div>
                        <span class="fw-600">Công cụ quản lý Dashboard chuyên sâu</span>
                    </div>
                </div>
            </div>
            
            <div class="footer-note opacity-50 small">
                © 2024 Hotel Hive Global. Chế độ đối tác tin cậy.
            </div>
        </div>
        
        <!-- Background Shapes -->
        <div class="reg-shape-1"></div>
        <div class="reg-shape-2"></div>
    </div>

    <!-- Right Panel: The Form -->
    <div class="col-lg-7 col-12 bg-white d-flex align-items-center justify-content-center p-4 p-md-5 overflow-auto">
        <div class="form-container w-100 animate-up" style="max-width: 580px; animation-delay: 0.2s">
            <div class="mb-5 py-2">
                <h2 class="fw-800 display-6 mb-2"><?= $auth ? 'Thiết lập Khách sạn' : 'Đăng ký Đối tác' ?></h2>
                <p class="text-muted">Vui lòng điền thông tin chi tiết dưới đây để hoàn tất hồ sơ.</p>
            </div>

            <form method="post" action="<?= htmlspecialchars(site_url('Auth/hotelRegister')) ?>">
                <?php if ($auth): ?>
                    <input type="hidden" name="upgrade_account" value="1">
                    <div class="alert alert-secondary border-0 rounded-4 p-4 mb-5 d-flex gap-3 align-items-center bg-light">
                        <div class="bg-primary text-white p-2 rounded-circle"><i class="fa fa-user"></i></div>
                        <div>
                            <div class="fw-700 text-dark">Tiếp tục bằng tài khoản: <span class="text-primary"><?= htmlspecialchars($auth['email']) ?></span></div>
                            <div class="small text-muted">Chúng tôi sẽ tự động nâng cấp tài khoản này lên Đối tác.</div>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Account Section -->
                    <div class="section-header mb-4 d-flex align-items-center gap-2">
                        <span class="bg-primary p-2 text-white rounded-circle small lh-1">1</span>
                        <h5 class="fw-800 mb-0 text-uppercase tracking-wider fs-6">Thông tin tài khoản Admin</h5>
                    </div>
                    
                    <div class="row g-3 mb-5">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input name="surname" class="form-control" id="f_surname" placeholder="Họ">
                                <label for="f_surname">Họ (tùy chọn)</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input name="name" class="form-control" id="f_name" required placeholder="Tên">
                                <label for="f_name">Tên của bạn</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-floating">
                                <input type="email" name="email" class="form-control" id="f_email" required placeholder="Email">
                                <label for="f_email">Email công việc</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="password" name="password" class="form-control" id="f_pass" required placeholder="Mật khẩu">
                                <label for="f_pass">Mật khẩu</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="password" name="confirm_password" class="form-control" id="f_confirm" required placeholder="Xác nhận">
                                <label for="f_confirm">Xác nhận mật khẩu</label>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Hotel Section -->
                <div class="section-header mb-4 d-flex align-items-center gap-2">
                    <span class="bg-primary p-2 text-white rounded-circle small lh-1"><?= $auth ? '1' : '2' ?></span>
                    <h5 class="fw-800 mb-0 text-uppercase tracking-wider fs-6">Thông tin khách sạn</h5>
                </div>

                <div class="row g-3">
                    <div class="col-12">
                        <div class="form-floating">
                            <input name="hotel_name" class="form-control fw-700 text-primary" id="f_hotel" required placeholder="Tên khách sạn">
                            <label for="f_hotel">Tên khách sạn của bạn</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input name="city" class="form-control" id="f_city" placeholder="Thành phố">
                            <label for="f_city">Thành phố/Tỉnh</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input name="number_phone" class="form-control" id="f_phone" placeholder="Số điện thoại">
                            <label for="f_phone">Số điện thoại liên hệ</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-floating">
                            <input name="address" class="form-control" id="f_addr" placeholder="Địa chỉ">
                            <label for="f_addr">Địa chỉ chi tiết khách sạn</label>
                        </div>
                    </div>
                </div>

                <div class="mt-5">
                    <button type="submit" class="btn btn-hh-primary btn-lg w-100 py-3 shadow-lg fs-5 mb-4">Hoàn tất & Bắt đầu ngay <i class="fa fa-arrow-right ms-2"></i></button>
                    <div class="text-center">
                        <span class="text-muted small">Đã là đối tác?</span>
                        <a href="<?= site_url('Adminhotel/login') ?>" class="text-primary fw-700 text-decoration-none small ms-1">Đăng nhập tại đây</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.hh-partner-register-wrapper { 
    margin-top: -85px; 
    padding-top: 85px; /* Offset to prevent header from covering content */
}
.text-hh-accent { color: #fde047; }
.form-floating > .form-control {
    border: 2px solid #f1f5f9;
    background: #f8fafc;
    border-radius: 12px;
    padding: 1rem;
    height: calc(3.5rem + 2px);
}
.form-floating > .form-control:focus {
    border-color: var(--hh-primary);
    background: #fff;
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.05);
}
.form-floating > label { padding: 1rem; color: #64748b; font-weight: 500; }
.reg-shape-1 {
    position: absolute; top: -100px; right: -100px;
    width: 300px; height: 300px;
    background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
    border-radius: 50%;
}
.reg-shape-2 {
    position: absolute; bottom: -50px; left: -50px;
    width: 200px; height: 200px;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
    border-radius: 50%;
}
.hh-logo-icon { width: 48px; height: 48px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.5rem; }

@media (max-width: 991.98px) {
    .hh-partner-register-wrapper { margin-top: 0; }
}
</style>
