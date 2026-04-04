<header class="mb-4">
    <h1 class="h3 fw-800 mb-1">Tổng quan Dashboard</h1>
    <?php if ($hotel): ?>
        <p class="text-muted"><i class="fa fa-map-marker me-1"></i> <?= htmlspecialchars($hotel['hotel_name']) ?> — <?= htmlspecialchars($hotel['city'] ?? '') ?></p>
    <?php endif; ?>
</header>

<?php if (!$hotel): ?>
    <div class="hh-admin-card border-warning bg-warning bg-opacity-10 d-flex gap-3 align-items-center">
        <div class="h3 mb-0 text-warning">⚠️</div>
        <div>
            <h5 class="h6 fw-700 text-warning mb-1">Chưa tìm thấy khách sạn</h5>
            <p class="small mb-0 opacity-75">Vui lòng kiểm tra lại thông tin khách sạn trong menu <strong>Thông tin KS</strong>.</p>
        </div>
    </div>
<?php else: ?>
    <!-- Stats Row -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="hh-admin-card h-100 border-0 shadow-sm gradient-purple text-white">
                <div class="d-flex justify-content-between mb-4">
                    <div class="bg-white bg-opacity-20 p-2 rounded-3" style="width:40px; height:40px; display:flex; align-items:center; justify-content:center">
                        <i class="fa fa-money fs-5"></i>
                    </div>
                </div>
                <h3 class="h6 fw-600 opacity-75 mb-1">Tổng doanh thu</h3>
                <p class="h3 fw-800 mb-0"><?= number_format($revenue) ?> đ</p>
                <div class="small mt-3 pt-3 border-top border-white border-opacity-10">
                    <span class="opacity-75">Cập nhật lúc: <?= date('H:i') ?></span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="hh-admin-card h-100 border-0 shadow-sm gradient-blue text-white">
                <div class="d-flex justify-content-between mb-4">
                    <div class="bg-white bg-opacity-20 p-2 rounded-3" style="width:40px; height:40px; display:flex; align-items:center; justify-content:center">
                        <i class="fa fa-shopping-cart fs-5"></i>
                    </div>
                </div>
                <h3 class="h6 fw-600 opacity-75 mb-1">Số lượng đơn hàng</h3>
                <p class="h3 fw-800 mb-0"><?= count($bookings) ?></p>
                <div class="small mt-3 pt-3 border-top border-white border-opacity-10">
                    <span class="opacity-75">Tổng cộng trong tháng</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="hh-admin-card h-100 border-0 shadow-sm gradient-accent text-white">
                <div class="d-flex justify-content-between mb-4">
                    <div class="bg-white bg-opacity-20 p-2 rounded-3" style="width:40px; height:40px; display:flex; align-items:center; justify-content:center">
                        <i class="fa fa-users fs-5"></i>
                    </div>
                </div>
                <h3 class="h6 fw-600 opacity-75 mb-1">Khách hàng mới</h3>
                <p class="h3 fw-800 mb-0"><?= count(array_unique(array_column($bookings, 'email'))) ?></p>
                <div class="small mt-3 pt-3 border-top border-white border-opacity-10">
                    <span class="opacity-75">Tăng 12% từ tuần trước</span>
                </div>
            </div>
        </div>
    </div>

    <div class="hh-admin-card shadow-sm border-0 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="h6 fw-800 mb-0 text-uppercase tracking-wider">Đơn đặt gần đây</h5>
            <a href="<?= htmlspecialchars(site_url('Adminhotel/bookings')) ?>" class="btn btn-sm btn-hh-outline px-3 py-2">Tất cả đơn <i class="fa fa-external-link ms-1 small"></i></a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle custom-table">
                <thead class="bg-light bg-opacity-50">
                    <tr>
                        <th class="border-0 ps-3">Mã đơn</th>
                        <th class="border-0">Phòng</th>
                        <th class="border-0">Tên khách</th>
                        <th class="border-0">Tổng tiền</th>
                        <th class="border-0 pe-3 text-center">Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($bookings)): ?>
                    <tr><td colspan="5" class="text-center py-5 text-muted">Chưa có dữ liệu đơn đặt hàng.</td></tr>
                <?php else: ?>
                    <?php foreach (array_slice($bookings, 0, 8) as $b): ?>
                        <tr>
                            <td class="ps-3"><span class="badge bg-light text-dark fw-700">#<?= (int) $b['booking_id'] ?></span></td>
                            <td class="fw-600"><?= htmlspecialchars($b['room_name']) ?></td>
                            <td>
                                <div class="fw-600"><?= htmlspecialchars($b['user_name']) ?></div>
                                <div class="text-muted small"><?= htmlspecialchars($b['email']) ?></div>
                            </td>
                            <td class="fw-800 text-primary"><?= number_format((int) $b['total_price']) ?> đ</td>
                            <td class="pe-3 text-center">
                                <?php
                                    $statusClass = 'bg-warning text-dark';
                                    if (($b['status_name'] ?? '') === 'Đã xác nhận') $statusClass = 'bg-info text-white';
                                    if (($b['status_name'] ?? '') === 'Hoàn thành') $statusClass = 'bg-success text-white';
                                    if (($b['status_name'] ?? '') === 'Đã hủy') $statusClass = 'bg-danger text-white';
                                ?>
                                <span class="badge <?= $statusClass ?> px-3 py-2 rounded-pill small fw-600"><?= htmlspecialchars($b['status_name'] ?? 'Mới') ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<style>
.gradient-purple { background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%); }
.gradient-blue { background: linear-gradient(135deg, #3b82f6 0%, #2dd4bf 100%); }
.gradient-accent { background: linear-gradient(135deg, #f97316 0%, #facc15 100%); }
.custom-table { border-collapse: separate; border-spacing: 0 8px; }
.custom-table thead tr th { padding: 1rem; font-weight: 700; color: #94a3b8; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; border: none; }
.custom-table tbody tr { background: #fff; box-shadow: 0 2px 6px rgba(0,0,0,0.02); transition: transform 0.2s; }
.custom-table tbody tr:hover { transform: scale(1.005); background: #f8fafc; }
.custom-table tbody td { padding: 1.25rem 1rem; border: none; border-top: 1px solid rgba(0,0,0,0.03); border-bottom: 1px solid rgba(0,0,0,0.03); }
.custom-table tbody td:first-child { border-left: 1px solid rgba(0,0,0,0.03); border-radius: 12px 0 0 12px; }
.custom-table tbody td:last-child { border-right: 1px solid rgba(0,0,0,0.03); border-radius: 0 12px 12px 0; }
</style>
