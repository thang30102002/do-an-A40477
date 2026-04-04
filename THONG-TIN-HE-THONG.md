# Thông tin hệ thống — dự án A40477

## Tổng quan

Ứng dụng web **PHP** theo kiểu **MVC đơn giản**: một entry point (`index.php`), router đọc `PATH_INFO`, map sang **controller** → **action** → **view**. Giao diện phía client dùng **Bootstrap** (và CSS tùy chỉnh trong `public/assets`).

## Công nghệ & yêu cầu môi trường

| Thành phần | Ghi chú |
|------------|---------|
| Ngôn ngữ | PHP (khuyến nghị 7.4+ / 8.x) |
| Web server | Apache (có `mod_rewrite`) hoặc PHP built-in server (`php -S`) |
| Cơ sở dữ liệu | MySQL/PDO — **hiện đang comment** trong `app/models/config.php`, chưa bật kết nối |
| Session | Dùng `session_start()` ở `index.php` và các luồng auth |

## Cấu trúc thư mục chính

```
A40477/
├── index.php              # Entry point, khởi tạo session & App
├── bootstrap.php          # Hằng _DIR_ROOT, nạp routes, App, Controller, config
├── .htaccess              # Rewrite URL → index.php (Apache)
├── configs/
│   └── routes.php         # default_controller (ví dụ: home)
├── core/
│   └── Controller.php     # Base: model(), render()
├── app/
│   ├── App.php            # Phân tích URL, gọi controller/action
│   ├── controllers/       # Controller theo từng chức năng
│   ├── models/            # Model + config DB (khi bật)
│   ├── views/             # layout, blocks, element, home, products, errors
│   └── errors/            # Trang lỗi (404, …)
└── public/
    └── assets/            # CSS, JS, Bootstrap (static)
```

## Định tuyến (routing)

- URL được đọc từ **`$_SERVER['PATH_INFO']`** (sau khi Apache rewrite hoặc khi gọi `index.php/...`).
- Dạng: `/Controller/action/param1/param2` → segment đầu = tên **controller** (file `app/controllers/{Controller}.php`, class trùng tên), segment thứ hai = **action** (method), các segment sau = tham số cho `call_user_func_array`.
- Controller mặc định khi path rỗng: cấu hình trong `configs/routes.php` (`default_controller`).

## Controller hiện có

| Controller | Vai trò ngắn gọn |
|------------|------------------|
| `Home` | Trang chủ, render layout client |
| `Product` | Ví dụ danh sách/sản phẩm (theo route) |
| `LoginController` | Xử lý đăng nhập (được include từ view/header, không qua App) |
| `Logout.php` | Script đăng xuất (gọi qua AJAX từ header) |

## Luồng xử lý request (tóm tắt)

1. `index.php` → `session_start()` → `bootstrap.php` → `new App()`.
2. `App::handleUrl()` tách `PATH_INFO`, load controller, gọi action với tham số.
3. Controller kế thừa `Controller`: `model()` nạp file trong `app/models/`, `render()` nạp view trong `app/views/`.

## Cấu hình

- **Routes:** `configs/routes.php` — biến `$routes['default_controller']`.
- **Database:** `app/models/config.php` — chuỗi kết nối PDO (khi mở comment và tạo DB tương ứng).

## Chạy dự án (tham khảo)

**PHP built-in server** (từ thư mục gốc dự án):

```bash
php -S localhost:8000
```

Mở trình duyệt tại `http://localhost:8000/`. Lưu ý: server tích hợp **không áp dụng `.htaccess`**; với route dạng đẹp có thể cần URL kiểu `http://localhost:8000/index.php/ten-controller/action` tùy cấu hình.

**Apache:** đặt document root trỏ vào thư mục dự án, bật `mod_rewrite`, đảm bảo `AllowOverride` cho phép `.htaccess`.

## Tài nguyên tĩnh (CSS/JS)

Đường dẫn asset nằm dưới `public/assets/...`. Khi triển khai, cần thống nhất **base URL** (thư mục con hay domain) để link ảnh/CSS không bị sai đường dẫn tương đối.

## Ghi chú bảo trì

- Class `App` kiểm tra tồn tại file controller tại `app/controllers/`, nhưng `require` trong code gốc dùng đường dẫn tương đối `controllers/` — hoạt động khi PHP resolve theo thư mục file `App.php` nằm trong `app/`.
- Trang lỗi: `loadError()` require `errors/404.php` — cần khớp vị trí thực tế file (trong `app/errors/` hay thư mục khác) khi chỉnh sửa.

---

*Tài liệu mô tả trạng thái codebase tại thời điểm tạo file; cập nhật khi có thay đổi kiến trúc hoặc cấu hình.*
