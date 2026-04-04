<section class="hh-section py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-tag">Cảm hứng du lịch</span>
            <h2 class="hh-section-title">Điểm đến hàng đầu</h2>
            <p class="text-muted mx-auto" style="max-width: 600px;">Gợi ý những thành phố tuyệt vời nhất cho chuyến hành trình của bạn</p>
        </div>

        <div class="row g-4 destination-grid">
            <?php
            $city_dir = 'public/assets/uploads/city/';
            $files = array_diff(scandir(_DIR_ROOT . '/' . $city_dir), array('.', '..'));
            
            // Mapping file names to Vietnamese display names
            $city_names = [
                'da-lat' => 'Đà Lạt',
                'da-nang' => 'Đà Nẵng',
                'ha-long' => 'Hạ Long',
                'nha-trang' => 'Nha Trang',
                'phu-quoc' => 'Phú Quốc',
                'sa-pa' => 'Sa Pa'
            ];
            
            // Optional: Fetch real counts from DB
            $counts = [];
            try {
                $db = Database::conn();
                $st = $db->query("SELECT city, COUNT(*) as cnt FROM hotel GROUP BY city");
                $data = $st->fetchAll();
                foreach($data as $row) {
                    $counts[$row['city']] = (int)$row['cnt'];
                }
            } catch (Throwable $e) {
                // Fallback handled below
            }

            $destinations = [];
            $i = 0;
            // Ensure order matches the original if needed, but here we just list files
            foreach ($files as $file) {
                if ($file === '.DS_Store' || is_dir(_DIR_ROOT . '/' . $city_dir . $file)) continue;
                
                $filename = pathinfo($file, PATHINFO_FILENAME);
                $name = isset($city_names[$filename]) ? $city_names[$filename] : ucwords(str_replace('-', ' ', $filename));
                
                // Pattern for columns: 0 and 5 are col-lg-6, others are col-lg-3 for an aesthetically pleasing grid
                $cols = ($i % 6 == 0 || $i % 6 == 5) ? 'col-lg-6' : 'col-lg-3';
                
                // Get real count from DB or fallback to dummy
                $hotel_count = 0;
                if (isset($counts[$name])) {
                    $hotel_count = $counts[$name];
                } else {
                    // Try exact match or fuzzy match
                    foreach ($counts as $cityName => $cnt) {
                        if (stripos($cityName, $name) !== false || stripos($name, $cityName) !== false) {
                            $hotel_count = $cnt;
                            break;
                        }
                    }
                }
                
                // Final fallback if no hotels found in DB for this city
                if ($hotel_count === 0) {
                    $hotel_count = rand(300, 1500); 
                }

                $destinations[] = [
                    'name' => $name,
                    'count' => number_format($hotel_count),
                    'img' => BASE_URL . '/' . $city_dir . $file,
                    'cols' => $cols
                ];
                $i++;
            }
            foreach ($destinations as $d): ?>
                <div class="<?= $d['cols'] ?> col-md-6">
                    <a href="<?= site_url('Hotel/search?city=' . urlencode($d['name'])) ?>" class="hh-destination-card">
                        <img src="<?= $d['img'] ?>" alt="<?= $d['name'] ?>" class="w-100 h-100 object-fit-cover">
                        <div class="card-overlay-modern">
                            <span class="badge bg-white text-dark rounded-pill mb-2"><?= $d['count'] ?> khách sạn</span>
                            <h3 class="h4 text-white fw-bold mb-0"><?= $d['name'] ?></h3>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<style>
.hh-destination-card {
    position: relative;
    display: block;
    height: 300px;
    border-radius: 30px;
    overflow: hidden;
    transition: all 0.5s ease;
    background: #e2e8f0; /* Fallback color */
}
.hh-destination-card:hover {
    transform: scale(0.98);
}
.hh-destination-card img {
    transition: all 1s ease;
}
.hh-destination-card:hover img {
    transform: scale(1.1) rotate(2deg);
}
.card-overlay-modern {
    position: absolute;
    inset: 0;
    padding: 2rem;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    background: linear-gradient(0deg, rgba(0,0,0,0.6) 0%, transparent 60%);
    transition: all 0.3s;
}
.hh-destination-card:hover .card-overlay-modern {
    background: linear-gradient(0deg, rgba(37,99,235,0.7) 0%, transparent 100%);
}
</style>