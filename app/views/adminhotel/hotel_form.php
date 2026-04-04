<div class="animate-up">
    <div class="row align-items-center mb-5">
        <div class="col-auto">
            <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-flex align-items-center justify-content-center" style="width:64px;height:64px">
                <i class="fa fa-building fs-3 text-primary"></i>
            </div>
        </div>
        <div class="col px-0">
            <h1 class="h3 fw-800 mb-1">Cấu hình Cơ sở lưu trú</h1>
            <p class="text-muted mb-0">Quản lý cách thế giới nhìn nhận về khách sạn của bạn</p>
        </div>
    </div>

    <form method="post" enctype="multipart/form-data" class="hh-admin-card border-0 shadow-lg p-5">
        <div class="row g-5">
            <!-- Left: Visual Content -->
            <div class="col-lg-5">
                <div class="mb-4">
                    <label class="form-label small fw-800 text-uppercase tracking-wider text-muted mb-3 d-block">Ảnh đại diện khách sạn</label>
                    <div class="image-upload-wrapper text-center">
                        <?php if (!empty($hotel['image'])): ?>
                            <div class="mb-4 position-relative d-inline-block">
                                <img src="<?= BASE_URL . '/public/assets/uploads/hotels/' . $hotel['image'] ?>" alt="Current" class="shadow-lg rounded-4 img-fluid" style="max-height:300px; width:100%; object-fit:cover">
                                <div class="badge bg-success position-absolute top-0 end-0 m-3 px-3 py-2 rounded-pill shadow-sm">
                                    <i class="fa fa-check-circle me-1"></i> Sẵn sàng
                                </div>
                            </div>
                            <input type="hidden" name="old_image" value="<?= htmlspecialchars($hotel['image'] ?? '') ?>">
                        <?php else: ?>
                            <div class="bg-light p-5 rounded-4 border-2 border-dashed border-muted opacity-50 mb-4 d-flex flex-column align-items-center">
                                <i class="fa fa-cloud-upload d-block h1 mb-1 text-muted"></i>
                                <span class="small fw-700">Chưa có ảnh khách sạn</span>
                            </div>
                        <?php endif; ?>
                        
                        <div class="custom-file-input text-start">
                            <input type="file" name="image" class="form-control bg-light border-0 py-3 rounded-3" accept="image/*">
                            <p class="x-small text-muted mt-2 ps-1"><i class="fa fa-info-circle me-1"></i> Tải ảnh đại diện chính của khách sạn.</p>
                        </div>
                    </div>
                </div>

                <!-- Gallery Section -->
                <div class="mt-5 pt-4 border-top">
                    <label class="form-label small fw-800 text-uppercase tracking-wider text-muted mb-3 d-block">Thư viện ảnh khách sạn</label>
                    <div class="row g-3 mb-4">
                        <?php if (!empty($hotelImages)): ?>
                            <?php foreach ($hotelImages as $img): ?>
                                <div class="col-4 position-relative">
                                    <div class="gallery-item-wrapper h-100">
                                        <img src="<?= BASE_URL . '/public/assets/uploads/hotels/' . $img['image'] ?>" 
                                             class="rounded-3 w-100 h-100 shadow-sm object-fit-cover" 
                                             style="min-height: 80px; max-height: 100px;">
                                        <div class="position-absolute top-0 end-0 p-1">
                                            <input type="checkbox" name="remove_gallery[]" value="<?= $img['id'] ?>" class="form-check-input shadow-sm border-danger" title="Xóa ảnh này">
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="col-12">
                                <div class="bg-light p-3 rounded-3 text-center border border-dashed">
                                    <span class="small text-muted italic">Thư viện ảnh đang trống</span>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="custom-file-input">
                        <input type="file" name="gallery[]" class="form-control bg-light border-0 py-3 rounded-3" accept="image/*" multiple>
                        <p class="x-small text-muted mt-2"><i class="fa fa-plus-circle me-1"></i> Chọn nhiều ảnh để tải lên thư viện.</p>
                    </div>
                </div>
            </div>

            <!-- Right: Content Fields -->
            <div class="col-lg-7 border-start ps-5">
                <div class="row g-4">
                    <div class="col-12">
                        <label class="form-label small fw-700 text-uppercase tracking-wider">Tên chính thức khách sạn</label>
                        <input name="hotel_name" class="form-control bg-light border-0 py-3 px-4 rounded-3 fw-600" required value="<?= htmlspecialchars($hotel['hotel_name']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-700 text-uppercase tracking-wider">Số điện thoại liên hệ</label>
                        <input name="hotel_number_phone" class="form-control bg-light border-0 py-3 px-4 rounded-3" value="<?= htmlspecialchars($hotel['hotel_number_phone'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-700 text-uppercase tracking-wider">Xếp hạng sao</label>
                        <select name="number_star" class="form-select bg-light border-0 py-3 px-4 rounded-3 h-100">
                            <?php for($i=1; $i<=5; $i++): ?>
                                <option value="<?= $i ?>" <?= ( (int)($hotel['number_star'] ?? 3) === $i) ? 'selected' : '' ?>><?= $i ?> sao</option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-700 text-uppercase tracking-wider">Thành phố / Tỉnh</label>
                        <select name="city" id="city-select" class="form-select bg-light border-0 py-3 px-4 rounded-3 h-100" required>
                             <option value="<?= htmlspecialchars($hotel['city'] ?? '') ?>"><?= !empty($hotel['city']) ? htmlspecialchars($hotel['city']) : '-- Chọn tỉnh thành --' ?></option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-700 text-uppercase tracking-wider">Xã / Phường</label>
                        <select name="ward" id="ward-select" class="form-select bg-light border-0 py-3 px-4 rounded-3 h-100">
                             <option value="<?= htmlspecialchars($hotel['ward'] ?? '') ?>"><?= !empty($hotel['ward']) ? htmlspecialchars($hotel['ward']) : '-- Chọn xã / phường --' ?></option>
                        </select>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label small fw-700 text-uppercase tracking-wider">Số nhà, tên đường (Địa chỉ chi tiết)</label>
                        <input name="detailed_address" class="form-control bg-light border-0 py-3 px-4 rounded-3" value="<?= htmlspecialchars($hotel['address'] ?? '') ?>" placeholder="Ví dụ: 123 Đường Trần Hưng Đạo...">
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label small fw-700 text-uppercase tracking-wider">Giá khởi điểm (Min)</label>
                        <div class="input-group">
                            <input type="number" name="price_min" class="form-control bg-light border-0 py-3 px-4 rounded-start-3" value="<?= (int) ($hotel['price_min'] ?? 0) ?>">
                            <span class="input-group-text bg-light border-0 rounded-end-3 text-muted">đ</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-700 text-uppercase tracking-wider">Giá mặc định (Default)</label>
                        <div class="input-group">
                            <input type="number" name="default_price" class="form-control bg-light border-0 py-3 px-4 rounded-start-3" value="<?= (int) ($hotel['default_price'] ?? 0) ?>">
                            <span class="input-group-text bg-light border-0 rounded-end-3 text-muted">đ</span>
                        </div>
                    </div>

                    <!-- Utilities Checkboxes -->
                    <div class="col-12 border-top pt-4 mt-4">
                        <label class="form-label small fw-800 text-uppercase tracking-wider text-muted mb-3 d-block">Tiện ích khách sạn</label>
                        <div class="row g-3">
                            <?php foreach ($allUtilities as $ut): ?>
                                <div class="col-md-4 col-sm-6">
                                    <div class="form-check custom-checkbox">
                                        <input class="form-check-input" type="checkbox" name="utilities[]" value="<?= $ut['id'] ?>" id="util-<?= $ut['id'] ?>" <?= in_array($ut['id'], $selectedUtilities ?? []) ? 'checked' : '' ?>>
                                        <label class="form-check-label small fw-600" for="util-<?= $ut['id'] ?>">
                                            <?= htmlspecialchars($ut['name']) ?>
                                        </label>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="col-12 mt-4 pt-4 border-top">
                        <label class="form-label small fw-700 text-uppercase tracking-wider">Thông tin mô tả & Chính sách</label>
                        <textarea name="information" class="form-control bg-light border-0 py-3 px-4 rounded-3" rows="5" placeholder="Viết giới thiệu về khách sạn..."><?= htmlspecialchars($hotel['information'] ?? '') ?></textarea>
                    </div>
                    <div class="col-12 pt-4">
                        <button type="submit" class="btn btn-hh-primary px-5 py-3 shadow-lg">Lưu thông tin khách sạn <i class="fa fa-save ms-2"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const citySelect = document.getElementById('city-select');
    const wardSelect = document.getElementById('ward-select');
    const currentCity = "<?= str_replace('"', '\"', $hotel['city'] ?? '') ?>";
    const currentWard = "<?= str_replace('"', '\"', $hotel['ward'] ?? '') ?>";
    
    fetch('<?= BASE_URL ?>/public/assets/data/vn_locations.json')
        .then(response => response.json())
        .then(data => {
            citySelect.innerHTML = '<option value="">-- Chọn tỉnh thành --</option>';
            data.forEach(item => {
                const opt = document.createElement('option');
                opt.value = item.name;
                opt.textContent = item.name;
                if (item.name === currentCity) opt.selected = true;
                citySelect.appendChild(opt);
            });

            const updateWards = () => {
                const selectedCityName = citySelect.value;
                wardSelect.innerHTML = '<option value="">-- Chọn xã / phường --</option>';
                
                const cityData = data.find(item => item.name === selectedCityName);
                if (cityData && cityData.wards) {
                    cityData.wards.forEach(w => {
                        const opt = document.createElement('option');
                        opt.value = w;
                        opt.textContent = w;
                        if (w === currentWard) opt.selected = true;
                        wardSelect.appendChild(opt);
                    });
                }
            };

            citySelect.addEventListener('change', updateWards);
            if (currentCity) updateWards();
        })
        .catch(err => console.error('Lỗi tải dữ liệu địa điểm:', err));
});
</script>

<style>
.image-upload-wrapper img { transition: all 0.4s; }
.image-upload-wrapper:hover img { transform: scale(1.02); box-shadow: 0 10px 40px rgba(0,0,0,0.15) !important; }
.tracking-wider { letter-spacing: 0.08em; }
.border-dashed { border-style: dashed !important; border-width: 2px !important; }
.custom-checkbox .form-check-input:checked {
    background-color: var(--hh-primary);
    border-color: var(--hh-primary);
}
</style>
