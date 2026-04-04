<div class="hh-partner-login-wrapper min-vh-100 d-flex align-items-stretch overflow-hidden">
    <!-- Left Panel: Branding & Welcome -->
    <div class="col-lg-5 d-none d-lg-flex bg-primary text-white p-5 flex-column justify-content-center position-relative overflow-hidden">
        <div class="h-100 d-flex flex-column justify-content-between py-5 animate-up">
            <div>
                <a class="text-decoration-none d-flex align-items-center gap-2 mb-5" href="<?= site_url('Home/index') ?>">
                    <div class="hh-logo-icon bg-white text-primary">H</div>
                    <span class="fw-bold tracking-tight text-white fs-4">Hotel Hive</span>
                </a>
                
                <h1 class="display-5 fw-800 mb-4 lh-1">Chào mừng <br><span class="text-hh-accent">trở lại, Đối tác!</span></h1>
                <p class="lead opacity-75 mb-5 pe-lg-5">Đăng nhập để quản lý phòng, cập nhật bảng giá và theo dõi doanh thu của bạn trong thời gian thực.</p>
                
                <div class="login-features-list">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:32px; height:32px; background: rgba(255,255,255,0.2)"><i class="fa fa-line-chart text-white"></i></div>
                        <span class="fw-600">Theo dõi tăng trưởng doanh thu hàng ngày</span>
                    </div>
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:32px; height:32px; background: rgba(255,255,255,0.2)"><i class="fa fa-users text-white"></i></div>
                        <span class="fw-600">Quản lý đặt phòng từ khách hàng toàn cầu</span>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:32px; height:32px; background: rgba(255,255,255,0.2)"><i class="fa fa-calendar text-white"></i></div>
                        <span class="fw-600">Tối ưu hóa lịch trống và dịch vụ</span>
                    </div>
                </div>
            </div>
            
            <div class="footer-note opacity-50 small">
                © 2024 Hotel Hive Global. Nền tảng quản trị khách sạn 4.0.
            </div>
        </div>
        
        <!-- Background Shapes -->
        <div class="reg-shape-1"></div>
        <div class="reg-shape-2"></div>
    </div>

    <!-- Right Panel: The Form -->
    <div class="col-lg-7 col-12 bg-white d-flex align-items-center justify-content-center p-4 p-md-5 overflow-auto">
        <div class="form-container w-100 animate-up" style="max-width: 480px; animation-delay: 0.2s">
            <div class="mb-5 py-2">
                <h2 class="fw-800 display-6 mb-2">Đăng nhập Admin</h2>
                <p class="text-muted">Quản lý hiệu quả cơ sở lưu trú của bạn với Dashboard chuyên sâu.</p>
            </div>

            <form method="post" action="<?= htmlspecialchars(site_url('Auth/hotelAdminLogin')) ?>">
                <div class="row g-4">
                    <div class="col-12">
                        <div class="form-floating">
                            <input type="email" name="email" class="form-control" id="f_email" required placeholder="Email" autocomplete="username">
                            <label for="f_email">Email công việc</label>
                            <i class="fa fa-envelope-o position-absolute top-50 end-0 translate-middle-y me-3 text-muted opacity-50"></i>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-floating position-relative">
                            <input type="password" name="password" class="form-control" id="f_pass" required placeholder="Mật khẩu" autocomplete="current-password">
                            <label for="f_pass">Mật khẩu</label>
                            <i class="fa fa-lock position-absolute top-50 end-0 translate-middle-y me-3 text-muted opacity-50 text-decoration-none" style="cursor: pointer;"></i>
                        </div>
                        <div class="text-end mt-2">
                            <a href="#" class="text-primary text-decoration-none small fw-600">Quên mật khẩu?</a>
                        </div>
                    </div>
                </div>

                <div class="mt-5">
                    <button type="submit" class="btn btn-hh-primary btn-lg w-100 py-3 shadow-lg fs-5 mb-4">Đăng nhập ngay <i class="fa fa-sign-in ms-2"></i></button>
                    <div class="text-center">
                        <span class="text-muted small">Bạn chưa là đối tác?</span>
                        <a href="<?= site_url('Adminhotel/register') ?>" class="text-primary fw-700 text-decoration-none small ms-1">Đăng ký tại đây</a>
                    </div>
                </div>
            </form>

            <div class="pt-5 mt-5 border-top">
                <div class="d-flex align-items-center gap-3 p-4 rounded-4" style="background: rgba(37, 99, 235, 0.05)">
                    <div class="bg-white p-2 rounded-circle shadow-sm" style="width:40px; height:40px; display:flex; align-items:center; justify-content:center">
                        <i class="fa fa-info text-primary"></i>
                    </div>
                    <div>
                        <div class="fw-700 text-dark small">Tài khoản trải nghiệm (Demo)</div>
                        <div class="text-muted" style="font-size: 0.85rem">hotel@demo.com / admin123</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.hh-partner-login-wrapper { 
    margin-top: -85px; 
    padding-top: 85px;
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
    .hh-partner-login-wrapper { margin-top: 0; padding-top: 0; }
}
</style>
