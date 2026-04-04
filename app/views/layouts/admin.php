<?php
$a = auth();
$this->render('blocks/header');
?>
<div class="hh-admin-page bg-light min-vh-100">
    <!-- Header Spacer (Since Top Nav is sticky-top) -->
    <div class="header-spacer" style="height: 80px;"></div>

    <div class="container py-5">
        <div class="row g-4">
            <!-- Sidebar Navigation -->
            <div class="col-lg-3">
                <div class="hh-admin-sidebar-modern glass p-4 rounded-4 shadow-sm border border-white border-opacity-40 animate-up">
                    <div class="d-flex align-items-center gap-3 mb-4 pb-4 border-bottom">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width:48px;height:48px; font-size:1.2rem">
                            <?= strtoupper(substr($a['name'] ?? 'A', 0, 1)) ?>
                        </div>
                        <div class="overflow-hidden">
                            <div class="fw-800 text-truncate text-secondary"><?= htmlspecialchars($a['name'] ?? 'Admin') ?></div>
                            <div class="small text-muted text-truncate"><?= htmlspecialchars($a['email'] ?? '') ?></div>
                        </div>
                    </div>
                    
                    <?php require _DIR_ROOT . '/app/views/blocks/admin_nav.php'; ?>
                    
                    <div class="mt-5 pt-3 border-top border-white border-opacity-20 d-none d-lg-block">
                        <p class="x-small text-muted fw-600 text-uppercase tracking-wider mb-2">Hệ thống v1.0</p>
                        <a href="<?= htmlspecialchars(site_url('Auth/logout')) ?>" class="text-danger text-decoration-none small fw-700">
                             <i class="fa fa-sign-out me-1"></i> Đăng xuất
                        </a>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="col-lg-9 animate-up" style="animation-delay: 0.1s">
                <div class="hh-main-content">
                    <?php require _DIR_ROOT . '/app/views/' . $_admin_inner . '.php'; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->render('blocks/footer'); ?>

<style>
.hh-admin-sidebar-modern { position: sticky; top: 100px; }
.hh-admin-nav-link { 
    display: flex; align-items: center; gap: 0.75rem; 
    padding: 0.85rem 1.25rem; border-radius: 12px; margin-bottom: 0.25rem;
    color: var(--hh-text-muted) !important; text-decoration: none; font-weight: 600;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}
.hh-admin-nav-link:hover { color: var(--hh-primary) !important; background: rgba(37, 99, 235, 0.04); }
.hh-admin-nav-link.active { color: #fff !important; background: var(--hh-primary); box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3); }
.hh-admin-nav-link i { font-size: 1.1rem; opacity: 0.7; }
.x-small { font-size: 0.7rem; }
.tracking-wider { letter-spacing: 0.1em; }
</style>
