<section class="hh-section py-5">
    <div class="container">
        <div class="text-center mb-5 animate-up">
            <span class="section-tag">Giá trị của chúng tôi</span>
            <h2 class="hh-section-title">Tại sao chọn Hotel Hive?</h2>
            <p class="text-muted mx-auto" style="max-width: 600px;">Chúng tôi cam kết mang lại trải nghiệm đặt phòng mượt mà nhất với những lợi ích sau</p>
        </div>
        
        <div class="row g-4 justify-content-center">
            <?php
            $features = [
                ['icon' => 'fa-shield', 'title' => 'Thanh toán an toàn', 'desc' => 'Hỗ trợ đa dạng phương thức thanh toán với bảo mật tuyệt đối.'],
                ['icon' => 'fa-tag', 'title' => 'Giá tốt nhất', 'desc' => 'Cam kết giá cạnh tranh nhất thị trường, hoàn tiền nếu tìm thấy giá rẻ hơn.'],
                ['icon' => 'fa-headphones', 'title' => 'Hỗ trợ 24/7', 'desc' => 'Đội ngũ chăm sóc khách hàng luôn sẵn sàng giải đáp mọi thắc mắc.'],
                ['icon' => 'fa-bolt', 'title' => 'Xác nhận tức thì', 'desc' => 'Nhận ngay mã đặt phòng điện tử qua email và ứng dụng chỉ sau vài giây.']
            ];
            foreach ($features as $f): ?>
                <div class="col-md-6 col-lg-3">
                    <div class="hh-feature-card p-5 text-center h-100 animate-up">
                        <div class="feature-icon-box mb-4">
                            <i class="fa <?= $f['icon'] ?> fs-3 text-primary"></i>
                        </div>
                        <h4 class="h5 mb-3 fw-bold"><?= $f['title'] ?></h4>
                        <p class="text-muted mb-0 small"><?= $f['desc'] ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<style>
.feature-icon-box {
    width: 70px;
    height: 70px;
    background: rgba(37, 99, 235, 0.05);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    transition: all 0.3s;
}
.hh-feature-card {
    background: #fff;
    border-radius: 30px;
    border: 1px solid rgba(0,0,0,0.03);
    transition: all 0.3s;
}
.hh-feature-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.05);
    border-color: var(--hh-primary);
}
.hh-feature-card:hover .feature-icon-box {
    background: var(--hh-primary);
}
.hh-feature-card:hover .feature-icon-box i {
    color: #fff !important;
}
</style>