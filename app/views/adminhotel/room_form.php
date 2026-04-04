<div class="animate-up">
    <div class="mb-5 d-flex align-items-center gap-3">
        <a href="<?= htmlspecialchars(site_url('Adminhotel/rooms')) ?>" class="btn btn-hh-outline rounded-circle p-0 d-flex align-items-center justify-content-center" style="width:42px;height:42px"><i class="fa fa-arrow-left"></i></a>
        <div>
            <h1 class="h3 fw-800 mb-1"><?= $room ? 'Cập nhật' : 'Thêm mới' ?> loại phòng</h1>
            <p class="text-muted mb-0"><?= htmlspecialchars($hotel['hotel_name']) ?> — Quản lý cơ sở vật chất</p>
        </div>
    </div>

    <form method="post" enctype="multipart/form-data" class="hh-admin-card shadow-lg border-0 p-5 mt-4" style="max-width:900px">
        <div class="row g-4 mb-5">
            <div class="col-md-5">
                <label class="form-label small fw-800 text-uppercase tracking-wider">Ảnh đặc trưng của phòng</label>
                <div class="mb-3">
                    <?php if (!empty($room['image'])): ?>
                        <div class="mb-3">
                            <img src="<?= BASE_URL . '/public/assets/uploads/rooms/' . $room['image'] ?>" alt="Current" class="w-100 rounded-4 shadow-sm" style="height:250px; object-fit:cover">
                            <input type="hidden" name="old_image" value="<?= htmlspecialchars($room['image'] ?? '') ?>">
                        </div>
                    <?php else: ?>
                        <div class="bg-light p-5 rounded-4 border-2 border-dashed border-muted text-center opacity-50 mb-3">
                           <i class="fa fa-picture-o h2 text-muted mb-1"></i>
                           <p class="small mb-0">Chưa có ảnh</p>
                        </div>
                    <?php endif; ?>
                    <input type="file" name="image" class="form-control bg-light border-0 py-3 rounded-3" accept="image/*">
                </div>

                <!-- Room Gallery Section -->
                <div class="mt-5 pt-4 border-top">
                    <label class="form-label small fw-800 text-uppercase tracking-wider text-muted mb-3 d-block">Thư viện ảnh chi tiết phòng</label>
                    <div class="row g-2 mb-3">
                        <?php if (!empty($roomImages)): ?>
                            <?php foreach ($roomImages as $img): ?>
                                <div class="col-4 position-relative">
                                    <img src="<?= BASE_URL . '/public/assets/uploads/rooms/' . $img['image'] ?>" 
                                         class="rounded-3 w-100 shadow-sm object-fit-cover" style="height: 80px;">
                                    <div class="position-absolute top-0 end-0 p-1">
                                        <input type="checkbox" name="remove_gallery[]" value="<?= $img['id'] ?>" class="form-check-input border-danger shadow-sm">
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                             <div class="col-12"><p class="x-small text-muted italic">Thư viện ảnh đang trống</p></div>
                        <?php endif; ?>
                    </div>
                    <input type="file" name="gallery[]" class="form-control bg-light border-0 py-3 rounded-3" accept="image/*" multiple>
                    <p class="x-small text-muted mt-2"><i class="fa fa-plus-circle"></i> Chọn nhiều ảnh để tải lên thư viện phòng.</p>
                </div>
            </div>
            
            <div class="col-md-7">
                <div class="row g-4">
                    <div class="col-12">
                        <label class="form-label small fw-800 text-uppercase tracking-wider">Tên loại phòng</label>
                        <input name="room_name" class="form-control bg-light border-0 py-3 px-4 rounded-3 h5 fw-700 mb-0" required value="<?= htmlspecialchars($room['room_name'] ?? '') ?>" placeholder="VD: Deluxe King, Suite View Biển...">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-800 text-uppercase tracking-wider">Thông tin chi tiết</label>
                        <textarea name="information" class="form-control bg-light border-0 py-3 px-4 rounded-3" rows="4" placeholder="Giới thiệu về tiện ích trong phòng..."><?= htmlspecialchars($room['information'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <hr class="my-5 opacity-10">

        <div class="row g-4">
            <div class="col-md-4">
                <label class="form-label small fw-800 text-uppercase tracking-wider">Sức chứa (Khách)</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-0 rounded-start-3 text-muted"><i class="fa fa-users"></i></span>
                    <input type="number" name="quantity_client" class="form-control bg-light border-0 py-3 rounded-end-3" value="<?= (int) ($room['quantity_client'] ?? 2) ?>">
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-800 text-uppercase tracking-wider">Giá niêm yết (VND)</label>
                <div class="input-group">
                    <input type="number" name="price_night" class="form-control bg-light border-0 py-3 ps-4 rounded-start-3 fw-700" required value="<?= (int) ($room['price_night'] ?? 0) ?>">
                    <span class="input-group-text bg-light border-0 rounded-end-3 text-muted">đ / đêm</span>
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-800 text-uppercase tracking-wider">Số lượng phòng thực tế</label>
                <input type="number" name="number_rooms" class="form-control bg-light border-0 py-3 px-4 rounded-3" value="<?= (int) ($room['number_rooms'] ?? 1) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-800 text-uppercase tracking-wider">Diện tích (m²)</label>
                <input type="text" name="room_width" class="form-control bg-light border-0 py-3 px-4 rounded-3" value="<?= htmlspecialchars((string) ($room['room_width'] ?? '')) ?>" placeholder="VD: 32">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-800 text-uppercase tracking-wider">Loại giường</label>
                <input name="type_bed" class="form-control bg-light border-0 py-3 px-4 rounded-3" value="<?= htmlspecialchars($room['type_bed'] ?? '') ?>" placeholder="VD: 01 Giường King lớn">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-800 text-uppercase tracking-wider">Thuế & Phí (VND)</label>
                <input type="number" name="taxes_and_feeds" class="form-control bg-light border-0 py-3 px-4 rounded-3" value="<?= (int) ($room['taxes_and_feeds'] ?? 0) ?>">
            </div>
        </div>

        <div class="mt-5 pt-4">
            <button type="submit" class="btn btn-hh-primary px-5 py-3 shadow-lg me-3">Lưu thông tin phòng <i class="fa fa-save ms-2"></i></button>
            <a href="<?= htmlspecialchars(site_url('Adminhotel/rooms')) ?>" class="btn btn-link text-muted text-decoration-none small">Hủy & Quay lại</a>
        </div>
    </form>
</div>

<style>
.border-dashed { border-style: dashed !important; border-width: 2px !important; }
.tracking-wider { letter-spacing: 0.1em; }
</style>
