# NhaKhoa2 — Hệ thống quản lý phòng khám nha khoa (mẫu)

Tài liệu này mô tả nhanh mục đích của project, các công nghệ sử dụng, cách chạy trên máy local, các chức năng chính và thông tin tác giả.

**Mô tả dự án**
- `NhaKhoa2` là một project mẫu quản lý phòng khám nha khoa (demo). Project cung cấp giao diện cho khách hàng đặt lịch hẹn, quản trị viên quản lý cuộc hẹn, hóa đơn, và lịch sử khám chữa.

**Công nghệ**
- PHP (codebase chính).
- PDO (data access). Hiện cấu hình mặc định sử dụng driver `sqlsrv` cho SQL Server.
- Microsoft SQL Server (có thể chuyển sang MySQL nếu cần).
- HTML / CSS (giao diện cơ bản, file `css/style.css`).
- Chạy trên WAMP (Apache + PHP) trên Windows.

**Cách chạy (tóm tắt)**
1. Import database mẫu: chạy `SQLQuery3.sql` để tạo database và dữ liệu mẫu (đề xuất tên DB: `QuanLyNhaKhoa`). File `SQLQuery3.sql` nằm ở thư mục gốc của project.
   - Dùng SQL Server Management Studio (SSMS) hoặc `sqlcmd` cho SQL Server.
   - Hoặc dùng phpMyAdmin / `mysql` nếu bạn đã chỉnh SQL cho MySQL.
2. Cấu hình kết nối: sửa [config/db.php](config/db.php) — cập nhật `$server`, `$dbname`, `$username`, `$password` cho phù hợp môi trường của bạn.
3. Đặt thư mục project vào web root (mặc định `c:/wamp64/www/NhaKhoa2`) và khởi động WAMP/Apache.
4. Mở trình duyệt: `http://localhost/NhaKhoa2`.

Ví dụ cấu hình PDO MySQL (nếu chuyển đổi):

```php
// Ví dụ chuyển sang MySQL (thay thế trong config/db.php nếu cần)
$host = '127.0.0.1';
$dbname = 'QuanLyNhaKhoa';
$user = 'root';
$pass = '';
try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Lỗi kết nối DB: ' . $e->getMessage());
}
```

**Chức năng chính**
- Đặt lịch hẹn (khách hàng) — file tham khảo: `customer/appointment.php` và `customer/appointment_save.php`.
- Quản lý cuộc hẹn (admin) — `admin/appointment_list.php`, `admin/appointment_add.php`, `admin/appointment_edit.php`, `admin/appointment_confirm.php`, `admin/appointment_delete.php`.
- Quản lý hóa đơn và thanh toán — `admin/invoice_list.php`, `admin/invoice_paid.php`, `customer/invoice_success.php`.
- Xác thực người dùng (đăng nhập/đăng ký) — `auth/login.php`, `auth/register.php`.
- Lưu trữ lịch sử khám chữa — `admin/history_list.php`, `admin/history_detail.php`.

**Git — cách chạy và đóng góp nhanh**
- Clone project:

```bash
git clone <repository-url>
cd NhaKhoa2
```
- Tạo branch cho tính năng:

```bash
git checkout -b feature/ten-tinh-nang
# sửa code
git add .
git commit -m "Mô tả: ..."
git push -u origin feature/ten-tinh-nang
```

**Tác giả**
Tài khoản admin
Tk: admin@gmai.com
Mk: 123456
Tài khoản khách hàng có thể đăng kí
Vidu
Tk: ducanh2004kgkg@gmail.com
Mk: 
---
File tham chiếu chính: [config/db.php](config/db.php)


