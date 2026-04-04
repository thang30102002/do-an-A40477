<div class="hh-auth-page">
    <div class="hh-auth-card hh-auth-card--narrow animate-up">
        <div class="text-center">
            <div class="hh-auth-logo shadow-premium" style="background:#0f172a">🏛️</div>
            <h1 class="h3 fw-800 mb-1">Hệ Thống Trung Tâm</h1>
            <p class="text-muted small mb-4">Dành riêng cho Quản trị viên cấp cao</p>
        </div>

        <form method="post" action="<?= htmlspecialchars(site_url('Auth/systemAdminLogin')) ?>" class="mt-4">
            <div class="mb-3">
                <label class="form-label small fw-700 text-uppercase tracking-wider">Email System Admin</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 border-2 rounded-start-3"><i class="fa fa-shield text-muted"></i></span>
                    <input type="email" name="email" class="form-control bg-light border-start-0 border-2 rounded-end-3 py-2" required placeholder="admin@system.com" autocomplete="username">
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-700 text-uppercase tracking-wider">Mật khẩu cấp cao</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 border-2 rounded-start-3"><i class="fa fa-key text-muted"></i></span>
                    <input type="password" name="password" class="form-control bg-light border-start-0 border-2 rounded-end-3 py-2" required autocomplete="current-password">
                </div>
            </div>
            
            <button type="submit" class="btn btn-hh-primary w-100 py-3 mb-3" style="background:#0f172a; box-shadow:0 8px 16px rgba(15,23,42,0.2)">
                Đăng Nhập <i class="fa fa-lock ms-2 small"></i>
            </button>
            <div class="text-center pt-2">
                <a href="<?= site_url('Home/index') ?>" class="text-muted text-decoration-none small"><i class="fa fa-home me-1"></i> Quay lại trang chủ</a>
            </div>
        </form>

        <div class="pt-4 mt-4 border-top">
            <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-3">
                <div class="bg-white p-2 rounded-2 shadow-sm"><i class="fa fa-info-circle text-primary"></i></div>
                <div class="small">
                    <div class="fw-700 text-secondary">Hệ thống thử nghiệm</div>
                    <div class="text-muted">admin@system.com / admin123</div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.input-group-text { border-color: rgba(0,0,0,0.03); }
.form-control:focus + .input-group-text { border-color: #0f172a; }
.tracking-wider { letter-spacing: 0.1em; }
</style>
