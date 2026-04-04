<h1 class="h4">Tất cả đơn đặt phòng</h1>
<div class="table-responsive">
    <table class="table table-bordered table-sm bg-white">
        <thead><tr><th>#</th><th>Khách sạn</th><th>Phòng</th><th>Khách</th><th>Tổng</th><th>TT</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($bookings as $b): ?>
            <tr>
                <td><?= (int) $b['booking_id'] ?></td>
                <td><?= htmlspecialchars($b['hotel_name']) ?></td>
                <td><?= htmlspecialchars($b['room_name']) ?></td>
                <td><?= htmlspecialchars($b['user_name']) ?></td>
                <td><?= number_format((int) $b['total_price']) ?></td>
                <td><?= htmlspecialchars($b['status_name'] ?? '') ?></td>
                <td><a href="<?= htmlspecialchars(site_url('Adminsystem/bookingDelete/' . (int) $b['booking_id'])) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Xóa đơn?');">Xóa</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
