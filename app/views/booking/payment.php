<?php $b = $booking; ?>
<div class="hh-section pt-0">
    <h1 class="hh-section-title">Thanh toán</h1>
    <p class="hh-section-sub">Luồng mô phỏng — không trừ tiền thật.</p>
    <div class="hh-auth-card border-0 p-4 p-md-5" style="max-width:520px">
        <p class="text-hh-muted small mb-1">Mã đơn</p>
        <p class="h4 mb-4">#<?= (int) $b['booking_id'] ?></p>
        <p class="mb-2"><strong><?= htmlspecialchars($b['room_name']) ?></strong></p>
        <p class="text-hh-muted small mb-3"><?= htmlspecialchars($b['hotel_name']) ?></p>
        <p class="mb-2">Nhận / trả: <strong><?= htmlspecialchars($b['check_in_date']) ?></strong> → <strong><?= htmlspecialchars($b['check_out_date']) ?></strong></p>
        <hr class="my-4">
        <p class="hh-price h4 mb-4"><?= number_format((int) $b['total_price']) ?> đ</p>
        <form method="post" action="<?= htmlspecialchars(site_url('Booking/confirmPayment/' . (int) $b['booking_id'])) ?>">
            <button type="submit" class="btn btn-hh-primary w-100 py-2">Xác nhận thanh toán</button>
        </form>
        <p class="small text-hh-muted mt-3 mb-0 text-center">Demo — không kết nối cổng thanh toán thật.</p>
    </div>
</div>
