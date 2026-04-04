<?php
$rid = (int) $room['room_id'];
$defName = ($auth && ($auth['role'] ?? '') === 'customer') ? ($auth['name'] ?? '') : '';
$defEmail = ($auth && ($auth['role'] ?? '') === 'customer') ? ($auth['email'] ?? '') : '';
?>
<div class="container py-5 animate-up">
    <div class="row g-5">
        <div class="col-lg-7">
            <header class="mb-5">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill mb-3 fw-700 tracking-wider">THÔNG TIN ĐẶT PHÒNG</span>
                <h1 class="h2 fw-800 mb-2">Hoàn tất đơn đặt phòng của bạn</h1>
                <p class="text-muted">Quý khách vui lòng kiểm tra và điền thông tin chính xác để chúng tôi phục vụ tốt nhất.</p>
            </header>

            <form method="post" action="<?= htmlspecialchars(site_url('Booking/store')) ?>" class="hh-admin-card border-0 shadow-premium p-4 p-md-5">
                <input type="hidden" name="room_id" value="<?= $rid ?>">
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-800 text-uppercase tracking-wider text-muted mb-2">Ngày nhận phòng</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="fa fa-calendar-check-o text-primary"></i></span>
                            <input type="date" name="check_in_date" class="form-control bg-light border-0 py-3 rounded-end-3" required 
                                   value="<?= htmlspecialchars($_GET['check_in'] ?? date('Y-m-d')) ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-800 text-uppercase tracking-wider text-muted mb-2">Ngày trả phòng</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="fa fa-calendar-times-o text-primary"></i></span>
                            <input type="date" name="check_out_date" class="form-control bg-light border-0 py-3 rounded-end-3" required 
                                   value="<?= htmlspecialchars($_GET['check_out'] ?? date('Y-m-d', strtotime('+1 day'))) ?>">
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-800 text-uppercase tracking-wider text-muted mb-2">Họ và tên khách</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="fa fa-user text-primary"></i></span>
                            <input type="text" name="user_name" class="form-control bg-light border-0 py-3 rounded-end-3 fw-600" required value="<?= htmlspecialchars($defName) ?>" placeholder="Nguyễn Văn A">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-800 text-uppercase tracking-wider text-muted mb-2">Địa chỉ Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="fa fa-envelope text-primary"></i></span>
                            <input type="email" name="email" class="form-control bg-light border-0 py-3 rounded-end-3" required value="<?= htmlspecialchars($defEmail) ?>" placeholder="email@vi-du.com">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-800 text-uppercase tracking-wider text-muted mb-2">Số điện thoại</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="fa fa-phone text-primary"></i></span>
                            <input type="text" name="number_phone_user" class="form-control bg-light border-0 py-3 rounded-end-3" required placeholder="09xx xxx xxx">
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-800 text-uppercase tracking-wider text-muted mb-2">Yêu cầu đặc biệt (Ghi chú)</label>
                        <textarea name="note" class="form-control bg-light border-0 py-3 px-4 rounded-3" rows="3" placeholder="Ví dụ: tầng cao, hướng biển, dị ứng..."></textarea>
                    </div>

                    <div class="col-12 pt-4">
                        <button type="submit" class="btn btn-hh-primary w-100 py-3 fs-5 shadow-lg">Tiếp tục đến Thanh toán <i class="fa fa-arrow-right ms-2 small"></i></button>
                    </div>
                </div>
            </form>
        </div>

        <div class="col-lg-5">
            <div class="sticky-top" style="top:100px">
                <div class="hh-admin-card border-0 shadow-lg overflow-hidden p-0">
                    <div class="p-4 bg-primary text-white">
                        <h5 class="h6 fw-700 text-uppercase mb-0">Chi tiết lựa chọn của bạn</h5>
                    </div>
                    <div class="p-4">
                        <div class="mb-4">
                            <div class="mb-2">
                                <img src="<?= !empty($room['image']) ? BASE_URL . '/public/assets/uploads/rooms/' . $room['image'] : 'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=500&q=80' ?>" 
                                     class="w-100 rounded-3 object-fit-cover shadow-sm" style="height: 180px;">
                            </div>
                            <?php if (!empty($gallery)): ?>
                                <div class="row g-2">
                                    <?php foreach (array_slice($gallery, 0, 4) as $g): ?>
                                        <div class="col-3">
                                            <img src="<?= BASE_URL . '/public/assets/uploads/rooms/' . $g['image'] ?>" class="w-100 rounded-2 shadow-sm object-fit-cover" style="height: 50px;">
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                            <div>
                                <h6 class="fw-800 mb-1"><?= htmlspecialchars($room['room_name']) ?></h6>
                                <p class="small text-muted mb-2"><?= htmlspecialchars($room['city']) ?> · <?= htmlspecialchars($room['hotel_name']) ?></p>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-light text-secondary rounded-pill px-2 py-1 x-small fw-600"><i class="fa fa-users"></i> <?= (int) $room['quantity_client'] ?> Khách</span>
                                    <span class="badge bg-light text-secondary rounded-pill px-2 py-1 x-small fw-600"><i class="fa fa-bed"></i> <?= htmlspecialchars($room['type_bed']) ?></span>
                                </div>
                            </div>
                        </div>

                        <div class="border-top pt-4">
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted small">Giá thuê phòng / đêm</span>
                                <span class="fw-700"><?= number_format((int) $room['price_night']) ?> đ</span>
                            </div>
                            <?php if ((int) $room['taxes_and_feeds'] > 0): ?>
                                <div class="d-flex justify-content-between mb-3">
                                    <span class="text-muted small">Thuế và phí dịch vụ</span>
                                    <span class="fw-700 text-info">+ <?= number_format((int) $room['taxes_and_feeds']) ?> đ</span>
                                </div>
                            <?php endif; ?>
                            
                            <div class="alert alert-info border-0 rounded-3 py-3 px-4 d-flex align-items-center gap-3 mb-0">
                                <i class="fa fa-info-circle fs-4 opacity-50"></i>
                                <p class="small mb-0">Tổng tiền sẽ được tính toán chính xác sau khi nhấn <strong>Tiếp tục thanh toán</strong>.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4 p-4 glass rounded-4 border border-white border-opacity-40">
                    <h6 class="fw-800 mb-3"><i class="fa fa-shield text-success me-2"></i> Cam kết của chúng tôi</h6>
                    <ul class="list-unstyled small mb-0 d-flex flex-column gap-3">
                        <li class="d-flex align-items-start gap-2">
                            <i class="fa fa-check text-success mt-1"></i>
                            <span>Giá tốt nhất thị trường</span>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="fa fa-check text-success mt-1"></i>
                            <span>Bảo mật thông tin thanh toán</span>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="fa fa-check text-success mt-1"></i>
                            <span>Xác nhận ngay sau khi hoàn tất</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
