<?php
    class Controller{

        protected function redirect(string $path): void
        {
            header('Location: ' . site_url($path));
            exit;
        }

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

        protected function renderLayout(string $innerView, array $data = []): void
        {
            extract($data, EXTR_SKIP);
            $_layout_inner = $innerView;
            require _DIR_ROOT . '/app/views/layouts/simple.php';
        }

        protected function renderAdmin(string $innerView, array $data = []): void
        {
            extract($data, EXTR_SKIP);
            $_admin_inner = $innerView;
            require _DIR_ROOT . '/app/views/layouts/admin.php';
        }
    }
?>
