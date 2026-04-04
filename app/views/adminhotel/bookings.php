<div class="d-flex justify-content-between align-items-center mb-5 animate-up">
    <div>
        <h1 class="h3 fw-800 mb-1">Quản lý Đơn đặt phòng</h1>
        <p class="text-muted mb-0"><?= htmlspecialchars($hotel['hotel_name']) ?> — Theo dõi trạng thái đặt chỗ</p>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-hh-outline px-3 py-2"><i class="fa fa-download me-1"></i> Xuất báo cáo</button>
        <button class="btn btn-hh-primary px-3 py-2"><i class="fa fa-refresh me-1"></i> Làm mới</button>
    </div>
</div>

<div class="hh-admin-card shadow-sm border-0 p-4 animate-up" style="animation-delay: 0.1s">
    <div class="table-responsive">
        <table class="table table-hover align-middle custom-table">
            <thead class="bg-light bg-opacity-50">
                <tr>
                    <th class="border-0 ps-3">Mã đơn</th>
                    <th class="border-0">Thông tin Khách & Phòng</th>
                    <th class="border-0 text-center">Thời gian</th>
                    <th class="border-0">Tổng tiền</th>
                    <th class="border-0 text-center">Trạng thái</th>
                    <th class="border-0 pe-3 text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($bookings)): ?>
                <tr><td colspan="6" class="text-center py-5 text-muted">Chưa có dữ liệu đặt phòng nào.</td></tr>
            <?php else: ?>
                <?php foreach ($bookings as $b): ?>
                    <tr>
                        <td class="ps-3"><span class="badge bg-light text-dark fw-700">#<?= (int) $b['booking_id'] ?></span></td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width:38px; height:38px; flex-shrink:0">
                                    <i class="fa fa-user"></i>
                                </div>
                                <div class="overflow-hidden">
                                    <div class="fw-800 text-truncate"><?= htmlspecialchars($b['user_name']) ?></div>
                                    <div class="text-primary small fw-600"><?= htmlspecialchars($b['room_name']) ?></div>
                                    <div class="text-muted small text-truncate"><?= htmlspecialchars($b['email']) ?> • <?= htmlspecialchars($b['number_phone_user']) ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="text-center">
                            <div class="small fw-700 text-success"><i class="fa fa-arrow-right me-1"></i> In: <?= date('d/m/Y', strtotime($b['check_in_date'])) ?></div>
                            <div class="small fw-700 text-danger"><i class="fa fa-arrow-left me-1"></i> Out: <?= date('d/m/Y', strtotime($b['check_out_date'])) ?></div>
                        </td>
                        <td class="fw-800 text-primary h5 mb-0"><?= number_format((int) $b['total_price']) ?> <span class="small fw-400">đ</span></td>
                        <td class="text-center">
                            <?php
                                $statusClass = 'bg-warning text-dark';
                                if (($b['status_name'] ?? '') === 'Đã xác nhận') $statusClass = 'bg-info text-white';
                                if (($b['status_name'] ?? '') === 'Hoàn thành') $statusClass = 'bg-success text-white';
                                if (($b['status_name'] ?? '') === 'Đã hủy') $statusClass = 'bg-danger text-white';
                            ?>
                            <span class="badge <?= $statusClass ?> px-3 py-2 rounded-pill small fw-600 shadow-sm"><?= htmlspecialchars($b['status_name'] ?? 'Mới') ?></span>
                        </td>
                        <td class="pe-3 text-end">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light p-2 rounded-3 border" data-bs-toggle="dropdown"><i class="fa fa-ellipsis-v"></i></button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 p-2">
                                    <li><a class="dropdown-item rounded-3 py-2 px-3 small fw-600 text-info" href="<?= htmlspecialchars(site_url('Adminhotel/bookingStatus/' . (int) $b['booking_id'] . '/2')) ?>"><i class="fa fa-check me-2 opacity-50"></i> Xác nhận đơn</a></li>
                                    <li><a class="dropdown-item rounded-3 py-2 px-3 small fw-600 text-success" href="<?= htmlspecialchars(site_url('Adminhotel/bookingStatus/' . (int) $b['booking_id'] . '/3')) ?>"><i class="fa fa-flag-checkered me-2 opacity-50"></i> Hoàn thành</a></li>
                                    <li><hr class="dropdown-divider opacity-50"></li>
                                    <li><a class="dropdown-item rounded-3 py-2 px-3 small fw-600 text-danger" href="<?= htmlspecialchars(site_url('Adminhotel/bookingStatus/' . (int) $b['booking_id'] . '/4')) ?>" onclick="return confirm('Hủy đơn này?');"><i class="fa fa-times me-2 opacity-50"></i> Hủy đơn hàng</a></li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
.custom-table { border-collapse: separate; border-spacing: 0 12px; margin-top: -12px; }
.custom-table thead tr th { padding: 1rem; font-weight: 700; color: #94a3b8; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.1em; border: none; }
.custom-table tbody tr { background: #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.01); transition: all 0.2s; cursor: default; }
.custom-table tbody tr:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,0,0,0.04); background: #fff; z-index: 10; position: relative; }
.custom-table tbody td { padding: 1.25rem 1rem; border: none; }
.custom-table tbody td:first-child { border-radius: 16px 0 0 16px; border-left: 1px solid rgba(0,0,0,0.02); }
.custom-table tbody td:last-child { border-radius: 0 16px 16px 0; border-right: 1px solid rgba(0,0,0,0.02); }
</style>
