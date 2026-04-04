<section class="hh-section py-5" id="featured">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <span class="section-tag">Gợi ý cho bạn</span>
                <h2 class="hh-section-title mb-0">Vi vu gần nhà</h2>
                <p class="text-muted mt-2">Những địa điểm hấp dẫn nhất gần bạn</p>
            </div>
            <div class="d-none d-md-flex gap-2">
                 <button class="btn btn-hh-outline rounded-circle p-0 d-flex align-items-center justify-content-center" style="width:45px;height:45px;" data-bs-target="#carouselDomestic" data-bs-slide="prev">
                     <i class="fa fa-chevron-left"></i>
                 </button>
                 <button class="btn btn-hh-outline rounded-circle p-0 d-flex align-items-center justify-content-center" style="width:45px;height:45px;" data-bs-target="#carouselDomestic" data-bs-slide="next">
                     <i class="fa fa-chevron-right"></i>
                 </button>
            </div>
        </div>

        <div id="carouselDomestic" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <?php
                $slides = [
                    [
                        ['name' => 'InterContinental Danang', 'city' => 'Đà Nẵng', 'price' => '8.500.000', 'stars' => 5, 'img' => 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=500&q=80'],
                        ['name' => 'Pullman Phu Quoc', 'city' => 'Phú Quốc', 'price' => '3.200.000', 'stars' => 5, 'img' => 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=500&q=80'],
                        ['name' => 'Anantara Mui Ne', 'city' => 'Phan Thiết', 'price' => '5.200.000', 'stars' => 5, 'img' => 'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?auto=format&fit=crop&w=500&q=80'],
                        ['name' => 'Hôtel de la Coupole', 'city' => 'Sa Pa', 'price' => '3.800.000', 'stars' => 5, 'img' => 'https://images.unsplash.com/photo-1508913922359-2489a74fe4af?auto=format&fit=crop&w=500&q=80'],
                    ],
                    [
                        ['name' => 'Vinpearl Luxury Nha Trang', 'city' => 'Nha Trang', 'price' => '4.500.000', 'stars' => 5, 'img' => 'https://images.unsplash.com/photo-1445019980597-93fa8acb246c?auto=format&fit=crop&w=500&q=80'],
                        ['name' => 'Caravelle Saigon', 'city' => 'TP. Hồ Chí Minh', 'price' => '3.500.000', 'stars' => 5, 'img' => 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=500&q=80'],
                        ['name' => 'Sofitel Legend Metropole', 'city' => 'Hà Nội', 'price' => '6.900.000', 'stars' => 5, 'img' => 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?auto=format&fit=crop&w=500&q=80'],
                        ['name' => 'Legacy Yen Tu', 'city' => 'Quảng Ninh', 'price' => '4.100.000', 'stars' => 5, 'img' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=500&q=80'],
                    ]
                ];

                foreach ($slides as $index => $hotels): ?>
                    <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                        <div class="row g-4 overflow-visible py-2">
                            <?php foreach ($hotels as $h): 
                                // Local image check
                                $img = $h['img'];
                                if (!empty($h['image'])) {
                                    $img = BASE_URL . '/public/assets/uploads/hotels/' . $h['image'];
                                }
                            ?>
                                <div class="col-6 col-md-3">
                                    <div class="hh-hotel-card-premium">
                                        <div class="card-img-wrapper">
                                            <img src="<?= $img ?>" alt="<?= $h['name'] ?>">
                                            <div class="card-overlay">
                                                <button class="btn btn-wishlist"><i class="fa fa-heart-o"></i></button>
                                                <div class="card-badge"><?= $h['city'] ?></div>
                                            </div>
                                        </div>
                                        <div class="card-info p-3">
                                            <div class="d-flex gap-1 mb-2">
                                                <?php for($i=0; $i<$h['stars']; $i++): ?>
                                                    <i class="fa fa-star text-warning small"></i>
                                                <?php endfor; ?>
                                            </div>
                                            <h4 class="h6 text-truncate mb-1"><?= $h['name'] ?></h4>
                                            <p class="mb-0 text-primary fw-bold small">Chỉ từ <?= $h['price'] ?>đ</p>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<style>
.hh-hotel-card-premium {
    background: #fff;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    border: 1px solid rgba(0,0,0,0.03);
    height: 100%;
}
.hh-hotel-card-premium:hover {
    transform: translateY(-12px);
    box-shadow: 0 30px 60px rgba(0,0,0,0.12);
}
/* ... rest of the styles ... */
.card-img-wrapper {
    position: relative;
    aspect-ratio: 3/4;
    overflow: hidden;
    background: #f1f5f9;
}
.card-img-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s ease;
}
.hh-hotel-card-premium:hover .card-img-wrapper img {
    transform: scale(1.1);
}
.card-overlay {
    position: absolute;
    inset: 0;
    padding: 1.25rem;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    background: linear-gradient(0deg, rgba(0,0,0,0.3) 0%, transparent 40%);
}
.btn-wishlist {
    align-self: flex-end;
    background: rgba(255,255,255,0.2);
    backdrop-filter: blur(8px);
    border: none;
    color: #fff;
    width: 38px;
    height: 38px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
}
.btn-wishlist:hover {
    background: #ff4757;
    color: #fff;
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
</style>