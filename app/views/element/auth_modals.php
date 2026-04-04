<div id="login" class="hh-auth-modal" style="display:none;" aria-hidden="true">
    <div class="hh-modal-overlay" data-hh-close="login"></div>
    <div class="hh-modal-panel shadow-premium">
        <button type="button" class="hh-modal-close" data-hh-close="login" aria-label="Đóng"><i class="fa fa-times"></i></button>
        <form class="form-login p-0" method="post" action="<?= htmlspecialchars(site_url('Auth/userLogin')) ?>">
            <div class="text-center mb-4">
                <div class="hh-brand-badge mx-auto mb-3 d-flex align-items-center justify-content-center text-white" style="width:50px;height:50px;font-size:1.5rem;">🏨</div>
                <h2 class="mb-1">Chào mừng quay lại</h2>
                <p class="text-muted small">Vui lòng đăng nhập để tiếp tục</p>
            </div>
            
            <div class="mb-3">
                <label for="login_email" class="form-label">Email của bạn</label>
                <div class="input-group">
                    <span class="input-group-text border-0 bg-light"><i class="fa fa-envelope-o text-muted"></i></span>
                    <input type="email" class="form-control border-0 bg-light py-2" id="login_email" name="email" required placeholder="name@example.com">
                </div>
            </div>
            
            <div class="mb-4">
                <label for="login_password" class="form-label">Mật khẩu</label>
                <div class="input-group">
                    <span class="input-group-text border-0 bg-light"><i class="fa fa-lock text-muted"></i></span>
                    <input type="password" class="form-control border-0 bg-light py-2" id="login_password" name="password" required placeholder="••••••••">
                </div>
                <div class="hh-form-general-error text-danger x-small mt-2 d-none"></div>
            </div>
            
            <button type="submit" class="btn btn-hh-primary w-100 py-3 mb-3">Đăng nhập</button>
            
            <div class="text-center">
                <p class="small text-muted mb-0">Chưa có tài khoản? <a href="javascript:void(0)" onclick="window.hhOpenAuthModal('register')" class="text-primary fw-600 text-decoration-none">Đăng ký ngay</a></p>
            </div>
        </form>
    </div>
</div>

<div id="register" class="hh-auth-modal" style="display:none;" aria-hidden="true">
    <div class="hh-modal-overlay" data-hh-close="register"></div>
    <div class="hh-modal-panel shadow-premium">
        <button type="button" class="hh-modal-close" data-hh-close="register" aria-label="Đóng"><i class="fa fa-times"></i></button>
        <form class="form-login p-0" method="post" action="<?= htmlspecialchars(site_url('Auth/userRegister')) ?>">
            <div class="text-center mb-4">
                <h2 class="mb-1">Tạo tài khoản mới</h2>
                <p class="text-muted small">Tham gia cộng đồng Hotel Hive ngay hôm nay</p>
            </div>
            
            <div class="mb-3">
                <label for="reg_name" class="form-label">Họ và tên</label>
                <input type="text" class="form-control border-0 bg-light py-2" id="reg_name" name="user_name" required placeholder="Nguyễn Văn A">
                <div class="hh-field-error text-danger x-small mt-1"></div>
            </div>
            
            <div class="mb-3">
                <label for="reg_email" class="form-label">Địa chỉ Email</label>
                <input type="email" class="form-control border-0 bg-light py-2" id="reg_email" name="email" required placeholder="name@example.com">
                <div class="hh-field-error text-danger x-small mt-1"></div>
            </div>
            
            <div class="mb-3">
                <label for="reg_phone" class="form-label">Số điện thoại</label>
                <input type="text" class="form-control border-0 bg-light py-2" id="reg_phone" name="number_phone" placeholder="09xx xxx xxx">
            </div>
            
            <div class="mb-3">
                <label for="reg_pw" class="form-label">Mật khẩu</label>
                <input type="password" class="form-control border-0 bg-light py-2" id="reg_pw" name="password" required placeholder="Tối thiểu 6 ký tự">
                <div class="hh-field-error text-danger x-small mt-1"></div>
            </div>

            <div class="mb-4">
                <label for="reg_pw_confirm" class="form-label">Xác nhận mật khẩu</label>
                <input type="password" class="form-control border-0 bg-light py-2" id="reg_pw_confirm" name="confirm_password" required placeholder="Nhập lại mật khẩu">
                <div class="hh-field-error text-danger x-small mt-1"></div>
                <div class="hh-form-general-error text-danger x-small mt-2 d-none"></div>
            </div>
            
            <button type="submit" class="btn btn-hh-primary w-100 py-3 mb-3">Đăng ký tài khoản</button>
            <p class="text-center small text-muted">Đã có tài khoản? <a href="javascript:void(0)" onclick="window.hhOpenAuthModal('login')" class="text-primary fw-600 text-decoration-none">Đăng nhập</a></p>
        </form>
    </div>
</div>

<script>
(function () {
    function openModal(id) {
        ['login', 'register'].forEach(function (x) {
            var el = document.getElementById(x);
            if (!el) return;
            el.style.display = x === id ? 'block' : 'none';
            el.setAttribute('aria-hidden', x === id ? 'false' : 'true');
        });
        document.body.style.overflow = id ? 'hidden' : '';
    }
    function closeModal(id) {
        var el = document.getElementById(id);
        if (el) {
            el.style.display = 'none';
            el.setAttribute('aria-hidden', 'true');
        }
        document.body.style.overflow = '';
    }
    document.querySelectorAll('[data-hh-close]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            closeModal(btn.getAttribute('data-hh-close'));
        });
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            ['login', 'register'].forEach(closeModal);
        }
    });
    window.hhOpenAuthModal = openModal;

    // Handle AJAX Form Submissions
    document.querySelectorAll('.hh-auth-modal form').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            var submitBtn = form.querySelector('button[type="submit"]');
            var originalText = submitBtn.innerHTML;
            
            // Clear previous errors
            form.querySelectorAll('.hh-field-error').forEach(el => el.textContent = '');
            form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin me-2"></i> Đang xử lý...';

            var formData = new FormData(form);
            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    window.location.reload();
                } else {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                    
                    if (data.field) {
                        var input = form.querySelector('[name="' + data.field + '"]');
                        if (input) {
                            input.classList.add('is-invalid');
                            var next = input.closest('.mb-3, .mb-4').querySelector('.hh-field-error');
                            if (next) next.textContent = data.error;
                        }
                    } else {
                        // General error - show under the last input or password
                        var generalError = form.querySelector('.hh-form-general-error');
                        if (generalError) {
                            generalError.textContent = data.error;
                            generalError.classList.remove('d-none');
                        } else {
                            alert(data.error);
                        }
                    }
                }
            })
            .catch(err => {
                console.error(err);
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
                alert('Có lỗi xảy ra, vui lòng thử lại.');
            });
        });
    });
})();
</script>

<style>
.input-group-text {
    border-top-left-radius: 12px !important;
    border-bottom-left-radius: 12px !important;
}
.form-control {
    border-top-right-radius: 12px !important;
    border-bottom-right-radius: 12px !important;
}
.hh-modal-close {
    position: absolute;
    top: 1.5rem;
    right: 1.5rem;
    background: none;
    border: none;
    font-size: 1.25rem;
    color: var(--hh-text-muted);
    cursor: pointer;
    transition: color 0.2s;
    z-index: 10;
}
.hh-modal-close:hover {
    color: var(--hh-text);
}
</style>
