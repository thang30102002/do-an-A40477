<div class="hh-section pt-4 bg-light min-vh-100">
    <div class="container">
        <div class="row g-4">
            <!-- Sidebar Filter -->
            <div class="col-lg-3">
                <div class="bg-white rounded-4 shadow-sm p-4 sticky-top" style="top: 100px; border: 1px solid rgba(0,0,0,0.05);">
                    <h5 class="fw-800 mb-4 d-flex align-items-center gap-2">
                        <i class="fa fa-sliders text-primary"></i> Bộ lọc tìm kiếm
                    </h5>
                    <form action="<?= site_url('Hotel/search') ?>" method="GET">
                        <div class="mb-4">
                            <label class="form-label small fw-700 text-uppercase tracking-wider text-muted">Từ khóa</label>
                            <input type="text" name="q" class="form-control bg-light border-0 py-2 rounded-3" value="<?= htmlspecialchars($q ?? '') ?>" placeholder="Tên KS, địa chỉ...">
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-700 text-uppercase tracking-wider text-muted">Thành phố</label>
                            <select name="city" id="city-filter-select" class="form-select bg-light border-0 py-2 rounded-3">
                                <option value="">Tất cả thành phố</option>
                                <?php if(!empty($city)): ?>
                                    <option value="<?= htmlspecialchars($city) ?>" selected><?= htmlspecialchars($city) ?></option>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-700 text-uppercase tracking-wider text-muted">Hạng sao</label>
                            <select name="stars" class="form-select bg-light border-0 py-2 rounded-3">
                                <option value="0">Tất cả hạng sao</option>
                                <?php for($i=1; $i<=5; $i++): ?>
                                    <option value="<?= $i ?>" <?= (isset($stars) && $stars == $i) ? 'selected' : '' ?>><?= $i ?> sao</option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="row g-2 mb-4">
                            <div class="col-6">
                                <label class="form-label small fw-700 text-uppercase tracking-wider text-muted">Giá từ</label>
                                <input type="number" name="min_price" class="form-control bg-light border-0 py-2 rounded-3" value="<?= isset($minPrice) && $minPrice > 0 ? $minPrice : '' ?>" placeholder="Min">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-700 text-uppercase tracking-wider text-muted">Đến</label>
                                <input type="number" name="max_price" class="form-control bg-light border-0 py-2 rounded-3" value="<?= isset($maxPrice) && $maxPrice > 0 ? $maxPrice : '' ?>" placeholder="Max">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-hh-primary w-100 py-3 shadow-sm">Tìm kiếm ngay</button>
                        <?php if(!empty($q) || !empty($city) || (isset($stars) && $stars > 0) || (isset($minPrice) && $minPrice > 0) || (isset($maxPrice) && $maxPrice > 0)): ?>
                            <a href="<?= site_url('Hotel/search') ?>" class="btn btn-link w-100 mt-2 text-decoration-none small text-muted">Xóa tất cả bộ lọc</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>

            <!-- Main Results -->
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h4 fw-800 mb-0">Kết quả tìm kiếm</h1>
                    <span class="badge bg-white text-muted border px-3 py-2 rounded-pill shadow-sm small fw-600">
                        <?= count($hotels) ?> khách sạn được tìm thấy
                    </span>
                </div>
                
                <?php if (empty($hotels)): ?>
                    <div class="bg-white rounded-5 shadow-sm p-5 text-center my-5 border border-dashed">
                        <div class="bg-light d-inline-flex p-4 rounded-circle mb-4">
                            <i class="fa fa-search-minus h1 text-muted opacity-50 mb-0"></i>
                        </div>
                        <h3 class="h5 fw-700">Rất tiếc, không tìm thấy kết quả</h3>
                        <p class="text-muted mx-auto" style="max-width: 400px;">Chúng tôi không tìm thấy khách sạn nào phù hợp với yêu cầu của bạn. Thử thay đổi từ khóa hoặc mở rộng bộ lọc.</p>
                        <a href="<?= site_url('Hotel/search') ?>" class="btn btn-hh-outline mt-3">Hiển thị tất cả khách sạn</a>
                    </div>
                <?php else: ?>
                    <div class="row g-4">
                        <?php foreach ($hotels as $h): ?>
                            <div class="col-md-6 col-xl-4">
                                <article class="hh-hotel-card-premium h-100 shadow-sm">
                                    <div class="card-img-wrapper">
                                        <img src="<?= !empty($h['image']) ? BASE_URL . '/public/assets/uploads/hotels/' . $h['image'] : 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=500&q=80' ?>" 
                                             class="w-100 h-100 object-fit-cover">
                                        <div class="card-overlay p-3">
                                            <div class="card-badge"><?= htmlspecialchars($h['city'] ?? 'Vietnam') ?></div>
                                        </div>
                                    </div>
                                    <div class="card-info p-4 d-flex flex-column">
                                        <div class="d-flex gap-1 mb-2">
                                            <?php for($i=0; $i<(int)($h['number_star'] ?? 3); $i++): ?>
                                                <i class="fa fa-star text-warning small"></i>
                                            <?php endfor; ?>
                                        </div>
                                        <h3 class="h6 fw-800 text-truncate mb-2">
                                            <a href="<?= site_url('Hotel/detail/'.$h['hotel_id']) ?>" class="text-dark text-decoration-none hover-primary"><?= htmlspecialchars($h['hotel_name']) ?></a>
                                        </h3>
                                        <p class="small text-muted mb-4 line-clamp-2" style="font-size: 0.85rem; height: 38px; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
                                            <i class="fa fa-map-marker text-primary me-1 py-1"></i> <?= htmlspecialchars($h['address'] ?? '') ?>
                                        </p>
                                        <div class="mt-auto d-flex justify-content-between align-items-center pt-3 border-top">
                                            <div>
                                                <span class="x-small text-muted d-block" style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.05em;">Chỉ từ</span>
                                                <span class="fw-800 text-primary h5 mb-0"><?= number_format((int)$h['price_min']) ?> đ</span>
                                            </div>
                                            <a href="<?= site_url('Hotel/detail/'.$h['hotel_id']) ?>" class="btn btn-hh-primary btn-sm px-3 rounded-pill shadow-sm">Chi tiết</a>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
.hh-hotel-card-premium {
    background: #fff;
    border-radius: 24px;
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    border: 1px solid rgba(0,0,0,0.05);
}
.hh-hotel-card-premium:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.08) !important;
    border-color: var(--hh-primary);
}
.card-img-wrapper {
    position: relative;
    aspect-ratio: 4/3;
    overflow: hidden;
    background: #f1f5f9;
}
.card-img-wrapper img {
    transition: transform 0.6s ease;
}
.hh-hotel-card-premium:hover .card-img-wrapper img {
    transform: scale(1.1);
}
.card-overlay {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    background: linear-gradient(0deg, transparent 70%, rgba(0,0,0,0.2) 100%);
}
.card-badge {
    background: rgba(255,255,255,0.9);
    backdrop-filter: blur(4px);
    padding: 4px 12px;
    border-radius: 100px;
    font-size: 0.75rem;
    font-weight: 700;
    color: var(--hh-secondary);
    width: fit-content;
}
.hover-primary:hover { color: var(--hh-primary) !important; }
.border-dashed { border-style: dashed !important; border-width: 2px !important; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const citySelect = document.getElementById('city-filter-select');
    const currentCity = "<?= str_replace('"', '\"', $city ?? '') ?>";
    
    fetch('<?= BASE_URL ?>/public/assets/data/vn_locations.json')
        .then(response => response.json())
        .then(data => {
            citySelect.innerHTML = '<option value="">Tất cả thành phố</option>';
            data.forEach(item => {
                const opt = document.createElement('option');
                opt.value = item.name;
                opt.textContent = item.name;
                if (item.name === currentCity) opt.selected = true;
                citySelect.appendChild(opt);
            });
        })
        .catch(err => console.error('Lỗi tải địa điểm:', err));
});
</script>
