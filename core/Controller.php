<?php
    class Controller{

        //function model lấy dữ liệu từ models
        public function model($model){
            if (file_exists(_DIR_ROOT.'/app/models/'.$model.'.php')){
                require_once _DIR_ROOT.'/app/models/'.$model.'.php';
                if(class_exists($model)){
                    $model= new $model();
                    return $model;
                }
            }
            return false;
        }

        //function render lấy giao diện từ views
        public function render($view,$data=[] ){
            extract($data);
            if (file_exists(_DIR_ROOT.'/app/views/'.$view.'.php')){
                require_once _DIR_ROOT.'/app/views/'.$view.'.php';
            }
        }
    }
?>
