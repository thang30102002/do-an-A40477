<div class="hh-search-wrap container animate-up" style="animation-delay: 0.4s">
    <div class="hh-search-card-premium shadow-premium">
        <form method="get" action="<?= htmlspecialchars(site_url('Home/index')) ?>" class="m-0 p-2">
            <div class="row g-2 align-items-center">
                <div class="col-lg-3">
                    <div class="search-input-group p-3">
                        <label class="small fw-700 text-uppercase text-hh-muted mb-2 d-block px-1">
                            <i class="fa fa-calendar me-1 text-primary"></i> NHẬN PHÒNG
                        </label>
                        <input type="date" name="check_in" class="form-control border-0 bg-transparent p-1 fw-600" 
                               value="<?= htmlspecialchars($_GET['check_in'] ?? date('Y-m-d')) ?>">
                    </div>
                </div>
                <div class="col-lg-3 border-start-lg">
                    <div class="search-input-group p-3">
                        <label class="small fw-700 text-uppercase text-hh-muted mb-2 d-block px-1">
                            <i class="fa fa-calendar-check-o me-1 text-primary"></i> TRẢ PHÒNG
                        </label>
                        <input type="date" name="check_out" class="form-control border-0 bg-transparent p-1 fw-600" 
                               value="<?= htmlspecialchars($_GET['check_out'] ?? date('Y-m-d', strtotime('+1 day'))) ?>">
                    </div>
                </div>
                <div class="col-lg-3 border-start-lg">
                    <div class="search-input-group p-3">
                        <label class="small fw-700 text-uppercase text-hh-muted mb-2 d-block px-1">
                            <i class="fa fa-users me-1 text-primary"></i> KHÁCH
                        </label>
                        <select name="guests" class="form-select border-0 bg-transparent p-1 fw-600 shadow-none">
                            <option value="1">1 Khách</option>
                            <option value="2" selected>2 Khách</option>
                            <option value="3">3 Khách</option>
                            <option value="4">4+ Khách</option>
                        </select>
                    </div>
                </div>
                <div class="col-lg-3">
                    <button type="submit" class="btn btn-hh-primary w-100 py-4 shadow-sm rounded-4">
                        <i class="fa fa-search me-2"></i> <span class="fw-bold">Kiểm tra giá</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
.hh-search-card-premium {
    background: #fff;
    border-radius: 24px;
    padding: 10px;
    margin-top: -60px;
    position: relative;
    z-index: 100;
    border: 1px solid rgba(0,0,0,0.05);
}
.search-input-group {
    transition: all 0.3s;
    border-radius: 16px;
}
.search-input-group:hover, .search-input-group:focus-within {
    background: rgba(37, 99, 235, 0.03);
}
.border-start-lg {
    border-left: 1px solid var(--hh-border);
}
@media (max-width: 991px) {
    .border-start-lg { border-left: 0; border-top: 1px solid var(--hh-border); }
}
</style>
