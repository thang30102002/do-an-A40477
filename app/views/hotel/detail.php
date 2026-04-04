<?php
$hid = (int) ($hotel['hotel_id'] ?? 0);
$a = auth();
?>
<!-- Header: Hotel Name & Action -->
<div class="row align-items-end mb-4 g-3">
    <div class="col-md-9">
            <div class="d-flex align-items-center gap-2 mb-2">
                <div class="d-flex gap-1">
                <?php for($i=0; $i<(int)($hotel['number_star'] ?? 0); $i++): ?>
                    <i class="fa fa-star text-warning small"></i>
                <?php endfor; ?>
                </div>
                <span class="x-small text-muted fw-700 tracking-wider text-uppercase border-start ps-2 ms-2">Khách sạn cao cấp</span>
            </div>
            <h1 class="h2 fw-800 mb-2"><?= htmlspecialchars($hotel['hotel_name']) ?></h1>
            <p class="text-muted mb-0 d-flex align-items-center gap-2">
                <i class="fa fa-map-marker text-primary"></i>
                <?= htmlspecialchars($hotel['address'] ?? '') ?><?php if (!empty($hotel['city'])): ?>, <?= htmlspecialchars($hotel['city']) ?><?php endif; ?>
            </p>
    </div>
    <div class="col-md-3 text-md-end">
        <span class="small text-muted d-block mb-1">Giá tốt nhất từ</span>
        <span class="h3 fw-800 text-primary mb-0"><?= number_format((int)($hotel['price_min'] ?? 0)) ?> đ</span>
    </div>
</div>

<!-- Hotel Gallery Slider -->
<div class="row mb-5">
    <div class="col-12">
        <div id="hotelGallery" class="carousel slide carousel-fade rounded-5 overflow-hidden shadow-lg border" data-bs-ride="carousel">
            <div class="carousel-indicators mb-3">
                <?php if (!empty($gallery)): ?>
                    <button type="button" data-bs-target="#hotelGallery" data-bs-slide-to="0" class="active rounded-circle" style="width:10px;height:10px"></button>
                    <?php foreach (array_slice($gallery, 0, 5) as $i => $g): ?>
                        <button type="button" data-bs-target="#hotelGallery" data-bs-slide-to="<?= $i + 1 ?>" class="rounded-circle" style="width:10px;height:10px"></button>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <div class="carousel-inner" style="min-height: 400px; max-height: 550px;">
                <div class="carousel-item active h-100">
                    <img src="<?= !empty($hotel['image']) ? BASE_URL . '/public/assets/uploads/hotels/' . $hotel['image'] : 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1200&q=80' ?>" 
                            class="d-block w-100 h-100 object-fit-cover">
                </div>
                <?php if (!empty($gallery)): ?>
                    <?php foreach ($gallery as $g): ?>
                        <div class="carousel-item h-100">
                            <img src="<?= BASE_URL . '/public/assets/uploads/hotels/' . $g['image'] ?>" class="d-block w-100 h-100 object-fit-cover">
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#hotelGallery" data-bs-slide="prev">
                <span class="carousel-control-prev-icon bg-dark border-radius-50 p-3" aria-hidden="true"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#hotelGallery" data-bs-slide="next">
                <span class="carousel-control-next-icon bg-dark border-radius-50 p-3" aria-hidden="true"></span>
            </button>
        </div>
    </div>
</div>

<!-- Details & Utilities -->
<div class="row g-5 mb-5">
    <div class="col-lg-8">
        <h4 class="fw-800 mb-4 pb-2 border-bottom">Giới thiệu về khách sạn</h4>
        <div class="text-muted lh-lg mb-5 lead fs-6"><?= nl2br(htmlspecialchars($hotel['information'] ?? '')) ?></div>
        
        <h4 class="fw-800 mb-4 pb-2 border-bottom">Tiện nghi chính</h4>
        <div class="row g-3">
            <?php if (!empty($utilities)): ?>
                <?php foreach ($utilities as $u): ?>
                    <div class="col-md-4 col-6">
                        <div class="d-flex align-items-center gap-2 text-muted">
                            <i class="fa fa-check-circle text-success opacity-75"></i>
                            <span class="fw-500"><?= htmlspecialchars($u['name']) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                    <div class="col-12 text-muted italic small">Thông tin tiện ích đang cập nhật...</div>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="bg-white rounded-4 shadow-sm p-4 sticky-top border" style="top: 100px; z-index: 5;">
            <h5 class="fw-800 mb-3 border-bottom pb-2">Thông tin lưu ý</h5>
            <ul class="list-unstyled small text-muted mb-0 d-flex flex-column gap-3">
                <li class="d-flex gap-3">
                    <i class="fa fa-clock-o text-primary mt-1"></i>
                    <span>Giờ nhận phòng: <strong>14:00</strong></span>
                </li>
                <li class="d-flex gap-3">
                    <i class="fa fa-sign-out text-primary mt-1"></i>
                    <span>Giờ trả phòng: <strong>12:00</strong></span>
                </li>
                <li class="d-flex gap-3">
                    <i class="fa fa-id-card-o text-info mt-1"></i>
                    <span>Mang theo CMND/CCCD khi nhận phòng.</span>
                </li>
            </ul>
        </div>
    </div>
</div>

<!-- Room Selection -->
<h2 class="h3 fw-800 mb-5 border-start border-primary border-4 ps-3">Danh sách loại phòng</h2>
<div class="row g-4 mb-5">
    <?php foreach ($rooms as $r): ?>
        <div class="col-12">
            <div class="hh-room-card bg-white rounded-5 shadow-sm border p-3 transition-all">
                <div class="row g-0">
                    <div class="col-md-4">
                        <div class="room-img-wrapper rounded-4 h-100 overflow-hidden position-relative pointer" 
                                data-bs-toggle="modal" data-bs-target="#roomModal-<?= (int)$r['room_id'] ?>">
                            <img src="<?= !empty($r['image']) ? BASE_URL . '/public/assets/uploads/rooms/' . $r['image'] : 'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=500&q=80' ?>" 
                                    class="w-100 h-100 object-fit-cover shadow-transition">
                            <div class="position-absolute bottom-0 end-0 m-3">
                                <span class="badge bg-dark bg-opacity-75 text-white rounded-pill px-3 py-2 small fw-600">
                                    <i class="fa fa-camera me-1"></i> <?= count($r['gallery'] ?? []) + 1 ?> ảnh
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8 px-4 py-3 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h3 class="h5 fw-800 mb-1"><?= htmlspecialchars($r['room_name']) ?></h3>
                                <div class="d-flex gap-3 text-muted x-small fw-600 text-uppercase tracking-wider">
                                    <span><i class="fa fa-expand me-1"></i> <?= (float)($r['room_width'] ?? 0) ?> m²</span>
                                    <span><i class="fa fa-bed me-1"></i> <?= htmlspecialchars($r['type_bed'] ?? 'Standard') ?></span>
                                </div>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2 fw-700">Sẵn sàng</span>
                            </div>
                        </div>
                        
                        <p class="small text-muted line-clamp-3 mb-4"><?= nl2br(htmlspecialchars($r['information'] ?? '')) ?></p>
                        
                        <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                            <div>
                                <span class="x-small text-muted text-uppercase fw-700 tracking-wider d-block">Giá mỗi đêm</span>
                                <span class="h4 fw-800 text-primary mb-0"><?= number_format((int) $r['price_night']) ?> đ</span>
                            </div>
                            <a href="<?= htmlspecialchars(site_url('Booking/form/' . (int) $r['room_id'])) ?>" class="btn btn-hh-primary px-4 py-2 shadow-sm">Đặt ngay <i class="fa fa-chevron-right ms-1 small"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Reviews Section -->
<div class="row g-5 mb-5">
    <div class="col-lg-8">
        <h4 class="fw-800 mb-5 d-flex align-items-center gap-3">
            Đánh giá khách hàng 
            <span class="badge bg-light text-muted border fw-600 rounded-pill fs-6"><?= count($reviews) ?></span>
        </h4>
        
        <?php if (empty($reviews)): ?>
            <div class="text-center py-5 bg-white rounded-5 border border-dashed mb-5">
                <i class="fa fa-commenting-o h1 text-muted opacity-25 mb-3 d-block"></i>
                <p class="text-muted italic">Khách sạn chưa có đánh giá nào.</p>
            </div>
        <?php else: ?>
            <div class="d-flex flex-column gap-4 mb-5">
                <?php foreach ($reviews as $rev): ?>
                    <div class="bg-white p-4 rounded-4 shadow-sm border border-light">
                        <div class="d-flex justify-content-between mb-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center fw-800" style="width:40px;height:40px">
                                    <?= strtoupper(substr($rev['user_name'] ?? 'U', 0, 1)) ?>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-800"><?= htmlspecialchars($rev['user_name'] ?? 'Khách hàng') ?></h6>
                                    <small class="text-muted x-small"><?= htmlspecialchars($rev['review_date'] ?? '') ?></small>
                                </div>
                            </div>
                            <div class="text-warning">
                                <?= str_repeat('★', (int) ($rev['rating'] ?? 5)) ?>
                            </div>
                        </div>
                        <div class="mb-0 text-muted fs-6"><?= nl2br(htmlspecialchars($rev['coment'] ?? '')) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Post Review -->
        <?php if ($a && ($a['role'] ?? '') === 'customer'): ?>
            <div class="bg-white p-5 rounded-5 border shadow-sm">
                <h5 class="fw-800 mb-4">Để lại đánh giá của bạn</h5>
                <form method="post" action="<?= htmlspecialchars(site_url('Review/store')) ?>">
                    <input type="hidden" name="hotel_id" value="<?= $hid ?>">
                    <div class="mb-4">
                        <label class="form-label x-small fw-800 text-uppercase tracking-wider text-muted">Xếp hạng</label>
                        <div class="d-flex gap-2">
                            <?php for($i=5; $i>=1; $i--): ?>
                                <input type="radio" name="rating" value="<?= $i ?>" id="star-<?= $i ?>" class="btn-check" <?= $i === 5 ? 'checked' : '' ?>>
                                <label class="btn btn-outline-warning btn-sm px-3 rounded-pill" for="star-<?= $i ?>"><?= $i ?> ★</label>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label x-small fw-800 text-uppercase tracking-wider text-muted">Nội dung đánh giá</label>
                        <textarea name="coment" class="form-control border bg-light p-4 rounded-4" rows="4" required placeholder="Chia sẻ trải nghiệm của bạn..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-hh-primary px-5 py-3 shadow">Gửi đánh giá <i class="fa fa-send ms-2"></i></button>
                </form>
            </div>
        <?php elseif (!$a): ?>
            <div class="alert alert-light border rounded-4 py-4 px-5 d-flex align-items-center gap-3 shadow-sm">
                <i class="fa fa-lock text-muted fs-4"></i>
                <p class="mb-0 small text-muted">Vui lòng <a href="javascript:void(0)" onclick="window.hhOpenAuthModal('login')" class="fw-700 text-primary">Đăng nhập</a> để gửi đánh giá.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Section (Teleported to Body via JS) -->
<div id="roomModalsContainer">
    <?php foreach ($rooms as $r): ?>
        <div class="modal fade" id="roomModal-<?= (int)$r['room_id'] ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content border-0 rounded-5 overflow-hidden shadow-lg bg-white">
                    <div class="modal-header border-0 bg-white px-4 py-3 pb-0">
                        <h5 class="modal-title fw-800 h6 text-secondary"><?= htmlspecialchars($r['room_name']) ?> - Album ảnh</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-0 mt-3">
                        <div id="carouselRoom-<?= (int)$r['room_id'] ?>" class="carousel slide" data-bs-ride="carousel" data-bs-interval="false">
                            <?php if (!empty($r['gallery'])): ?>
                                <div class="carousel-indicators mb-3">
                                    <button type="button" data-bs-target="#carouselRoom-<?= (int)$r['room_id'] ?>" data-bs-slide-to="0" class="active rounded-circle" style="width:8px;height:8px"></button>
                                    <?php foreach ($r['gallery'] as $idx => $rg): ?>
                                        <button type="button" data-bs-target="#carouselRoom-<?= (int)$r['room_id'] ?>" data-bs-slide-to="<?= $idx + 1 ?>" class="rounded-circle" style="width:8px;height:8px"></button>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <div class="carousel-inner bg-dark" style="min-height: 400px; max-height: 550px;">
                                <div class="carousel-item active">
                                    <div class="d-flex align-items-center justify-content-center" style="height: 500px;">
                                        <img src="<?= !empty($r['image']) ? BASE_URL . '/public/assets/uploads/rooms/' . $r['image'] : 'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=1200&q=80' ?>" 
                                            class="mw-100 mh-100 object-fit-contain">
                                    </div>
                                </div>
                                <?php if (!empty($r['gallery'])): ?>
                                    <?php foreach ($r['gallery'] as $rg): ?>
                                        <div class="carousel-item">
                                            <div class="d-flex align-items-center justify-content-center" style="height: 500px;">
                                                <img src="<?= BASE_URL . '/public/assets/uploads/rooms/' . htmlspecialchars($rg['image']) ?>" 
                                                    class="mw-100 mh-100 object-fit-contain">
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                            
                            <?php if (!empty($r['gallery'])): ?>
                                <button class="carousel-control-prev" type="button" data-bs-target="#carouselRoom-<?= (int)$r['room_id'] ?>" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon bg-secondary rounded-circle p-3" aria-hidden="true"></span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#carouselRoom-<?= (int)$r['room_id'] ?>" data-bs-slide="next">
                                    <span class="carousel-control-next-icon bg-secondary rounded-circle p-3" aria-hidden="true"></span>
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // MOVE MODALS TO BODY ROOT
    const modalsContainer = document.getElementById('roomModalsContainer');
    if (modalsContainer) {
        document.body.appendChild(modalsContainer);
    }
});
</script>

<style>
.pointer { cursor: pointer; }
.hh-room-card { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); border: 1px solid rgba(0,0,0,0.05) !important; }
.hh-room-card:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(0,0,0,0.08) !important; border-color: var(--hh-primary) !important; }
.room-img-wrapper { min-height: 250px; overflow: hidden; }
.room-img-wrapper img { transition: transform 0.5s ease; }
.room-img-wrapper:hover img { transform: scale(1.05); }
.carousel-item img { transition: transform 0.8s ease; }
.carousel:hover .carousel-item img { transform: scale(1.02); }
.border-dashed { border-style: dashed !important; border-width: 2px !important; }
.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.carousel-control-prev-icon, .carousel-control-next-icon {
    width: 32px;
    height: 32px;
}
</style>
