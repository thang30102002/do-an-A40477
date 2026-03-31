<?php
    class Home extends Controller {
        public $data=[];
        public $model_home;

        public function __construct() {
            $this->model_home = $this->model('HomeModel');
        }

        public function index() {
            $data1="myCarousel1";
            $data2="myCarousel2";
            $this->data['list-hotel-1']=$data1;
            $this->data['list-hotel-2']=$data2;
            $this->render('home/index',$this->data);
            // $this->render('blocks/header');
            // $this->render('element/background-header');
            // $this->render('element/search');
            // $this->render('element/list-products');
        }

        public function detail($id) {
            $product = $this->model('HomeModel');
            $this->data['info'] = $product->getDetail($id);
            $this->render('layouts/client_layout', $this->data);
        }
    }


?>