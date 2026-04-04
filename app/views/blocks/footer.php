<footer class="hh-footer-modern pt-5 mt-5">
    <div class="container">
        <div class="row g-5 pb-5 border-bottom border-secondary border-opacity-10">
            <div class="col-lg-4">
                <div class="footer-brand mb-4">
                    <a class="text-decoration-none d-flex align-items-center gap-2 mb-3" href="<?= htmlspecialchars(site_url('Home/index')) ?>">
                        <div class="hh-logo-icon" style="width:32px; height:32px; font-size:1rem; border-radius:8px">H</div>
                        <span class="fw-bold tracking-tight text-hh-secondary fs-5">Hotel Hive</span>
                    </a>
                    <p class="text-muted small pe-lg-5">Hotel Hive là nền tảng đặt phòng khách sạn hàng đầu, mang lại trải nghiệm lưu trú tuyệt vời với giá cả cạnh tranh nhất.</p>
                </div>
                <div class="social-links d-flex gap-3">
                    <a href="#" class="social-icon"><i class="fa fa-facebook"></i></a>
                    <a href="#" class="social-icon"><i class="fa fa-instagram"></i></a>
                    <a href="#" class="social-icon"><i class="fa fa-twitter"></i></a>
                    <a href="#" class="social-icon"><i class="fa fa-youtube-play"></i></a>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <h5 class="fw-bold mb-4">Về chúng tôi</h5>
                <ul class="list-unstyled footer-links">
                    <li><a href="#">Câu chuyện thương hiệu</a></li>
                    <li><a href="#">Tuyển dụng</a></li>
                    <li><a href="#">Tin tức & Báo chí</a></li>
                    <li><a href="#">Blog du lịch</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h5 class="fw-bold mb-4">Sản phẩm</h5>
                <ul class="list-unstyled footer-links">
                    <li><a href="#">Khách sạn trong nước</a></li>
                    <li><a href="#">Khách sạn quốc tế</a></li>
                    <li><a href="#">Biệt thự & Resort</a></li>
                    <li><a href="#">Căn hộ dịch vụ</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h5 class="fw-bold mb-4">Tải ứng dụng</h5>
                <p class="text-muted small mb-4">Trải nghiệm đặt phòng nhanh chóng và nhận thông báo ưu đãi tức thì.</p>
                <div class="d-flex gap-2">
                    <a href="#" class="app-btn">
                        <img src="https://d1785e74lyxkqq.cloudfront.net/_next/static/v2/f/f519939e72eccefffb6998f1397901b7.svg" alt="App Store">
                    </a>
                    <a href="#" class="app-btn">
                        <img src="https://d1785e74lyxkqq.cloudfront.net/_next/static/v2/1/18339f1ae28fb0c49075916d11b98829.svg" alt="Play Store">
                    </a>
                </div>
            </div>
        </div>
        <div class="py-4 text-center">
            <p class="text-muted small mb-0">&copy; 2024 Hotel Hive. Tất cả các quyền được bảo lưu. Thiết kế bởi Antigravity.</p>
        </div>
    </div>
</footer>

<style>
.hh-footer-modern {
    background: #fff;
    border-top: 1px solid var(--hh-border);
}
.footer-links li {
    margin-bottom: 0.75rem;
}
.footer-links a {
    color: var(--hh-text-muted);
    text-decoration: none;
    font-size: 0.9rem;
    transition: color 0.2s;
}
.footer-links a:hover {
    color: var(--hh-primary);
}
.social-icon {
    width: 36px;
    height: 36px;
    background: var(--hh-bg);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--hh-secondary);
    text-decoration: none;
    transition: all 0.3s;
}
.social-icon:hover {
    background: var(--hh-primary);
    color: #fff;
    transform: translateY(-3px);
}
.app-btn img {
    height: 40px;
    transition: transform 0.2s;
}
.app-btn:hover img {
    transform: translateY(-2px);
}
</style>