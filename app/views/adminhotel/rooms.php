<div class="d-flex justify-content-between align-items-center mb-5 animate-up">
    <div>
        <h1 class="h3 fw-800 mb-1">Cấu trúc phòng</h1>
        <p class="text-muted mb-0"><?= htmlspecialchars($hotel['hotel_name']) ?> — Quản lý danh mục loại phòng</p>
    </div>
    <a href="<?= htmlspecialchars(site_url('Adminhotel/roomAdd')) ?>" class="btn btn-hh-primary py-2 px-4 shadow-sm">
        <i class="fa fa-plus me-2"></i> Thêm loại phòng
    </a>
</div>

<div class="row g-4 animate-up" style="animation-delay: 0.1s">
<?php if (empty($rooms)): ?>
    <div class="col-12">
        <div class="hh-admin-card text-center py-5">
            <div class="bg-light p-3 rounded-circle d-inline-flex mb-3"><i class="fa fa-bed fs-4 text-muted"></i></div>
            <h5 class="h6 fw-700">Chưa có loại phòng</h5>
            <p class="text-muted small mb-0 px-5">Bạn cần tạo ít nhất một loại phòng để khách hàng có thể đặt chỗ tại khách sạn của bạn.</p>
        </div>
    </div>
<?php else: ?>
    <?php foreach ($rooms as $r): ?>
        <div class="col-md-6 col-xl-4">
            <div class="room-card card border-0 shadow-sm overflow-hidden h-100">
                <div class="room-img-preview bg-light position-relative" style="height: 200px; overflow:hidden">
                    <img src="<?= !empty($r['image']) ? BASE_URL . '/public/assets/uploads/rooms/' . $r['image'] : 'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=500&q=80' ?>" alt="<?= $r['room_name'] ?>" class="w-100 h-100 object-fit-cover transition">
                    <div class="badge bg-white text-dark rounded-pill shadow-sm py-2 px-3 m-3 position-absolute top-0 start-0 fw-700 small">
                        <i class="fa fa-users me-1 text-primary"></i> <?= (int) $r['quantity_client'] ?> Khách
                    </div>
                </div>
                <div class="card-body p-4 d-flex flex-column h-100">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h3 class="h5 fw-800 mb-0"><?= htmlspecialchars($r['room_name']) ?></h3>
                        <div class="text-primary fw-800 h5 mb-0"><?= number_format((int) $r['price_night']) ?> <small class="text-muted fw-400" style="font-size:0.6em">đ/đêm</small></div>
                    </div>
                    <p class="text-muted small mb-4 line-clamp-2"><?= htmlspecialchars($r['information'] ?: 'Không có mô tả') ?></p>
                    
                    <div class="d-flex gap-3 mb-4 mt-auto">
                        <div class="small d-flex align-items-center gap-2 text-muted">
                            <i class="fa fa-expand text-primary"></i> <?= $r['room_width'] ?> m²
                        </div>
                        <div class="small d-flex align-items-center gap-2 text-muted">
                            <i class="fa fa-list text-primary"></i> <?= (int) $r['number_rooms'] ?> Phòng
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <a href="<?= htmlspecialchars(site_url('Adminhotel/roomEdit/' . (int) $r['room_id'])) ?>" class="btn btn-hh-outline flex-grow-1 btn-sm py-2">
                            <i class="fa fa-pencil me-1"></i> Chỉnh sửa
                        </a>
                        <a href="<?= htmlspecialchars(site_url('Adminhotel/roomDelete/' . (int) $r['room_id'])) ?>" class="btn btn-outline-danger btn-sm p-2" onclick="return confirm('Xóa loại phòng này?');" title="Xóa">
                            <i class="fa fa-trash"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
</div>

<style>
.room-card { transition: all 0.3s; border-radius: 20px !important; border: 1px solid rgba(0,0,0,0.02) !important; }
.room-card:hover { transform: translateY(-8px); box-shadow: 0 15px 30px rgba(0,0,0,0.06) !important; border-color: var(--hh-primary) !important; }
.room-card:hover .room-img-preview img { transform: scale(1.05); }
.line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
</style>
