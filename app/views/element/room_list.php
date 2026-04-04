<section class="room-list py-5 bg-light animate-up" id="rooms" style="animation-delay: 0.2s">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-tag">Khám phá</span>
            <h2 class="hh-section-title">Các hạng phòng nghỉ</h2>
            <p class="text-muted mt-2">Chọn không gian sống lý tưởng phù hợp với đẳng cấp của bạn</p>
        </div>

        <div class="row g-4">
            <?php if (empty($rooms)): ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted opacity-50">Hiện tại chưa có phòng nào được cập nhật.</p>
            </div>
            <?php
else: ?>
            <?php foreach ($rooms as $r): ?>
            <div class="col-md-6 col-lg-4">
                <div
                    class="room-card-premium shadow-premium h-100 bg-white rounded-4 overflow-hidden border border-white border-opacity-40">
                    <div class="card-img-wrapper position-relative" style="height: 250px;">
                        <img src="<?=!empty($r['image']) ? BASE_URL . '/public/assets/uploads/rooms/' . $r['image'] : 'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=500&q=80'?>"
                            class="w-100 h-100 object-fit-cover transition">
                        <div
                            class="badge bg-white text-dark rounded-pill shadow-sm py-2 px-3 m-3 position-absolute top-0 start-0 fw-700 small">
                            <i class="fa fa-users me-1 text-primary"></i>
                            <?=(int)$r['quantity_client']?> Khách
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h3 class="h5 fw-800 mb-0">
                                <?= htmlspecialchars($r['room_name'])?>
                            </h3>
                            <div class="text-primary fw-800 h5 mb-0">
                                <?= number_format((int)$r['price_night'])?> <small class="text-muted fw-400"
                                    style="font-size:0.6em">đ/đêm</small>
                            </div>
                        </div>
                        <p class="text-muted small mb-4">
                            <?= htmlspecialchars($r['information'] ?: 'Không có mô tả chi tiết')?>
                        </p>

                        <div class="features-row d-flex gap-4 mb-4">
                            <div class="small d-flex flex-column align-items-center gap-1">
                                <i class="fa fa-expand text-primary opacity-50"></i>
                                <span class="fw-600">
                                    <?= $r['room_width']?> m²
                                </span>
                            </div>
                            <div class="small d-flex flex-column align-items-center gap-1">
                                <i class="fa fa-bed text-primary opacity-50"></i>
                                <span class="fw-600">
                                    <?= htmlspecialchars($r['type_bed'])?>
                                </span>
                            </div>
                            <div class="small d-flex flex-column align-items-center gap-1">
                                <i class="fa fa-coffee text-primary opacity-50"></i>
                                <span class="fw-600">Breakfast</span>
                            </div>
                        </div>

                        <a href="<?= site_url('Booking/form/' . (int)$r['room_id'])?>"
                            class="btn btn-hh-primary w-100 py-3 mt-auto shadow-sm">
                            Đặt ngay <i class="fa fa-arrow-right ms-2 small"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php
    endforeach; ?>
            <?php
endif; ?>
        </div>
    </div>
</section>

<style>
    .room-card-premium {
        transition: all 0.4s;
    }

    .room-card-premium:hover {
        transform: translateY(-10px);
        box-shadow: 0 40px 80px rgba(0, 0, 0, 0.1) !important;
        border-color: var(--hh-primary) !important;
    }

    .room-card-premium:hover img {
        transform: scale(1.05);
    }

    .features-row i {
        font-size: 1.1rem;
    }
</style>