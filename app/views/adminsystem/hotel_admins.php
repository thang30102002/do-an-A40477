<h1 class="h4">Admin khách sạn</h1>
<div class="table-responsive">
    <table class="table table-bordered bg-white">
        <thead><tr><th>ID</th><th>Email</th><th>SĐT</th><th>Họ tên</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($admins as $a): ?>
            <tr>
                <td><?= (int) $a['admin_hotel_id'] ?></td>
                <td><?= htmlspecialchars($a['email']) ?></td>
                <td><?= htmlspecialchars($a['number_phone'] ?? '') ?></td>
                <td><?= htmlspecialchars(trim(($a['surname'] ?? '') . ' ' . ($a['name'] ?? ''))) ?></td>
                <td><a href="<?= htmlspecialchars(site_url('Adminsystem/hotelAdminDelete/' . (int) $a['admin_hotel_id'])) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Xóa admin và dữ liệu khách sạn liên quan?');">Xóa</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
