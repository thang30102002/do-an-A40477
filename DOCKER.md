# Chạy dự án bằng Docker

Tài liệu hướng dẫn dùng **Docker Compose** để chạy website PHP + MySQL (không cần cài XAMPP/MySQL trên máy host, trừ Docker).

## Yêu cầu

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) (hoặc Docker Engine + Docker Compose plugin)

## Cấu trúc

| Thành phần | Mô tả |
|------------|--------|
| `Dockerfile` | PHP 8.2 + Apache, PDO MySQL, bật `mod_rewrite` |
| `docker-compose.yml` | Service `web` (port 8080) + `db` (MySQL 8) |
| `docker/apache/000-default.conf` | Cho phép `.htaccess` (`AllowOverride All`) |
| `sql/schema.sql` | Tự chạy lần đầu khi container MySQL khởi tạo |

## Biến môi trường kết nối CSDL

File `configs/database.php` đọc các biến sau (nếu có); không có thì dùng mặc định `localhost` / `root` / mật khẩu rỗng (chạy ngoài Docker).

| Biến | Trong Docker Compose (mặc định) |
|------|-----------------------------------|
| `DB_HOST` | `db` (tên service MySQL) |
| `DB_NAME` | `hotel_booking` |
| `DB_USER` | `hoteluser` |
| `DB_PASSWORD` | `hotelpass` |

## Lệnh thường dùng

**Khởi động (build + chạy nền):**

```bash
docker compose up -d --build
```

Sau khi sửa `docker/apache/000-default.conf` hoặc `Dockerfile`, cần build lại image: `docker compose up -d --build`.

**Lỗi PDO `2002 No such file or directory` trong container:** thường do `DB_HOST` không tới PHP (Apache cần `PassEnv`, đã cấu hình sẵn) hoặc nhầm `localhost` thay vì hostname service MySQL là `db`.

**Mở trình duyệt:** [http://localhost:8080](http://localhost:8080)

**Xem log:**

```bash
docker compose logs -f web
docker compose logs -f db
```

**Dừng và gỡ container (giữ volume dữ liệu MySQL):**

```bash
docker compose down
```

**Dừng và xóa luôn dữ liệu MySQL** (import lại `schema.sql` từ đầu lần sau):

```bash
docker compose down -v
```

**Vào shell trong container web:**

```bash
docker compose exec web bash
```

**Kết nối MySQL từ máy host** (đã map cổng `3307`):

- Host: `127.0.0.1`
- Port: `3307`
- Database: `hotel_booking`
- User: `hoteluser` / Pass: `hotelpass`  
- Hoặc root: `root` / Pass: `rootsecret`

## Lần đầu chạy

1. MySQL container khởi tạo volume mới → tự chạy `sql/schema.sql` → có đủ bảng + dữ liệu mẫu + tài khoản demo (`customer@demo.com`, `hotel@demo.com`, `admin@system.com` — mật khẩu `admin123`).
2. Nếu `web` khởi động trước khi MySQL “healthy”, Compose sẽ chờ nhờ `depends_on` + `healthcheck`.

## Sửa mật khẩu / tên DB

Chỉnh trong `docker-compose.yml` (mục `environment` của `db` và `web`) rồi:

```bash
docker compose down -v
docker compose up -d --build
```

(`-v` để tạo lại volume vì user/password đã khắc vào volume cũ.)

## Ghi chú

- Code được **mount** từ thư mục hiện tại vào container (`volumes: .:/var/www/html`) → sửa file trên máy là thấy ngay, không cần build lại trừ khi đổi `Dockerfile`.
- URL rewrite dùng `.htaccess` → cần Apache trong image (đã cấu hình).
- Chạy **ngoài Docker** (XAMPP, `php -S`): không set biến môi trường → `configs/database.php` dùng `localhost` và user `root` như trước (chỉnh `pass` cho khớp MySQL local).
