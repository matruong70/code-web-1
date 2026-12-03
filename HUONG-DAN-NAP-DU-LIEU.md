# Hướng dẫn nạp lại dữ liệu – Camp Nou

Có 3 file dữ liệu và 1 trang quản trị liên quan:

| File / trang | Dùng để |
|---|---|
| `database.sql` | Tạo CSDL `sancovn` + cấu trúc bảng + 3 sân ban đầu (cài mới). Không có tài khoản admin. |
| `du-lieu-mau.sql` | Xóa sân/đơn/lịch sử xác nhận/khách/tin/quảng cáo/liên hệ rồi nạp bộ dữ liệu mẫu (sân, 5 khách, 15 đơn kèm lịch sử xác nhận mẫu, tin, quảng cáo…). **Giữ tài khoản admin.** |
| `nang-cap-ban-do.sql` | Chỉ dành cho CSDL cũ chưa có cột `address, lat, lng` (cài mới không cần). |
| Quản trị → **Sao lưu & nạp dữ liệu** (`admin/du-lieu.php`) | Tải file sao lưu `.sql`; nạp lại dữ liệu mẫu bằng một nút bấm. |

## 1. Cài mới hoàn toàn
1. Bật Apache + MySQL trong XAMPP/Laragon, chép thư mục `campnou` vào `htdocs` (hoặc `www`).
2. Mở `http://localhost/phpmyadmin` → tab **Import** → chọn `database.sql` → **Go**.
3. Mở `http://localhost/campnou/cai-dat.php` → tạo tài khoản admin → **xóa file `cai-dat.php`**.
4. (Tùy chọn) Import thêm `du-lieu-mau.sql` để có dữ liệu minh họa.

## 2. Nạp lại dữ liệu mẫu
- **Cách nhanh:** đăng nhập admin → *Quản trị* → tab *Sao lưu & nạp dữ liệu* → gõ `NAP LAI` → bấm **Nạp lại dữ liệu mẫu**.
- **Bằng phpMyAdmin:** chọn CSDL `sancovn` ở cột trái → tab **Import** → chọn `du-lieu-mau.sql` → **Go**.

Sau khi nạp: khách mẫu có SĐT `0912000001` … `0912000005`, mật khẩu `123456`. Hãy xóa các tài khoản này trước khi đưa website lên mạng thật. Ngày của đơn mẫu tính theo ngày hôm nay (có đơn quá khứ để thống kê doanh thu và đơn sắp tới đang chờ xác nhận), nên nạp lại ở thời điểm nào số liệu cũng "mới".

## 3. Sao lưu và khôi phục dữ liệu thật
**Sao lưu:** Quản trị → *Sao lưu & nạp dữ liệu* → **Tải file sao lưu (.sql)**. Hoặc dùng dòng lệnh:
```
C:\xampp\mysql\bin\mysqldump -u root sancovn > sancovn-backup.sql
```
**Khôi phục:** phpMyAdmin → chọn CSDL `sancovn` → tab **Import** → chọn file sao lưu → **Go**. Hoặc:
```
C:\xampp\mysql\bin\mysql -u root sancovn < sancovn-backup.sql
```
File sao lưu có lệnh `DROP TABLE IF EXISTS` nên sẽ thay thế hoàn toàn dữ liệu hiện tại (kể cả admin). File chứa số điện thoại khách và mật khẩu đã mã hóa: không gửi công khai.

**Về bảng lịch sử xác nhận (`booking_logs`, từ v27):** nằm trong file sao lưu và được khôi phục cùng đơn đặt sân. Nếu bạn khôi phục một file sao lưu *cũ* (tạo trước v27, chưa có bảng này) thì lịch sử hiện có không bị xóa và có thể không khớp với các đơn vừa khôi phục. Khi đó chạy trong phpMyAdmin: `DELETE FROM booking_logs;` để bắt đầu lịch sử mới (đơn đặt sân không bị ảnh hưởng).

## 4. Làm lại từ đầu
Trong phpMyAdmin chạy `DROP DATABASE sancovn;` rồi làm lại mục 1. (Mất toàn bộ dữ liệu, kể cả admin.)

## 5. Lỗi thường gặp
| Thông báo | Cách xử lý |
|---|---|
| `Unknown database 'sancovn'` | Chưa import `database.sql` (file này tự tạo CSDL). |
| `Table '...' doesn't exist` | CSDL còn trống: import `database.sql` trước, rồi mới import `du-lieu-mau.sql`. |
| `Access denied for user` | Sai user/mật khẩu MySQL: sửa trong `config.php` (mặc định `root`, mật khẩu rỗng). |
| Import báo file quá lớn | Tăng `upload_max_filesize` và `post_max_size` trong `php.ini`, khởi động lại Apache. |
| Chữ tiếng Việt bị lỗi | Khi Import chọn bảng mã `utf-8`; các bảng dùng `utf8mb4`. |
| Nút nạp lại báo "Chưa gõ đúng chữ xác nhận" | Gõ đúng `NAP LAI` (không dấu, có khoảng trắng ở giữa). |
| Mất admin sau khi khôi phục | File sao lưu cũ không có admin: mở lại `cai-dat.php` (nếu đã xóa, chép lại từ bản gốc) để tạo mới. |
