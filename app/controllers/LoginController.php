<?php
// start session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}



class LoginController {
    public function login() {
        // Kiểm tra nếu người dùng đã gửi form đăng nhập
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Kiểm tra thông tin đăng nhập
            $username = $_POST['username'];
            $password = $_POST['password'];

            // Thực hiện kiểm tra thông tin đăng nhập (có thể dùng Model để kiểm tra)
            if ($username === 'admin@gmail.com' && $password === 'admin123') {
                // Đăng nhập thành công, tạo session và chuyển hướng đến trang chính
                $_SESSION['loggedin'] = true;
                $_SESSION['username'] = $username;
                header("Location: index.php");
                exit();
            } else {
                // Đăng nhập thất bại, hiển thị thông báo lỗi0*
                echo "Tên đăng nhập hoặc mật khẩu không đúng.";
            }
        }

        // Hiển thị form đăng nhập
        include('app/views/element/login.php');
    }

}

// Tạo một instance của LoginController và gọi phương thức login()
$loginController = new LoginController();
$loginController->login();
?>
