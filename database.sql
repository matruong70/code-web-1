CREATE DATABASE IF NOT EXISTS sancovn CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sancovn;
CREATE TABLE users(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100) NOT NULL,phone VARCHAR(15) NOT NULL UNIQUE,password VARCHAR(255) NOT NULL,role ENUM('customer','admin') DEFAULT 'customer',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE fields(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100) NOT NULL,type TINYINT NOT NULL COMMENT '5,7,11 nguoi',price_normal INT NOT NULL,price_peak INT NOT NULL COMMENT 'gia tu 17h',description TEXT,address VARCHAR(255) NULL,lat DECIMAL(10,7) NULL,lng DECIMAL(10,7) NULL,status ENUM('active','maintenance') DEFAULT 'active');
CREATE TABLE bookings(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NOT NULL,field_id INT NOT NULL,play_date DATE NOT NULL,start_hour TINYINT NOT NULL,end_hour TINYINT NOT NULL,total INT NOT NULL,status ENUM('pending','confirmed','cancelled') DEFAULT 'pending',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id),FOREIGN KEY(field_id) REFERENCES fields(id),INDEX(field_id,play_date),CHECK(end_hour>start_hour));
CREATE TABLE booking_logs(id INT AUTO_INCREMENT PRIMARY KEY,booking_id INT NOT NULL,actor_id INT NULL,actor_name VARCHAR(100) NOT NULL,actor_role VARCHAR(10) NOT NULL DEFAULT 'admin',old_status ENUM('pending','confirmed','cancelled') NULL,new_status ENUM('pending','confirmed','cancelled') NOT NULL,note VARCHAR(255) NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,INDEX(booking_id,id),INDEX(created_at),FOREIGN KEY(booking_id) REFERENCES bookings(id) ON DELETE CASCADE);
-- Địa chỉ và toạ độ (lat, lng) dưới đây chỉ là DỮ LIỆU MẪU quanh Sơn Dương – hãy sửa lại trong trang Quản trị.
INSERT INTO fields(name,type,price_normal,price_peak,description,address,lat,lng) VALUES
('S5.1 Camp Nou',5,200000,300000,'Sân 5 người có đèn chiếu sáng, cỏ nhân tạo thế hệ mới êm chân; hợp nhóm bạn đá giao hữu và tập luyện buổi tối.','Sơn Dương, Tuyên Quang',21.6905000,105.3920000),
('S7.1 Camp Nou',7,350000,500000,'Sân 7 người có phòng thay đồ; kích thước cân đối cho đội phong trào và giải nội bộ công ty.','Sơn Dương, Tuyên Quang',21.6821000,105.3768000),
('S11.1 Camp Nou',11,900000,1300000,'Sân 11 người có khán đài nhỏ; hợp trận giao hữu đủ đội hình, tập huấn và giải đấu cộng đồng.','Sơn Dương, Tuyên Quang',21.6959000,105.4012000),
('S5.3 Camp Nou',5,190000,280000,'Sân 5 người mặt cỏ êm, có đèn chiếu sáng; hợp nhóm bạn đá giao hữu buổi tối.','Khu trung tâm, Sơn Dương, Tuyên Quang',21.6930000,105.3880000),
('S5.4 Camp Nou',5,210000,310000,'Sân 5 người có ghế ngồi nghỉ và khu để đồ; hợp đá cặp đội và tập thể dục nhóm.','Khu phía Đông, Sơn Dương, Tuyên Quang',21.6862000,105.3990000),
('S5.5 Camp Nou',5,240000,340000,'Sân 5 người đèn LED, lưới chắn bóng cao; hợp giải đấu nhỏ và họp lớp.','Khu phía Bắc, Sơn Dương, Tuyên Quang',21.7000000,105.3905000),
('S7.3 Camp Nou',7,340000,480000,'Sân 7 người mặt cỏ mới, có phòng thay đồ và điểm bán nước ngay cạnh sân.','Khu phía Nam, Sơn Dương, Tuyên Quang',21.6790000,105.3845000),
('S7.4 Camp Nou',7,360000,520000,'Sân 7 người đèn LED sáng đều, bãi giữ xe rộng; hợp team building và giải nội bộ.','Khu phía Tây, Sơn Dương, Tuyên Quang',21.6905000,105.3745000),
('S7.5 Camp Nou',7,400000,580000,'Sân 7 người rộng rãi, có khán đài mini và khoảng trống tổ chức sự kiện nhỏ.','Khu phía Bắc, Sơn Dương, Tuyên Quang',21.7025000,105.3960000),
('S11.3 Camp Nou',11,880000,1250000,'Sân 11 người tiêu chuẩn, mặt cỏ đều; hợp trận giao hữu và tập huấn đội.','Khu phía Đông, Sơn Dương, Tuyên Quang',21.6890000,105.4070000),
('S11.4 Camp Nou',11,920000,1350000,'Sân 11 người có khán đài, đèn cột cao; hợp giải đấu cộng đồng.','Khu phía Bắc, Sơn Dương, Tuyên Quang',21.7040000,105.3850000),
('S11.5 Camp Nou',11,1000000,1450000,'Sân 11 người quy mô lớn, khoảng không rộng quanh sân; hợp concert và sự kiện ngoài trời.','Khu phía Nam, Sơn Dương, Tuyên Quang',21.6760000,105.3930000);
-- Tài khoản admin KHÔNG seed sẵn: mở http://localhost/campnou/cai-dat.php để tạo, rồi xóa file đó.
