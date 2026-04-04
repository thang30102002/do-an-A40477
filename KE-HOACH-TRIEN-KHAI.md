# Kế hoạch triển khai dự án

Tài liệu này tóm tắt **kế hoạch triển khai** phần mềm theo đặc tả trong báo cáo **Chuyên đề tốt nghiệp** — đề tài: *Xây dựng website booking và quản lý khách sạn* (tham chiếu file `CĐTN_A40477 (1).docx`).

---

## 1. Mục tiêu và phạm vi

| Hạng mục | Nội dung |
|----------|----------|
| **Mục tiêu** | Nền tảng web đặt phòng khách sạn: tìm kiếm, xem chi tiết, đặt phòng, thanh toán; kênh quản trị cho admin khách sạn và admin hệ thống. |
| **Phạm vi** | Ứng dụng web, truy cập qua trình duyệt, hỗ trợ khách đặt phòng và quản lý khách sạn. |
| **Tác nhân** | Khách hàng; Admin khách sạn; Admin hệ thống (theo use case trong tài liệu). |

---

## 2. Kiến trúc và công nghệ (theo tài liệu)

| Lớp | Công nghệ / ghi chú |
|-----|---------------------|
| **Kiến trúc** | Client – Server (HTTP/HTTPS), server xử lý logic và truy vấn CSDL. |
| **Back-end** | PHP, mô hình **MVC** (Model – View – Controller). |
| **Front-end** | HTML/CSS/JS, **Bootstrap** (giao diện responsive, component). |
| **Cơ sở dữ liệu** | **MySQL** (PDO/MySQLi), có thể quản trị qua phpMyAdmin / MySQL Workbench. |
| **Môi trường phát triển** | **XAMPP** (Apache, PHP, MySQL) hoặc tương đương; trình soạn thảo (VD: Visual Studio Code). |

---

## 3. Cơ sở dữ liệu — thứ tự triển khai

Thiết kế trong báo cáo gồm các bảng sau; nên **tạo schema theo thứ tự phụ thuộc khóa ngoại** (bảng danh mục trước, bảng giao dịch sau):

| TT | Bảng | Vai trò |
|----|------|---------|
| 1 | `utilities` | Danh mục tiện ích |
| 2 | `status_booking` | Danh mục trạng thái đơn |
| 3 | `admin` | Tài khoản admin hệ thống |
| 4 | `users` | Khách hàng |
| 5 | `admin_hotel` | Admin khách sạn |
| 6 | `hotel` | Thông tin khách sạn |
| 7 | `hotel_utilities` | Nhiều–nhiều khách sạn – tiện ích |
| 8 | `rooms` | Loại phòng |
| 9 | `booking` | Đơn đặt phòng |
| 10 | `reviews` | Đánh giá / bình luận |

**Việc cần làm:** script SQL khởi tạo DB, ràng buộc PK/FK, dữ liệu mẫu (tiện ích, trạng thái), tài khoản thử nghiệm (theo chính sách bảo mật — mật khẩu băm).

---

## 4. Lộ trình chức năng theo giai đoạn

Giai đoạn được sắp xếp để **có thể kiểm thử sớm** và giảm phụ thuộc chéo.

### Giai đoạn 0 — Nền tảng kỹ thuật

- Cấu hình virtual host / document root, bật `mod_rewrite` (Apache) nếu dùng URL thân thiện.
- Chuẩn hóa entry point (`index.php`), routing `PATH_INFO`, autoload hoặc include có kiểm soát.
- Thống nhất **base URL** cho asset (`public/`), xử lý session an toàn.

### Giai đoạn 1 — Xác thực & phân quyền

Theo đặc tả UC (đăng nhập/đăng ký ba vai):

| Ưu tiên | Chức năng | Ghi chú theo tài liệu |
|---------|-----------|------------------------|
| 1.1 | Đăng nhập khách hàng | Email + mật khẩu; thông báo thành công / lỗi; validate thiếu/sai. |
| 1.2 | Đăng ký khách hàng | Email, mật khẩu, họ tên, SĐT; tài liệu đề cập **email mã xác nhận** — cần dịch vụ gửi mail hoặc giả lập (dev). |
| 1.3 | Đăng nhập / đăng ký **Admin khách sạn** | Luồng “Hợp tác…”; sau đăng ký: bổ sung thông tin khách sạn, loại phòng. |
| 1.4 | Đăng nhập **Admin hệ thống** | Tài khoản được cấp; vào màn quản trị tổng. |

**Phân quyền:** middleware hoặc kiểm tra session + vai trò trước khi vào từng nhóm route.

### Giai đoạn 2 — Luồng khách hàng (booking)

Đồng bộ với quy trình nghiệp vụ trong báo cáo (tìm → xem → đặt → thanh toán):

| Ưu tiên | Chức năng |
|---------|-----------|
| 2.1 | Tìm kiếm khách sạn (địa điểm, vùng, số ngày, …) |
| 2.2 | Danh sách kết quả |
| 2.3 | Xem chi tiết khách sạn & loại phòng |
| 2.4 | Đặt phòng (yêu cầu đăng nhập hoặc nhập họ tên, SĐT, email nếu tài liệu cho phép khách chưa login) |
| 2.5 | Thanh toán (tích hợp cổng hoặc mô phỏng theo phạm vi đồ án) |
| 2.6 | Bình luận / đánh giá khách sạn |

### Giai đoạn 3 — Quản trị khách sạn (Admin khách sạn)

| Ưu tiên | Chức năng |
|---------|-----------|
| 3.1 | Quản lý thông tin khách sạn |
| 3.2 | CRUD loại phòng (`rooms`) |
| 3.3 | Quản lý đơn đặt phòng |
| 3.4 | Quản lý khách hàng (theo đơn / danh sách liên quan khách sạn) |
| 3.5 | Thống kê doanh thu |

### Giai đoạn 4 — Quản trị hệ thống (Admin)

| Ưu tiên | Chức năng |
|---------|-----------|
| 4.1 | Quản lý tài khoản admin khách sạn |
| 4.2 | Quản lý tài khoản khách hàng |
| 4.3 | Thống kê đơn đặt phòng toàn hệ thống / theo khách sạn |
| 4.4 | Thống kê doanh thu (tổng hợp) |

### Giai đoạn 5 — Hoàn thiện phi chức năng & triển khai

- Kiểm thử luồng chính; chỉnh responsive; kiểm tra bảo mật cơ bản (SQL injection, XSS, session).
- Tối ưu truy vấn, index CSDL.
- Hướng dẫn cài đặt (PHP version, extension `pdo_mysql`, quyền thư mục upload nếu có).
- Đóng gói tài liệu bàn giao (theo Chương 5 — triển khai trong báo cáo).

---

## 5. Ma trận chức năng ↔ thành phần kỹ thuật (gợi ý)

| Nhóm | Controller / module | Model / bảng chính |
|------|---------------------|---------------------|
| Auth khách | `User` / Auth | `users` |
| Auth admin KS | `AdminHotel` | `admin_hotel`, `hotel` |
| Auth admin HT | `Admin` | `admin` |
| Catalog | `Hotel`, `Room` | `hotel`, `rooms`, `utilities`, `hotel_utilities` |
| Booking | `Booking` | `booking`, `status_booking` |
| Review | `Review` | `reviews` |
| Báo cáo | `Report` | truy vấn tổng hợp trên `booking`, `hotel` |

*(Tên class/file có thể chỉnh theo codebase thực tế — ví dụ project hiện tại dùng `Home`, `Product`, …)*

---

## 6. Rủi ro và điều chỉnh thực tế

| Rủi ro | Cách xử lý gợi ý |
|--------|------------------|
| Gửi email mã đăng ký | Dùng SMTP thật (Gmail, SendGrid) hoặc log mã trên môi trường dev. |
| Thanh toán thật | Sandbox cổng thanh toán hoặc luồng “thanh toán khi nhận phòng” tùy phạm vi. |
| Tài liệu có hình minh họa lệch ngữ cảnh (VD: giáo viên/lớp học) | Ưu tiên theo **mục lục & đặc tả UC**; hình ảnh chỉ tham khảo bố cục UI. |
| Codebase hiện có (A40477) | Ánh xố từng giai đoạn vào thư mục `app/controllers`, `app/models`, `app/views`; bổ sung model PDO và migrate dần khỏi logic cứng / session demo. |

---

## 7. Sản phẩm bàn giao (checklist)

- [ ] CSDL MySQL đúng lược đồ, có file `.sql` hoặc migration.
- [ ] Đủ ba luồng đăng nhập + đăng ký theo vai (hoặc giải thích phạm vi cắt giảm).
- [ ] Luồng booking end-to-end có thể demo.
- [ ] Module quản trị khách sạn và admin hệ thống khớp yêu cầu tối thiểu.
- [ ] Hướng dẫn cài đặt (môi trường, cấu hình DB, chạy local).
- [ ] Báo cáo / slide bảo vệ cập nhật số hình chụp màn hình thực tế (Chương 5).

---

## 8. Tham chiếu

- Báo cáo gốc: `CĐTN_A40477 (1).docx` — Chương 1 (yêu cầu), Chương 2 (kiến trúc), Chương 3 (đặc tả UC), Chương 4 (CSDL), Chương 5 (triển khai).
- Tóm tắt kỹ thuật codebase: `THONG-TIN-HE-THONG.md` (nếu có trong repo).

---

*Tài liệu được tổng hợp từ nội dung văn bản trích xuất từ file Word; không thay thế bản PDF/Word đã nộp. Cập nhật khi đổi phạm vi hoặc hạn nộp.*
