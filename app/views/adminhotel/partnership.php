<!-- Custom Hero for Partnership -->
<header class="hh-partnership-hero overflow-hidden position-relative mb-5 py-5 h-100">
    <div class="container py-lg-5">
        <div class="row align-items-center">
            <div class="col-lg-7 animate-up">
                <span class="badge bg-primary bg-opacity-20 text-white px-3 py-2 rounded-pill mb-4 fw-700 tracking-wider">CHƯƠNG TRÌNH ĐỐI TÁC</span>
                <h1 class="display-3 fw-800 text-white mb-4 tracking-tight" style="line-height:1.1">
                    Cùng <span class="text-hh-accent">Hotel Hive</span> nâng tầm thương hiệu khách sạn
                </h1>
                <p class="lead text-white mb-5 opacity-85 fs-5 pe-lg-5">
                    Tham gia mạng lưới hơn 500 khách sạn hàng đầu, gia tăng 30% doanh thu trong tháng đầu tiên và tối ưu hóa quy trình vận hành toàn diện.
                </p>
                <div class="d-flex flex-wrap gap-3">
                     <a href="<?= htmlspecialchars($targetUrl) ?>" class="btn btn-light btn-lg px-5 py-3 rounded-pill fw-800 shadow-lg text-primary">
                        <?= htmlspecialchars($buttonText) ?> <i class="fa fa-arrow-right ms-2"></i>
                    </a>
                    <?php if (!$auth): ?>
                        <a href="<?= site_url('Adminhotel/login') ?>" class="btn btn-outline-light btn-lg px-5 py-3 rounded-pill fw-700">Đăng nhập ngay</a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block position-relative">
                <div class="hh-hero-visual animate-up" style="animation-delay: 0.2s">
                    <div class="visual-stack position-relative d-flex justify-content-center">
                        <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?w=800&fit=crop" class="main-img animate-float rounded-4 shadow-premium" style="width: 100%; max-width: 450px; height: 500px; object-fit: cover;" alt="Partnership context">
                        <div class="floating-card glass animate-float position-absolute bottom-0 start-0 mb-4 ms-n4 p-4 shadow-lg rounded-4" style="animation-delay: 0.5s; width: 220px;">
                            <div class="d-flex align-items-center gap-3">
                                <div class="text-success p-2 rounded-circle" style="background: rgba(40, 167, 69, 0.1)"><i class="fa fa-line-chart fa-lg"></i></div>
                                <div>
                                    <h4 class="mb-0 fs-6 fw-800">+30%</h4>
                                    <p class="small mb-0 opacity-70">Doanh thu</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Hero Background Shapes -->
    <div class="hero-shape-1"></div>
    <div class="hero-shape-2"></div>
</header>

<div class="container pb-5">
    <!-- Stats Row (Glassmorphism) -->
    <div class="row g-4 mb-5 animate-up" style="animation-delay: 0.3s; margin-top: -80px;">
        <div class="col-md-4">
            <div class="glass p-5 rounded-4 shadow-premium text-center hover-up transition-all" style="border: 1px solid rgba(255,255,255,0.4)">
                <h3 class="display-5 fw-800 text-primary mb-1">500+</h3>
                <p class="text-muted small fw-700 text-uppercase tracking-wider mb-0">Đối tác tin dùng</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass p-5 rounded-4 shadow-premium text-center hover-up transition-all" style="border: 1px solid rgba(255,255,255,0.4)">
                <h3 class="display-5 fw-800 text-primary mb-1">2M+</h3>
                <p class="text-muted small fw-700 text-uppercase tracking-wider mb-0">Lượt truy cập/tháng</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass p-5 rounded-4 shadow-premium text-center hover-up transition-all" style="border: 1px solid rgba(255,255,255,0.4)">
                <h3 class="display-5 fw-800 text-primary mb-1">24/7</h3>
                <p class="text-muted small fw-700 text-uppercase tracking-wider mb-0">Hỗ trợ đối tác</p>
            </div>
        </div>
    </div>

    <!-- Benefits Section -->
    <section class="py-5 mt-5">
        <div class="text-center mb-5 animate-up">
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill mb-3 fw-700">GIÁ TRỊ CỐT LÕI</span>
            <h2 class="h1 fw-800 mb-0">Tại sao nên cộng tác cùng chúng tôi?</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4 animate-up" style="animation-delay: 0.4s">
                <div class="p-5 rounded-4 bg-white shadow-premium h-100 transition-all hover-up">
                    <div class="text-primary p-4 rounded-circle d-inline-flex mb-4" style="background: rgba(37, 99, 235, 0.1)"><i class="fa fa-globe fa-2x"></i></div>
                    <h5 class="fw-800 mb-3 fs-4">Tầm nhìn toàn cầu</h5>
                    <p class="text-muted small lh-lg">Tiếp cận khách hàng tại 190+ quốc gia thông qua nền tảng OTA hàng đầu với hệ thống marketing tự động tinh vi.</p>
                </div>
            </div>
            <div class="col-md-4 animate-up" style="animation-delay: 0.5s">
                <div class="p-5 rounded-4 bg-white shadow-premium h-100 transition-all hover-up">
                    <div class="text-primary p-4 rounded-circle d-inline-flex mb-4" style="background: rgba(37, 99, 235, 0.1)"><i class="fa fa-shield fa-2x"></i></div>
                    <h5 class="fw-800 mb-3 fs-4">Đảm bảo thanh toán</h5>
                    <p class="text-muted small lh-lg">Quy trình quyết toán minh bạch, đúng hạn. Tích hợp các ví điện tử và cổng thanh toán uy tín hàng đầu.</p>
                </div>
            </div>
            <div class="col-md-4 animate-up" style="animation-delay: 0.6s">
                <div class="p-5 rounded-4 bg-white shadow-premium h-100 transition-all hover-up">
                    <div class="text-primary p-4 rounded-circle d-inline-flex mb-4" style="background: rgba(37, 99, 235, 0.1)"><i class="fa fa-bolt fa-2x"></i></div>
                    <h5 class="fw-800 mb-3 fs-4">Thiết lập thần tốc</h5>
                    <p class="text-muted small lh-lg">Đội ngũ kỹ thuật hỗ trợ setup thông tin và hình ảnh khách sạn lên hệ thống, sẵn sàng đón khách chỉ trong 24h.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Timeline/Process Section -->
    <section class="py-5 my-5 glass rounded-5 p-5 animate-up border-white border-opacity-40 overflow-hidden position-relative">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h2 class="display-5 fw-800 mb-4">Mọi thứ bắt đầu thật đơn giản</h2>
                <div class="step-list mt-5">
                    <div class="d-flex gap-4 mb-5 animate-up" style="animation-delay: 0.7s">
                        <div class="step-num shadow-lg">1</div>
                        <div>
                            <h5 class="fw-800 mb-2">Đăng ký thông tin</h5>
                            <p class="text-muted small mb-0">Cung cấp thông tin cơ bản về khách sạn và người quản lý. Chúng tôi sẽ duyệt hồ sơ ngay lập tức.</p>
                        </div>
                    </div>
                    <div class="d-flex gap-4 mb-5 animate-up" style="animation-delay: 0.8s">
                        <div class="step-num shadow-lg">2</div>
                        <div>
                            <h5 class="fw-800 mb-2">Tải lên danh sách phòng</h5>
                            <p class="text-muted small mb-0">Sử dụng Dashboard chuyên nghiệp để đăng tải hình ảnh và mô tả phòng hấp dẫn khách hàng.</p>
                        </div>
                    </div>
                    <div class="d-flex gap-4 animate-up" style="animation-delay: 0.9s">
                        <div class="step-num shadow-lg">3</div>
                        <div>
                            <h5 class="fw-800 mb-2">Đón lượt khách đầu tiên</h5>
                            <p class="text-muted small mb-0">Nhận thông báo booking qua email/SMS và bắt đầu hành trình kinh doanh thành công.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="position-relative">
                    <img src="https://images.unsplash.com/photo-1541971875076-8f970d573be6?w=800&fit=crop" class="img-fluid rounded-4 shadow-premium" alt="Operations Dashboard">
                    <div class="glass position-absolute top-50 start-50 translate-middle p-4 rounded-4 shadow-lg text-center" style="width: 250px;">
                        <i class="fa fa-check-circle text-success fs-1 mb-3"></i>
                        <h6 class="fw-800 mb-0">Hệ thống đã sẵn sàng!</h6>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Final CTA -->
    <section class="py-5 text-center">
        <div class="animate-up">
            <h2 class="display-4 fw-800 mb-4">Sẵn sàng gia nhập cùng chúng tôi?</h2>
            <p class="lead text-muted mb-5">Đăng ký ngay hôm nay và nhận gói hỗ trợ marketing PREMIUM miễn phí trong 1 tháng.</p>
            <a href="<?= htmlspecialchars($targetUrl) ?>" class="btn btn-hh-primary btn-lg px-5 py-3 rounded-pill shadow-lg fs-5">
                <?= htmlspecialchars($buttonText) ?> <i class="fa fa-chevron-right ms-2 small"></i>
            </a>
        </div>
    </section>
</div>

<style>
.hh-partnership-hero {
    background: linear-gradient(135deg, #0f172a 0%, #172554 100%);
    margin-top: -85px; /* Pull up to hide under blurred nav */
    padding-top: 130px !important;
    border-radius: 0 0 100px 100px;
}
.text-hh-accent { color: #fde047; }
.hover-up:hover { transform: translateY(-12px); }
.transition-all { transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
.step-num {
    width: 56px; height: 56px;
    background: linear-gradient(135deg, var(--hh-primary), #6366f1);
    color: #fff;
    border-radius: 18px;
    display: flex; align-items: center; justify-content: center;
    font-weight: 800; font-size: 1.5rem;
    flex-shrink: 0;
}
.hero-shape-1 {
    position: absolute; top: -100px; right: -100px;
    width: 400px; height: 400px;
    background: radial-gradient(circle, rgba(37, 99, 235, 0.15) 0%, transparent 70%);
    z-index: 0;
}
.hero-shape-2 {
    position: absolute; bottom: -50px; left: -50px;
    width: 300px; height: 300px;
    background: radial-gradient(circle, rgba(99, 102, 241, 0.1) 0%, transparent 70%);
    z-index: 0;
}
.visual-stack .main-img { border: 12px solid rgba(255,255,255,0.05); }
.tracking-wider { letter-spacing: 0.15em; }
</style>
