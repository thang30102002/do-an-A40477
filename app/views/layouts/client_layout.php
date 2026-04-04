<?php
    $this->render('blocks/header');
    $this->render('element/background-header');
    $this->render('element/search');

    if (!empty($db_error ?? null)) {
        echo '<div class="container mt-3 animate-up"><div class="alert alert-warning border-0 rounded-4 shadow-premium">' . htmlspecialchars($db_error) . '</div></div>';
    }

    if (!empty($hotel)) {
        $this->render('element/hotel_intro', ['hotel' => $hotel, 'utilities' => $utilities ?? []]);
        $this->render('element/room_list', ['rooms' => $rooms ?? []]);
    }

    $this->render('element/why-book');
    $this->render('element/hot-location');
    $this->render('element/hotel-partner');
    $this->render('element/pay-partner');
    $this->render('blocks/footer');
?>
</body>
</html>
