-- Chạy file này trong phpMyAdmin (tab SQL, chọn CSDL sancovn) nếu bạn ĐÃ import database.sql từ bản cũ.
ALTER TABLE fields ADD COLUMN address VARCHAR(255) NULL AFTER description, ADD COLUMN lat DECIMAL(10,7) NULL AFTER address, ADD COLUMN lng DECIMAL(10,7) NULL AFTER lat;
-- Toạ độ MẪU, hãy chỉnh lại theo vị trí thật trong trang Quản trị:
UPDATE fields SET address='Sơn Dương, Tuyên Quang',lat=21.6905,lng=105.3920 WHERE name='S5.1 Camp Nou';
UPDATE fields SET address='Sơn Dương, Tuyên Quang',lat=21.6821,lng=105.3768 WHERE name='S7.1 Camp Nou';
UPDATE fields SET address='Sơn Dương, Tuyên Quang',lat=21.6959,lng=105.4012 WHERE name='S11.1 Camp Nou';
