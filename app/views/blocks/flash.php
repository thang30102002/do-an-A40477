<?php
$f = get_flash();
if ($f):
    switch ($f['type'] ?? 'info') {
        case 'success': $cls = 'alert-success'; break;
        case 'danger': $cls = 'alert-danger'; break;
        case 'warning': $cls = 'alert-warning'; break;
        default: $cls = 'alert-info';
    }
?>
<div class="hh-flash-wrap">
    <div class="container py-0">
        <div class="alert <?= $cls ?> alert-dismissible fade show mb-0 mt-2 border-0 rounded-3 shadow-sm d-flex align-items-center justify-content-between gap-2" role="alert">
            <span class="small fw-medium flex-grow-1"><?= htmlspecialchars($f['message'] ?? '') ?></span>
            <button type="button" class="btn-close flex-shrink-0" data-bs-dismiss="alert" aria-label="Đóng"></button>
        </div>
    </div>
</div>
<?php endif; ?>
