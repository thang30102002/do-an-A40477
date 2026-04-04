<header class="mb-5 animate-up">
    <h1 class="h3 fw-800 mb-1">Hệ Thống Quản Trị Trung Tâm</h1>
    <p class="text-muted small">Cập nhật lúc: <?= date('H:i d/m/Y') ?></p>
</header>

<div class="row g-4 mb-5 animate-up" style="animation-delay: 0.1s">
    <div class="col-md-12">
        <div class="hh-admin-card border-0 shadow-premium gradient-purple text-white p-5 d-flex justify-content-between align-items-center">
            <div>
                <h3 class="h6 fw-700 opacity-75 text-uppercase tracking-wider">Tổng doanh thu toàn sàn</h3>
                <p class="display-5 fw-800 mb-0"><?= number_format($revenue) ?> <small class="h3 mb-0">đ</small></p>
            </div>
            <div class="bg-white bg-opacity-20 p-4 rounded-4">
                <i class="fa fa-line-chart display-6"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 animate-up" style="animation-delay: 0.2s">
    <div class="col-lg-5">
        <div class="hh-admin-card shadow-sm border-0 p-4 h-100">
            <h5 class="h6 fw-800 mb-4 text-uppercase tracking-wider">Đơn theo trạng thái</h5>
            <div class="d-flex flex-column gap-3">
                <?php foreach ($stats as $s): ?>
                    <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="dot" style="width:10px; height:10px; border-radius:50%; background:var(--hh-primary)"></div>
                            <span class="fw-600 text-secondary"><?= htmlspecialchars($s['name'] ?? 'Mới') ?></span>
                        </div>
                        <span class="badge bg-white text-primary border shadow-sm px-3 py-2 rounded-pill fw-800"><?= (int) $s['c'] ?> đơn</span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="hh-admin-card shadow-sm border-0 p-4 h-100 d-flex flex-column justify-content-center text-center">
            <div class="mb-3">
                <div class="hh-brand-badge d-inline-flex align-items-center justify-content-center animate-float" style="width:80px;height:80px;font-size:2.5rem">🏨</div>
            </div>
            <h5 class="h5 fw-800 mb-2">Hệ thống sẵn sàng</h5>
            <p class="text-muted small">Mọi dữ liệu đang hoạt động bình thường. Bạn có thể quản lý các khách sạn đối tác và người dùng tại thanh điều hướng bên trái.</p>
        </div>
    </div>
</div>

<style>
.gradient-purple { background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); }
.tracking-wider { letter-spacing: 0.1em; }
</style>
