-- ============================================================
-- NẠP LẠI DỮ LIỆU MẪU cho Camp Nou
-- Xóa: đơn đặt sân, sân, khách hàng (role = customer), tin tức, quảng cáo, liên hệ
-- Giữ nguyên: cấu trúc bảng và tài khoản ADMIN
-- Cách dùng: phpMyAdmin -> chọn CSDL sancovn -> tab Import -> chọn file này
--            (hoặc bấm nút "Nạp lại dữ liệu mẫu" trong Quản trị -> Sao lưu & nạp dữ liệu)
-- Khách hàng mẫu: SĐT 0912000001 ... 0912000005, mật khẩu 123456 (hãy xóa trước khi công khai website)
-- Mỗi câu lệnh kết thúc bằng dấu ; ở cuối dòng (trang quản trị đọc file theo quy ước này)
-- ============================================================
USE sancovn;
SET NAMES utf8mb4;
CREATE TABLE IF NOT EXISTS news(id INT AUTO_INCREMENT PRIMARY KEY,title VARCHAR(200) NOT NULL,category VARCHAR(50) NOT NULL DEFAULT 'Tin tức',summary VARCHAR(300),content TEXT,status ENUM('published','hidden') DEFAULT 'published',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE IF NOT EXISTS promos(id INT AUTO_INCREMENT PRIMARY KEY,tag VARCHAR(40) NOT NULL,title VARCHAR(120) NOT NULL,body VARCHAR(300),link VARCHAR(200) DEFAULT 'tim-san.php',sort_order INT DEFAULT 0,status ENUM('active','hidden') DEFAULT 'active');
CREATE TABLE IF NOT EXISTS contacts(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100) NOT NULL,phone VARCHAR(20) NOT NULL,message TEXT NOT NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);

CREATE TABLE IF NOT EXISTS reviews(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NOT NULL,field_id INT NOT NULL,booking_id INT NOT NULL UNIQUE,rating TINYINT NOT NULL,comment VARCHAR(500),status ENUM('visible','hidden') DEFAULT 'visible',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,INDEX(field_id),FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,FOREIGN KEY(field_id) REFERENCES fields(id) ON DELETE CASCADE,FOREIGN KEY(booking_id) REFERENCES bookings(id) ON DELETE CASCADE,CHECK(rating BETWEEN 1 AND 5));
CREATE TABLE IF NOT EXISTS tickets(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NULL,name VARCHAR(100) NOT NULL,phone VARCHAR(20) NOT NULL,category VARCHAR(40) NOT NULL,subject VARCHAR(150) NOT NULL,message TEXT NOT NULL,booking_id INT NULL,reply TEXT NULL,replied_at DATETIME NULL,status ENUM('open','answered','closed') DEFAULT 'open',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,INDEX(phone));

CREATE TABLE IF NOT EXISTS booking_logs(id INT AUTO_INCREMENT PRIMARY KEY,booking_id INT NOT NULL,actor_id INT NULL,actor_name VARCHAR(100) NOT NULL,actor_role VARCHAR(10) NOT NULL DEFAULT 'admin',old_status ENUM('pending','confirmed','cancelled') NULL,new_status ENUM('pending','confirmed','cancelled') NOT NULL,note VARCHAR(255) NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,INDEX(booking_id,id),INDEX(created_at),FOREIGN KEY(booking_id) REFERENCES bookings(id) ON DELETE CASCADE);

SET FOREIGN_KEY_CHECKS=0;
DELETE FROM booking_logs;
DELETE FROM bookings;
DELETE FROM fields;
DELETE FROM users WHERE role='customer';
DELETE FROM news;
DELETE FROM promos;
DELETE FROM contacts;
DELETE FROM reviews;
DELETE FROM tickets;
ALTER TABLE reviews AUTO_INCREMENT=1;
ALTER TABLE tickets AUTO_INCREMENT=1;
ALTER TABLE booking_logs AUTO_INCREMENT=1;
ALTER TABLE bookings AUTO_INCREMENT=1;
ALTER TABLE fields AUTO_INCREMENT=1;
ALTER TABLE news AUTO_INCREMENT=1;
ALTER TABLE promos AUTO_INCREMENT=1;
ALTER TABLE contacts AUTO_INCREMENT=1;
SET FOREIGN_KEY_CHECKS=1;

-- Sân (địa chỉ và toạ độ là DỮ LIỆU MẪU quanh Sơn Dương, hãy sửa trong Quản trị)
INSERT INTO fields(name,type,price_normal,price_peak,description,address,lat,lng,status) VALUES
('S5.1 Camp Nou',5,200000,300000,'Sân 5 người có đèn chiếu sáng, cỏ nhân tạo thế hệ mới êm chân; hợp nhóm bạn đá giao hữu và tập luyện buổi tối.','Sơn Dương, Tuyên Quang',21.6905000,105.3920000,'active'),
('S5.2 Camp Nou',5,220000,320000,'Sân 5 người mặt cỏ mới thay, có ghế ngồi nghỉ ven sân; hợp đá cặp đội, tập thể dục nhóm và họp lớp.','Sơn Dương, Tuyên Quang',21.6880000,105.3955000,'active'),
('S7.1 Camp Nou',7,350000,500000,'Sân 7 người có phòng thay đồ; kích thước cân đối cho đội phong trào và giải nội bộ công ty.','Sơn Dương, Tuyên Quang',21.6821000,105.3768000,'active'),
('S7.2 Camp Nou',7,380000,550000,'Sân 7 người đèn LED sáng đều, bãi giữ xe rộng; tiện cho đội đông người và team building.','Sơn Dương, Tuyên Quang',21.6850000,105.3801000,'active'),
('S11.1 Camp Nou',11,900000,1300000,'Sân 11 người có khán đài nhỏ; hợp trận giao hữu đủ đội hình, tập huấn và giải đấu cộng đồng.','Sơn Dương, Tuyên Quang',21.6959000,105.4012000,'active'),
('S11.2 Camp Nou',11,950000,1400000,'Sân 11 người (đang bảo trì mặt cỏ – dùng để minh họa trạng thái bảo trì)','Sơn Dương, Tuyên Quang',21.6990000,105.4040000,'maintenance'),
('S5.3 Camp Nou',5,190000,280000,'Sân 5 người mặt cỏ êm, có đèn chiếu sáng; hợp nhóm bạn đá giao hữu buổi tối.','Khu trung tâm, Sơn Dương, Tuyên Quang',21.6930000,105.3880000,'active'),
('S5.4 Camp Nou',5,210000,310000,'Sân 5 người có ghế ngồi nghỉ và khu để đồ; hợp đá cặp đội và tập thể dục nhóm.','Khu phía Đông, Sơn Dương, Tuyên Quang',21.6862000,105.3990000,'active'),
('S5.5 Camp Nou',5,240000,340000,'Sân 5 người đèn LED, lưới chắn bóng cao; hợp giải đấu nhỏ và họp lớp.','Khu phía Bắc, Sơn Dương, Tuyên Quang',21.7000000,105.3905000,'active'),
('S7.3 Camp Nou',7,340000,480000,'Sân 7 người mặt cỏ mới, có phòng thay đồ và điểm bán nước ngay cạnh sân.','Khu phía Nam, Sơn Dương, Tuyên Quang',21.6790000,105.3845000,'active'),
('S7.4 Camp Nou',7,360000,520000,'Sân 7 người đèn LED sáng đều, bãi giữ xe rộng; hợp team building và giải nội bộ.','Khu phía Tây, Sơn Dương, Tuyên Quang',21.6905000,105.3745000,'active'),
('S7.5 Camp Nou',7,400000,580000,'Sân 7 người rộng rãi, có khán đài mini và khoảng trống tổ chức sự kiện nhỏ.','Khu phía Bắc, Sơn Dương, Tuyên Quang',21.7025000,105.3960000,'active'),
('S11.3 Camp Nou',11,880000,1250000,'Sân 11 người tiêu chuẩn, mặt cỏ đều; hợp trận giao hữu và tập huấn đội.','Khu phía Đông, Sơn Dương, Tuyên Quang',21.6890000,105.4070000,'active'),
('S11.4 Camp Nou',11,920000,1350000,'Sân 11 người có khán đài, đèn cột cao; hợp giải đấu cộng đồng.','Khu phía Bắc, Sơn Dương, Tuyên Quang',21.7040000,105.3850000,'active'),
('S11.5 Camp Nou',11,1000000,1450000,'Sân 11 người quy mô lớn, khoảng không rộng quanh sân; hợp concert và sự kiện ngoài trời.','Khu phía Nam, Sơn Dương, Tuyên Quang',21.6760000,105.3930000,'active');

-- Khách hàng mẫu (mật khẩu 123456)
INSERT INTO users(name,phone,password,role) VALUES
('Nguyễn Hoàng Long','0912000001','$2b$10$Q6HCBwjTRzNn8WCAUByYauSiGWOu8eameFoFhiXi0plMLcEDM90Oa','customer'),
('Trần Đức Thịnh','0912000002','$2b$10$Q6HCBwjTRzNn8WCAUByYauSiGWOu8eameFoFhiXi0plMLcEDM90Oa','customer'),
('Lê Văn Khánh','0912000003','$2b$10$Q6HCBwjTRzNn8WCAUByYauSiGWOu8eameFoFhiXi0plMLcEDM90Oa','customer'),
('Phạm Minh Tuấn','0912000004','$2b$10$Q6HCBwjTRzNn8WCAUByYauSiGWOu8eameFoFhiXi0plMLcEDM90Oa','customer'),
('Hoàng Quốc Việt','0912000005','$2b$10$Q6HCBwjTRzNn8WCAUByYauSiGWOu8eameFoFhiXi0plMLcEDM90Oa','customer');

-- Đơn đặt sân mẫu: ngày tính theo hôm nay nên luôn có dữ liệu quá khứ (thống kê doanh thu) và sắp tới (đơn chờ xác nhận)
INSERT INTO bookings(user_id,field_id,play_date,start_hour,end_hour,total,status) VALUES
((SELECT id FROM users WHERE phone='0912000001'),(SELECT id FROM fields WHERE name='S5.1 Camp Nou'),DATE_SUB(CURDATE(),INTERVAL 60 DAY),18,20,600000,'confirmed'),
((SELECT id FROM users WHERE phone='0912000002'),(SELECT id FROM fields WHERE name='S7.1 Camp Nou'),DATE_SUB(CURDATE(),INTERVAL 45 DAY),17,19,1000000,'confirmed'),
((SELECT id FROM users WHERE phone='0912000003'),(SELECT id FROM fields WHERE name='S5.2 Camp Nou'),DATE_SUB(CURDATE(),INTERVAL 40 DAY),8,10,440000,'confirmed'),
((SELECT id FROM users WHERE phone='0912000004'),(SELECT id FROM fields WHERE name='S11.1 Camp Nou'),DATE_SUB(CURDATE(),INTERVAL 35 DAY),16,18,2200000,'confirmed'),
((SELECT id FROM users WHERE phone='0912000001'),(SELECT id FROM fields WHERE name='S5.1 Camp Nou'),DATE_SUB(CURDATE(),INTERVAL 30 DAY),19,21,600000,'confirmed'),
((SELECT id FROM users WHERE phone='0912000005'),(SELECT id FROM fields WHERE name='S7.2 Camp Nou'),DATE_SUB(CURDATE(),INTERVAL 21 DAY),15,17,760000,'confirmed'),
((SELECT id FROM users WHERE phone='0912000002'),(SELECT id FROM fields WHERE name='S5.1 Camp Nou'),DATE_SUB(CURDATE(),INTERVAL 14 DAY),17,19,600000,'confirmed'),
((SELECT id FROM users WHERE phone='0912000003'),(SELECT id FROM fields WHERE name='S7.1 Camp Nou'),DATE_SUB(CURDATE(),INTERVAL 10 DAY),18,20,1000000,'cancelled'),
((SELECT id FROM users WHERE phone='0912000004'),(SELECT id FROM fields WHERE name='S5.2 Camp Nou'),DATE_SUB(CURDATE(),INTERVAL 7 DAY),16,18,540000,'confirmed'),
((SELECT id FROM users WHERE phone='0912000005'),(SELECT id FROM fields WHERE name='S5.1 Camp Nou'),DATE_SUB(CURDATE(),INTERVAL 3 DAY),20,22,600000,'confirmed'),
((SELECT id FROM users WHERE phone='0912000001'),(SELECT id FROM fields WHERE name='S7.1 Camp Nou'),DATE_SUB(CURDATE(),INTERVAL 1 DAY),19,21,1000000,'confirmed'),
((SELECT id FROM users WHERE phone='0912000002'),(SELECT id FROM fields WHERE name='S5.1 Camp Nou'),DATE_ADD(CURDATE(),INTERVAL 1 DAY),18,20,600000,'pending'),
((SELECT id FROM users WHERE phone='0912000003'),(SELECT id FROM fields WHERE name='S7.2 Camp Nou'),DATE_ADD(CURDATE(),INTERVAL 2 DAY),17,20,1650000,'pending'),
((SELECT id FROM users WHERE phone='0912000004'),(SELECT id FROM fields WHERE name='S5.2 Camp Nou'),DATE_ADD(CURDATE(),INTERVAL 2 DAY),6,8,440000,'confirmed'),
((SELECT id FROM users WHERE phone='0912000005'),(SELECT id FROM fields WHERE name='S11.1 Camp Nou'),DATE_ADD(CURDATE(),INTERVAL 3 DAY),17,19,2600000,'pending');

-- Lịch sử xác nhận mẫu: mỗi đơn có dòng "Tạo đơn"; đơn đã xác nhận có thêm quyết định của chủ sân;
-- đơn đã hủy có cả hai bước (xác nhận rồi đổi quyết định sang hủy) để xem được tính năng đổi quyết định.
INSERT INTO booking_logs(booking_id,actor_id,actor_name,actor_role,old_status,new_status,note,created_at) SELECT id,user_id,'Khách hàng','customer',NULL,'pending','Khách đặt sân trên website',created_at FROM bookings;
INSERT INTO booking_logs(booking_id,actor_id,actor_name,actor_role,old_status,new_status,note,created_at) SELECT id,NULL,'Chủ sân','admin','pending','confirmed','Đã gọi điện xác nhận với khách',DATE_ADD(created_at,INTERVAL 25 MINUTE) FROM bookings WHERE status='confirmed';
INSERT INTO booking_logs(booking_id,actor_id,actor_name,actor_role,old_status,new_status,note,created_at) SELECT id,NULL,'Chủ sân','admin','pending','confirmed','Đã gọi điện xác nhận với khách',DATE_ADD(created_at,INTERVAL 25 MINUTE) FROM bookings WHERE status='cancelled';
INSERT INTO booking_logs(booking_id,actor_id,actor_name,actor_role,old_status,new_status,note,created_at) SELECT id,NULL,'Chủ sân','admin','confirmed','cancelled','Khách báo bận đột xuất, đổi quyết định: hủy đơn',DATE_ADD(created_at,INTERVAL 90 MINUTE) FROM bookings WHERE status='cancelled';

-- Tin tức mẫu
INSERT INTO news(title,category,summary,content) VALUES
('Hướng dẫn đặt sân online trong 3 bước','Hướng dẫn','Tìm sân, chọn khung giờ trống và gửi đơn – chỉ mất vài phút trên điện thoại hoặc máy tính.','Bước 1: vào mục Tìm sân, lọc theo loại sân hoặc khung giờ, hoặc xem vị trí các sân trên bản đồ.\n\nBước 2: mở lịch của sân, chọn ngày rồi bấm vào các ô giờ trống liền nhau. Hệ thống hiển thị tổng tiền ngay.\n\nBước 3: bấm Xác nhận đặt. Đơn ở trạng thái Chờ xác nhận cho đến khi chủ sân duyệt; bạn theo dõi trong mục Tài khoản.'),
('Sân 5, 7 hay 11 người: chọn loại nào cho đội bạn?','Kinh nghiệm','Mỗi loại sân phù hợp một quy mô và mục đích chơi khác nhau. Cùng so sánh nhanh trước khi đặt.','Sân 5 người nhỏ gọn, nhịp độ nhanh, chi phí mỗi giờ thấp – hợp nhóm bạn đá giải trí.\n\nSân 7 người cân bằng giữa vận động và chiến thuật, là lựa chọn phổ biến của các đội phong trào.\n\nSân 11 người dành cho trận đủ đội hình hoặc giải đấu, cần số người đông và chi phí cao hơn.'),
('Chọn giày đá bóng cho sân cỏ nhân tạo','Kinh nghiệm','Giày đế đinh thấp giúp bám sân tốt và giảm áp lực lên khớp gối, mắt cá.','Trên cỏ nhân tạo, nên chọn giày có đế nhiều đinh thấp (thường gọi là giày TF) thay vì giày đinh dài dùng cho cỏ tự nhiên.\n\nKhởi động kỹ, chọn giày vừa chân và thay giày khi đế đã mòn để hạn chế trơn trượt và chấn thương.'),
('Thông báo giờ mở cửa và giờ cao điểm','Thông báo','Sân mở cửa từ 6h đến 23h mỗi ngày; từ 17h áp dụng giá giờ cao điểm.','Giờ mở cửa: 6h – 23h mỗi ngày. Mỗi lần đặt tối đa 4 giờ liên tục.\n\nGiá giờ thường áp dụng trước 17h, từ 17h trở đi áp dụng giá giờ cao điểm. Bảng giá chi tiết xem tại mục Bảng giá.');

-- Quảng cáo / ưu đãi trên trang chủ
INSERT INTO promos(tag,title,body,link,sort_order) VALUES
('Giờ sáng','Đặt sớm – chọn giờ đẹp','Khung 6h–11h tính giá giờ thường và còn nhiều giờ trống. Đặt trước để giữ sân cho cả đội.','tim-san.php?slot=1',1),
('Giờ vàng','Tối nay đá sân nào?','Xem nhanh các sân còn trống trong khung 17h–22h hôm nay.','tim-san.php?slot=3',2),
('Đội cố định','Đá cố định hàng tuần?','Liên hệ chủ sân để được tư vấn lịch đặt cố định cho đội của bạn.','lien-he.php',3);

-- Tin nhắn liên hệ mẫu
INSERT INTO contacts(name,phone,message) VALUES
('Nguyễn Hoàng Long','0912000001','Đội mình muốn đặt sân 7 người cố định tối thứ Bảy hàng tuần, chủ sân tư vấn giúp.'),
('Trần Đức Thịnh','0912000002','Cho mình hỏi sân có cho thuê áo bib và bóng không ạ?');

-- Đánh giá và phiếu hỗ trợ MẪU (để minh họa; hãy xóa ở Quản trị -> Hỗ trợ & đánh giá trước khi công khai)
INSERT INTO reviews(user_id,field_id,booking_id,rating,comment,created_at) SELECT user_id,field_id,id,5,'Mình đặt sân S5.1 cho nhóm bạn cũ đá giao hữu tối thứ Sáu. Đèn chiếu sáng đều, không có điểm tối nào, bóng lăn rất êm nhờ lớp cỏ nhân tạo mới. Đặt sân trên web nhanh, chủ sân xác nhận chỉ sau ít phút. Đá xong cả nhóm còn ngồi nghỉ ở ghế ven sân khá thoải mái. Chắc chắn sẽ quay lại vào tuần sau.',TIMESTAMP(DATE_SUB(CURDATE(),INTERVAL 59 DAY),'21:42:00') FROM bookings WHERE status='confirmed' AND play_date<CURDATE() ORDER BY id LIMIT 1 OFFSET 0;
INSERT INTO reviews(user_id,field_id,booking_id,rating,comment,created_at) SELECT user_id,field_id,id,4,'Công ty mình thuê sân 7 người để đá giải nội bộ cuối quý, 14 anh em chia hai đội. Phòng thay đồ gọn gàng, có chỗ để đồ cá nhân. Khung 17h–19h là giờ cao điểm nên giá nhỉnh hơn nhưng bù lại sân sạch và đèn sáng. Mong bên sân bổ sung thêm vài ghế cho đội dự bị. Nhìn chung rất đáng tiền.',TIMESTAMP(DATE_SUB(CURDATE(),INTERVAL 44 DAY),'09:07:00') FROM bookings WHERE status='confirmed' AND play_date<CURDATE() ORDER BY id LIMIT 1 OFFSET 1;
INSERT INTO reviews(user_id,field_id,booking_id,rating,comment,created_at) SELECT user_id,field_id,id,5,'Lần đầu đá buổi sáng sớm và thấy rất dễ chịu: trời mát, sân vắng, mặt cỏ mới thay nên chạy không bị đau gối. Đặt khung 8h–10h giá giờ thường, rẻ hơn hẳn buổi tối. Có ghế ngồi nghỉ ven sân, nhóm mình mang nước ngồi tâm sự thêm một lúc. Sẽ chuyển lịch đá cố định sang sáng cuối tuần.',TIMESTAMP(DATE_SUB(CURDATE(),INTERVAL 40 DAY),'11:26:00') FROM bookings WHERE status='confirmed' AND play_date<CURDATE() ORDER BY id LIMIT 1 OFFSET 2;
INSERT INTO reviews(user_id,field_id,booking_id,rating,comment,created_at) SELECT user_id,field_id,id,4,'Đội mình tổ chức trận giao hữu 11 người với đội bạn bên Yên Sơn. Sân rộng đúng chuẩn, khán đài nhỏ vừa đủ cho người nhà đến cổ vũ. Chiều cuối tuần khá đông nên mình phải đặt trước ba ngày mới có đúng khung giờ mong muốn. Trận đấu diễn ra suôn sẻ, hẹn gặp lại ở giải sau.',TIMESTAMP(DATE_SUB(CURDATE(),INTERVAL 34 DAY),'19:53:00') FROM bookings WHERE status='confirmed' AND play_date<CURDATE() ORDER BY id LIMIT 1 OFFSET 3;
INSERT INTO reviews(user_id,field_id,booking_id,rating,comment,created_at) SELECT user_id,field_id,id,5,'Lần thứ hai đặt sân S5.1 và vẫn hài lòng như lần đầu. Lần này đá khung 19h–21h, sân sáng và mặt cỏ vẫn êm. Điểm cộng là giá hiển thị rõ ràng trước khi bấm đặt, ra sân không phát sinh thêm khoản nào. Đội mình đã chốt đá thứ Sáu hàng tuần ở đây.',TIMESTAMP(DATE_SUB(CURDATE(),INTERVAL 29 DAY),'22:18:00') FROM bookings WHERE status='confirmed' AND play_date<CURDATE() ORDER BY id LIMIT 1 OFFSET 4;
INSERT INTO reviews(user_id,field_id,booking_id,rating,comment,created_at) SELECT user_id,field_id,id,3,'Sân 7 người đèn LED sáng, bãi giữ xe rộng nên đội đông người đi xe máy hay ô tô đều tiện. Tuy nhiên khung 15h–17h trời còn nắng gắt, khu nghỉ chưa có mái che nên cầu thủ dự bị khá vất vả. Mình góp ý bên sân lắp thêm mái hoặc dù che. Nếu đá sau 17h thì mình đánh giá sân tốt hơn nhiều.',TIMESTAMP(DATE_SUB(CURDATE(),INTERVAL 20 DAY),'07:41:00') FROM bookings WHERE status='confirmed' AND play_date<CURDATE() ORDER BY id LIMIT 1 OFFSET 5;
INSERT INTO reviews(user_id,field_id,booking_id,rating,comment,created_at) SELECT user_id,field_id,id,4,'Rủ đồng nghiệp đá cặp đội sau giờ làm, đặt 17h–19h. Quy trình đặt sân đơn giản: chọn ngày, bấm các ô giờ liền nhau, hệ thống tự cộng tiền giờ thường và giờ cao điểm. Chủ sân gọi xác nhận nhanh, đến đúng giờ là có sân. Trừ điểm nhỏ là giờ cao điểm khá đông nên khởi động xong phải chờ nhóm trước ra.',TIMESTAMP(DATE_SUB(CURDATE(),INTERVAL 13 DAY),'20:05:00') FROM bookings WHERE status='confirmed' AND play_date<CURDATE() ORDER BY id LIMIT 1 OFFSET 6;
INSERT INTO reviews(user_id,field_id,booking_id,rating,comment,created_at) SELECT user_id,field_id,id,5,'Con trai mình và các bạn trong câu lạc bộ thiếu niên thuê sân S5.2 tập chiều thứ Sáu. Mặt cỏ êm, an toàn khi các cháu va chạm, có ghế cho phụ huynh ngồi xem. Nhân viên nhiệt tình nhắc giờ và hỗ trợ dọn sân sau khi đá. Mình đánh giá cao sự chu đáo này.',TIMESTAMP(DATE_SUB(CURDATE(),INTERVAL 6 DAY),'12:34:00') FROM bookings WHERE status='confirmed' AND play_date<CURDATE() ORDER BY id LIMIT 1 OFFSET 7;
INSERT INTO reviews(user_id,field_id,booking_id,rating,comment,created_at) SELECT user_id,field_id,id,5,'Đá đêm khung 20h–22h, trời mát nên chạy được cả trận không mệt. Sân vẫn sáng đèn tới giờ cuối, mặt cỏ khô ráo, không trơn. Mình dùng bản đồ vệ tinh trên web để tìm lối vào và chỗ gửi xe, vào sân rất dễ dù lần đầu đến. Đã giới thiệu cho cả nhóm bạn cùng lớp.',TIMESTAMP(DATE_SUB(CURDATE(),INTERVAL 2 DAY),'23:09:00') FROM bookings WHERE status='confirmed' AND play_date<CURDATE() ORDER BY id LIMIT 1 OFFSET 8;
INSERT INTO tickets(user_id,name,phone,category,subject,message,reply,replied_at,status) SELECT id,name,phone,'Hủy / đổi giờ','Muốn dời đơn sang giờ muộn hơn','Mình muốn dời đơn tuần sau sang khung giờ muộn hơn, nhờ chủ sân hỗ trợ.','Chào bạn, nếu khung giờ mới còn trống bạn có thể gọi hotline để được đổi giờ nhanh nhất.',NOW(),'answered' FROM users WHERE phone='0912000001';
INSERT INTO tickets(user_id,name,phone,category,subject,message,status) SELECT id,name,phone,'Giá & thanh toán','Hỏi về giá thuê cả ngày cuối tuần','Cho mình hỏi giá thuê sân 7 người cả buổi sáng cuối tuần cho đội 14 người.','open' FROM users WHERE phone='0912000002';
