<section class="hotel-intro py-5 animate-up" style="animation-delay: 0.1s">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <div class="hotel-gallery position-relative rounded-4 overflow-hidden shadow-premium">
                    <img src="<?= !empty($hotel['image']) ? BASE_URL . '/public/assets/uploads/hotels/' . $hotel['image'] : 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=800' ?>" 
                         class="img-fluid w-100 object-fit-cover" 
                         style="height: 450px;">
                    <div class="position-absolute bottom-0 start-0 w-100 p-4 bg-gradient-dark text-white">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <?php for($i=0; $i<$hotel['number_star']; $i++): ?>
                                <i class="fa fa-star text-warning"></i>
                            <?php endfor; ?>
                        </div>
                        <h2 class="h3 fw-800 mb-0"><?= htmlspecialchars($hotel['hotel_name']) ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill mb-3 fw-700 tracking-wider text-uppercase">Chào mừng quý khách</span>
                <h1 class="h2 fw-800 mb-4">Trải nghiệm kỳ nghỉ dưỡng đẳng cấp tại <span class="text-primary"><?= htmlspecialchars($hotel['hotel_name']) ?></span></h1>
                <p class="text-muted fs-5 mb-5 lh-lg">
                    <?= nl2br(htmlspecialchars($hotel['information'] ?: 'Khách sạn của chúng tôi tọa lạc tại vị trí đắc địa, mang lại không gian yên bình và dịch vụ chuyên nghiệp nhất cho kỳ nghỉ của bạn.')) ?>
                </p>

                <div class="row g-4 mb-5">
                    <?php foreach (array_slice($utilities ?? [], 0, 4) as $u): ?>
                        <div class="col-6">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-light p-3 rounded-3 text-primary">
                                    <i class="fa fa-<?= $u['icon'] ?: 'check' ?> fs-5"></i>
                                </div>
                                <span class="fw-700 text-secondary"><?= htmlspecialchars($u['name']) ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="d-flex gap-3">
                    <a href="#rooms" class="btn btn-hh-primary px-5 py-3 shadow-lg">Xem phòng ngay</a>
                    <a href="#about" class="btn btn-hh-outline px-5 py-3">Tìm hiểu thêm</a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.bg-gradient-dark { background: linear-gradient(0deg, rgba(0,0,0,0.8) 0%, transparent 100%); }
.tracking-wider { letter-spacing: 0.1em; }
</style>
