<?php

class Auth extends Controller
{
    public function userLogin(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('Home/index');
        }
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        if ($email === '' || $password === '') {
            $msg = 'Vui lòng nhập đủ email và mật khẩu.';
            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
                echo json_encode(['success' => false, 'error' => $msg]);
                exit;
            }
            set_flash('danger', $msg);
            $this->redirect('Home/index');
        }
        $user = $this->model('UserModel')->findByEmail($email);
        if (!$user || !password_verify($password, $user['password'])) {
            $msg = 'Email hoặc mật khẩu không đúng.';
            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
                echo json_encode(['success' => false, 'error' => $msg]);
                exit;
            }
            set_flash('danger', $msg);
            $this->redirect('Home/index');
        }
        // Skip email verification check per request
        /*
         if (!(int) $user['email_verified']) {
         set_flash('warning', 'Tài khoản chưa xác thực email. Kiểm tra mã đã hiển thị khi đăng ký hoặc nhập mã tại form xác thực.');
         $this->redirect('Home/index');
         }
         */
        // Check if user is also a hotel_admin (Role ID 2)
        $db = Database::conn();
        $st = $db->prepare('SELECT COUNT(*) FROM user_roles WHERE user_id = ? AND role_id = 2');
        $st->execute([(int)$user['user_id']]);
        $isAdmin = (int)$st->fetchColumn() > 0;

        $_SESSION['auth'] = [
            'role' => $isAdmin ? 'hotel_admin' : 'customer',
            'id' => (int)$user['user_id'],
            'name' => $user['user_name'],
            'email' => $user['email'],
        ];
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            echo json_encode(['success' => true]);
            exit;
        }
        set_flash('success', 'Đăng nhập thành công.');
        $this->redirect('Home/index');
    }

    public function userRegister(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('Home/index');
        }
        $name = trim($_POST['user_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['number_phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        if ($name === '' || $email === '' || $password === '') {
            $msg = 'Vui lòng điền họ tên, email và mật khẩu.';
            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
                echo json_encode(['success' => false, 'error' => $msg]);
                exit;
            }
            set_flash('danger', $msg);
            $this->redirect('Home/index');
        }
        if ($password !== $confirm) {
            $msg = 'Mật khẩu nhập lại không khớp.';
            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
                echo json_encode(['success' => false, 'error' => $msg, 'field' => 'confirm_password']);
                exit;
            }
            set_flash('danger', $msg);
            $this->redirect('Home/index');
        }
        $m = $this->model('UserModel');
        if ($m->findByEmail($email)) {
            $msg = 'Email đã được sử dụng.';
            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
                echo json_encode(['success' => false, 'error' => $msg, 'field' => 'email']);
                exit;
            }
            set_flash('danger', $msg);
            $this->redirect('Home/index');
        }
        $id = $m->create($name, $email, $phone, password_hash($password, PASSWORD_DEFAULT));

        // Auto log in after register
        $_SESSION['auth'] = [
            'role' => 'customer',
            'id' => (int)$id,
            'name' => $name,
            'email' => $email,
        ];

        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            echo json_encode(['success' => true]);
            exit;
        }
        set_flash('success', 'Đăng ký thành công.Chào mừng quý khách đến với Hotel Hive!');
        $this->redirect('Home/index');
    }

    public function userVerify(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('Home/index');
        }
        $email = trim($_POST['email'] ?? '');
        $code = trim($_POST['code'] ?? '');
        if ($email === '' || $code === '') {
            set_flash('danger', 'Nhập email và mã xác nhận.');
            $this->redirect('Home/index');
        }
        if ($this->model('UserModel')->verifyWithCode($email, $code)) {
            set_flash('success', 'Xác thực email thành công. Bạn có thể đăng nhập.');
        }
        else {
            set_flash('danger', 'Mã không đúng hoặc tài khoản đã được kích hoạt.');
        }
        $this->redirect('Home/index');
    }

    public function hotelAdminLogin(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('Adminhotel/login');
        }
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $row = $this->model('AdminHotelModel')->findByEmail($email);
        if (!$row || !password_verify($password, $row['password'])) {
            set_flash('danger', 'Đăng nhập thất bại.');
            $this->redirect('Adminhotel/login');
        }
        $_SESSION['auth'] = [
            'role' => 'hotel_admin',
            'id' => (int)$row['admin_hotel_id'],
            'name' => trim($row['surname'] . ' ' . $row['name']),
            'email' => $row['email'],
        ];
        $this->redirect('Adminhotel/dashboard');
    }

    public function hotelRegister(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('Adminhotel/register');
        }
        $auth = auth();
        $isUpgrade = ($auth && isset($_POST['upgrade_account']) && $_POST['upgrade_account'] == '1');

        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['number_phone'] ?? '');
        $pw = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        $surname = trim($_POST['surname'] ?? '');
        $name = trim($_POST['name'] ?? '');
        $hotelName = trim($_POST['hotel_name'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $address = trim($_POST['address'] ?? '');

        // Kiểm tra xem đã có khách sạn chưa
        if ($isUpgrade || ($auth && auth_check('hotel_admin'))) {
            $existing = $this->model('HotelModel')->findByAdminHotelId($auth['id']);
            if ($existing) {
                set_flash('info', 'Bạn đã có khách sạn trên hệ thống.');
                $this->redirect('Adminhotel/dashboard');
            }
        }

        if (!$isUpgrade) {
            if ($email === '' || $pw === '' || $hotelName === '') {
                set_flash('danger', 'Thiếu thông tin bắt buộc.');
                $this->redirect('Adminhotel/register');
            }
            if ($pw !== $confirm) {
                set_flash('danger', 'Mật khẩu nhập lại không khớp.');
                $this->redirect('Adminhotel/register');
            }
            if ($this->model('AdminHotelModel')->findByEmail($email)) {
                set_flash('danger', 'Email đã tồn tại.');
                $this->redirect('Adminhotel/register');
            }
        } else {
            if ($hotelName === '') {
                set_flash('danger', 'Vui lòng nhập tên khách sạn.');
                $this->redirect('Adminhotel/register');
            }
        }

        $db = Database::conn();
        $db->beginTransaction();
        try {
            if ($isUpgrade) {
                $aid = $auth['id'];
                // Assign 'admin_hotel' role (ID 2) if not already
                $db->prepare('INSERT IGNORE INTO user_roles (user_id, role_id) VALUES (?, 2)')->execute([$aid]);
                // Update session
                $_SESSION['auth']['role'] = 'hotel_admin';
            } else {
                $aid = $this->model('AdminHotelModel')->create($email, $phone, password_hash($pw, PASSWORD_DEFAULT), $surname, $name);
            }

            $this->model('HotelModel')->create($aid, [
                'hotel_name' => $hotelName,
                'hotel_number_phone' => $phone,
                'city' => $city,
                'address' => $address,
                'number_star' => 3,
                'price_min' => 0,
                'default_price' => 0,
                'information' => '',
            ]);
            $db->commit();
        } catch (Throwable $e) {
            $db->rollBack();
            set_flash('danger', 'Không thể hoàn tất đăng ký: ' . $e->getMessage());
            $this->redirect('Adminhotel/register');
        }

        if ($isUpgrade) {
            set_flash('success', 'Tài khoản của bạn đã được nâng cấp lên Đối tác. Chào mừng!');
            $this->redirect('Adminhotel/dashboard');
        } else {
            set_flash('success', 'Đăng ký đối tác thành công. Vui lòng đăng nhập để tiếp tục.');
            $this->redirect('Adminhotel/login');
        }
    }

    public function systemAdminLogin(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('Adminsystem/login');
        }
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $row = $this->model('AdminModel')->findByEmail($email);
        if (!$row || !password_verify($password, $row['password'])) {
            set_flash('danger', 'Đăng nhập thất bại.');
            $this->redirect('Adminsystem/login');
        }
        $_SESSION['auth'] = [
            'role' => 'system_admin',
            'id' => (int)$row['admin_id'],
            'name' => $row['email'],
            'email' => $row['email'],
        ];
        $this->redirect('Adminsystem/dashboard');
    }

    public function logout(): void
    {
        unset($_SESSION['auth']);
        set_flash('success', 'Đã đăng xuất.');
        $this->redirect('Home/index');
    }
}