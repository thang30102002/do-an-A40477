<section class="hh-section py-5 bg-white">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <span class="section-tag" style="background:rgba(249,115,22,0.1); color:hsl(14, 91%, 63%)">Khám phá Châu Á</span>
                <h2 class="hh-section-title mb-0">Điểm đến Quốc tế</h2>
                <p class="text-muted mt-2">Trải nghiệm những dịch vụ đẳng cấp thế giới</p>
            </div>
            <div class="d-none d-md-flex gap-2">
                 <button class="btn btn-hh-outline rounded-circle p-0 d-flex align-items-center justify-content-center" style="width:45px;height:45px;" data-bs-target="#carouselAsia" data-bs-slide="prev">
                     <i class="fa fa-chevron-left"></i>
                 </button>
                 <button class="btn btn-hh-outline rounded-circle p-0 d-flex align-items-center justify-content-center" style="width:45px;height:45px;" data-bs-target="#carouselAsia" data-bs-slide="next">
                     <i class="fa fa-chevron-right"></i>
                 </button>
            </div>
        </div>

        <div id="carouselAsia" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner overflow-visible">
                <?php
                $slides_asia = [
                    [
                        ['name' => 'Marina Bay Sands', 'city' => 'Singapore', 'price' => '12.500.000', 'stars' => 5, 'img' => 'https://images.unsplash.com/photo-1527786356703-4b100091cd2c?auto=format&fit=crop&w=500&q=80'],
                        ['name' => 'The Peninsula', 'city' => 'Bangkok', 'price' => '4.200.000', 'stars' => 5, 'img' => 'https://images.unsplash.com/photo-1504609773096-104ff2c73ba4?auto=format&fit=crop&w=500&q=80'],
                        ['name' => 'Park Hyatt Tokyo', 'city' => 'Tokyo', 'price' => '15.100.000', 'stars' => 5, 'img' => 'https://images.unsplash.com/photo-1503899036084-c55cdd92da26?auto=format&fit=crop&w=500&q=80'],
                        ['name' => 'Ayana Resort', 'city' => 'Bali', 'price' => '6.800.000', 'stars' => 5, 'img' => 'https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?auto=format&fit=crop&w=500&q=80'],
                    ]
                ];

                foreach ($slides_asia as $index => $hotels): ?>
                    <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                        <div class="row g-4">
                            <?php foreach ($hotels as $h): ?>
                                <div class="col-6 col-md-3">
                                    <div class="hh-hotel-card-premium">
                                        <div class="card-img-wrapper">
                                            <img src="<?= $h['img'] ?>" alt="<?= $h['name'] ?>">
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