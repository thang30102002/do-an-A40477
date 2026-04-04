<div class="container py-5 animate-up">
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <header class="mb-5 text-center">
                <h1 class="h2 fw-800 mb-2">Đơn đặt của tôi</h1>
                <p class="text-muted">Xem lại lịch sử và quản lý đơn đặt phòng của bạn</p>
            </header>

            <?php if (empty($bookings)): ?>
                <div class="text-center py-5 glass rounded-4 shadow-sm">
                    <div class="bg-light p-4 rounded-circle d-inline-flex mb-3"><i class="fa fa-calendar-times-o fs-3 text-muted"></i></div>
                    <h5 class="fw-700">Chưa có đơn đặt nào</h5>
                    <p class="text-muted mb-4">Bạn chưa thực hiện đơn đặt phòng nào tại Hotel Hive.</p>
                    <a href="<?= site_url('Home/index') ?>" class="btn btn-hh-primary px-4 py-2">Khám phá ngay</a>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($bookings as $b): ?>
                        <div class="col-12">
                            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                                <div class="row g-0">
                                    <div class="col-md-3 bg-light d-flex align-items-center justify-content-center p-4">
                                        <i class="fa fa-building-o fs-1 opacity-20"></i>
                                    </div>
                                    <div class="col-md-9 p-4">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <div>
                                                <h4 class="h5 fw-800 mb-1"><?= htmlspecialchars($b['hotel_name']) ?></h4>
                                                <div class="small fw-600 text-primary mb-2"><?= htmlspecialchars($b['room_name']) ?></div>
                                            </div>
                                            <?php
                                                $statusClass = 'btn-warning text-dark';
                                                if (($b['status_name'] ?? '') === 'Đã xác nhận') $statusClass = 'btn-info text-white';
                                                if (($b['status_name'] ?? '') === 'Hoàn thành') $statusClass = 'btn-success text-white';
                                                if (($b['status_name'] ?? '') === 'Đã hủy') $statusClass = 'btn-danger text-white';
                                            ?>
                                            <span class="btn btn-sm <?= $statusClass ?> pointer-events-none rounded-pill px-3 py-1 fw-700 small">
                                                <?= htmlspecialchars($b['status_name'] ?? 'Mới') ?>
                                            </span>
                                        </div>
                                        
                                        <div class="row g-3 mb-4">
                                            <div class="col-sm-4">
                                                <div class="x-small text-muted text-uppercase tracking-wider fw-700 mb-1">Thời gian</div>
                                                <div class="small fw-600">
                                                    <?= date('d/m/Y', strtotime($b['check_in_date'])) ?> - <?= date('d/m/Y', strtotime($b['check_out_date'])) ?>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="x-small text-muted text-uppercase tracking-wider fw-700 mb-1">Mã đơn</div>
                                                <div class="small fw-600 text-secondary">#<?= $b['booking_id'] ?></div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="x-small text-muted text-uppercase tracking-wider fw-700 mb-1">Tổng tiền</div>
                                                <div class="small fw-800 text-hh-primary fs-5"><?= number_format($b['total_price']) ?> đ</div>
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-end gap-2 border-top pt-3">
                                            <?php if ($b['status'] == 1 || $b['status'] == 2): ?>
                                                <a href="<?= site_url('Account/cancelBooking/' . $b['booking_id']) ?>" 
                                                   class="btn btn-sm btn-hh-outline text-danger border-danger px-3"
                                                   onclick="return confirm('Bạn chắc chắn muốn hủy đơn này?');">
                                                    Hủy đơn
                                                </a>
                                            <?php endif; ?>
                                            <a href="<?= site_url('Booking/payment/' . $b['booking_id']) ?>" class="btn btn-sm btn-hh-primary px-3">Chi tiết / Thanh toán</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
