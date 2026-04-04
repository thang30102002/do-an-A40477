<h1 class="h4">Khách hàng</h1>
<div class="table-responsive">
    <table class="table table-bordered bg-white">
        <thead><tr><th>ID</th><th>Tên</th><th>Email</th><th>SĐT</th><th>Xác thực</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= (int) $u['user_id'] ?></td>
                <td><?= htmlspecialchars($u['user_name']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><?= htmlspecialchars($u['number_phone'] ?? '') ?></td>
                <td><?= (int) $u['email_verified'] ? 'Có' : 'Chưa' ?></td>
                <td><a href="<?= htmlspecialchars(site_url('Adminsystem/userDelete/' . (int) $u['user_id'])) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Xóa?');">Xóa</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
