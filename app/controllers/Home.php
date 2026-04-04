<?php
    class Home extends Controller {
        public $data=[];

        public function index() {
            $this->data['db_error'] = null;
            $this->data['hotel'] = null;
            $this->data['rooms'] = [];
            try {
                // Fetch the primary hotel (ID 1)
                $hotel = $this->model('HotelModel')->find(1);
                if ($hotel) {
                    $this->data['hotel'] = $hotel;
                    $this->data['rooms'] = $this->model('RoomModel')->byHotel(1);
                    $this->data['utilities'] = $this->model('HotelModel')->utilities(1);
                }
            } catch (Throwable $e) {
                $this->data['db_error'] = 'Lỗi kết nối: ' . $e->getMessage();
            }
            $this->render('home/index',$this->data);
        }

        public function detail($id) {
            $this->redirect('Hotel/detail/' . (int) $id);
        }
    }
?>
