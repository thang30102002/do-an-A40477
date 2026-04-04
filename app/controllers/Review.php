<?php

class Review extends Controller
{
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('Home/index');
        }
        $a = auth();
        if (!$a || ($a['role'] ?? '') !== 'customer') {
            set_flash('danger', 'Cần đăng nhập khách hàng để bình luận.');
            $this->redirect('Home/index');
        }
        $hotelId = (int) ($_POST['hotel_id'] ?? 0);
        $comment = trim($_POST['coment'] ?? '');
        $rating = (int) ($_POST['rating'] ?? 5);
        if ($hotelId < 1 || $comment === '') {
            set_flash('danger', 'Nội dung bình luận không hợp lệ.');
            $this->redirect('Hotel/detail/' . $hotelId);
        }
        $rating = max(1, min(5, $rating));
        $this->model('ReviewModel')->create((int) $a['id'], $hotelId, $comment, $rating);
        set_flash('success', 'Đã gửi đánh giá.');
        $this->redirect('Hotel/detail/' . $hotelId);
    }
}
