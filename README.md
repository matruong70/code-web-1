# Website quản lý & cho thuê sân cỏ nhân tạo (PHP + MySQL)

## Cài đặt (XAMPP/Laragon)
1. Chép thư mục `campnou` vào `htdocs` (hoặc `www`).
2. Mở phpMyAdmin → Import `database.sql`.
3. Sửa user/mật khẩu MySQL trong `config.php` nếu khác `root` / rỗng.
4. Mở `http://localhost/campnou/cai-dat.php` → tạo tài khoản admin → **xóa file `cai-dat.php`**.
4b. (Tùy chọn) Import thêm `du-lieu-mau.sql` để có sân, khách, đơn đặt mẫu. Xem `HUONG-DAN-NAP-DU-LIEU.md`.
5. Truy cập `http://localhost/campnou/`.

## Chức năng
- Khách: xem sân theo loại (5/7/11 người), xem khung giờ trống theo ngày, đặt sân, xem/hủy đơn đang chờ.
- Admin: xác nhận/hủy đơn, thêm sân, bật/tắt bảo trì, thống kê doanh thu theo tháng.
- Giá thường/cao điểm (từ 17h), tối đa 4 giờ/lần, không đặt giờ đã qua.

## Thay đổi so với bản gốc
- Bỏ hash admin gõ tay (không kiểm chứng được) → tạo admin qua `cai-dat.php` bằng `password_hash`.
- Chống đặt trùng giờ chắc hơn: khóa dòng sân (`FOR UPDATE`) trong transaction.
- Kiểm tra ngày hợp lệ, giờ đã qua, giới hạn giờ; `CHECK(end_hour>start_hour)` ở CSDL.
- Cookie phiên HttpOnly/SameSite, `hash_equals` cho CSRF, khóa 60s sau 5 lần đăng nhập sai.
- Admin: luồng trạng thái một chiều (đã hủy không mở lại), kiểm tra dữ liệu thêm sân.
- Hiển thị trạng thái tiếng Việt, bảng cuộn ngang trên điện thoại, có `<head>/<body>` đúng chuẩn.

## Giao diện mới (theo bố cục kiểu sanbong.vn)
- `assets/style.css`: toàn bộ CSS (màu chủ đạo sửa ở `:root`).
- Trang chủ: hero + ô tìm kiếm (tên, loại sân, khung giờ), số liệu thật từ CSDL, thẻ sân "Còn sân trống hôm nay", 3 bước đặt, FAQ, footer.
- Trang đặt sân: lưới giờ, bấm chọn khoảng giờ, hiện tổng tiền ngay.
- Sửa số điện thoại/email/địa chỉ ở các hằng `SITE_*` trong `config.php`.

## Banner trượt
Trang chủ có banner tự chuyển (5 giây), có nút ‹ ›, chấm tròn, vuốt trên điện thoại, dừng khi rê chuột.
Mặc định dùng 3 nền vẽ bằng CSS (sân ban đêm, hoàng hôn, ban ngày). Muốn dùng ảnh thật: bỏ ảnh `.jpg/.png/.webp` vào `assets/banner/` (nên 1920x800), các ảnh tự thành slide.

## Giao diện v6
Làm mới toàn bộ: bảng màu xanh ngọc + vàng hổ phách, header kính mờ, ô tìm kiếm một dải, thẻ sân có hình sân bóng vẽ bằng SVG, hiệu ứng nổi khi rê chuột. Toàn bộ nằm trong `assets/style.css` (đổi màu ở `:root`).

## Bản đồ & gim vị trí sân (v7)
- Bản đồ dùng Leaflet + OpenStreetMap (miễn phí, không cần API key; cần có Internet khi xem).
- Mỗi sân có `address`, `lat`, `lng`. **Đã import CSDL cũ?** chạy `nang-cap-ban-do.sql` trong phpMyAdmin. Cài mới thì dùng `database.sql`.
- Toạ độ trong file SQL chỉ là dữ liệu mẫu quanh Sơn Dương: vào Quản trị → Quản lý sân → cột "Vị trí trên bản đồ" để sửa theo vị trí thật.
- Trang chủ: bấm sân ↔ ghim đồng bộ, nút "Sân gần tôi" (xin quyền định vị) sắp xếp theo khoảng cách, nút "Chỉ đường" mở Google Maps.
- Banner có 3 nội dung đổi theo từng slide, tự chạy 5,5 giây, dừng khi đang gõ ở ô tìm kiếm.

## Cấu trúc nhiều trang (v8)
| Trang | Nội dung |
|---|---|
| `index.php` | Trang chủ: banner, số liệu, ưu đãi/quảng cáo, loại sân, sân nổi bật, tin tức mới, khu quảng cáo đối tác |
| `tim-san.php` | Tìm sân: bộ lọc + danh sách + bản đồ ghim vị trí |
| `bang-gia.php` | Bảng giá từng sân + cách tính tiền |
| `tin-tuc.php` | Danh sách tin theo mục + trang đọc bài |
| `huong-dan.php` | Hướng dẫn đặt sân, theo dõi/hủy đơn |
| `hoi-dap.php` | Câu hỏi thường gặp |
| `lien-he.php` | Thông tin liên hệ + form gửi tin nhắn |
| `admin/noi-dung.php` | Quản trị: đăng/ẩn/xóa tin tức, quảng cáo, xem tin nhắn liên hệ |

Các bảng `news`, `promos`, `contacts` tự được tạo (kèm nội dung mẫu) ở lần truy cập đầu tiên. Nội dung mẫu chỉ để minh họa – hãy sửa/xóa trong Quản trị → Tin tức, quảng cáo & liên hệ.

## Hoạt động, sao lưu & nạp lại dữ liệu (v10)
| Thành phần | Nội dung |
|---|---|
| `hoat-dong.php` | Hoạt động & sự kiện trên sân cỏ nhân tạo: team building, concert, tennis, giải đấu, thể dục nhóm, tiệc – nút "Nhận tư vấn" chuyển sang form liên hệ có sẵn nội dung |
| `admin/du-lieu.php` | Quản trị: xem số dòng từng bảng, tải file sao lưu `.sql`, nạp lại dữ liệu mẫu (gõ `NAP LAI`) |
| `lib-du-lieu.php`, `du-lieu-mau.sql`, `HUONG-DAN-NAP-DU-LIEU.md` | Hàm sao lưu/nạp, bộ dữ liệu mẫu, hướng dẫn chi tiết |

Sửa lỗi: tải lại trang sau khi tạo admin / đặt sân không còn báo "Confirm Form Resubmission" (chuyển hướng sau khi xử lý form); báo lỗi dễ hiểu khi chưa kết nối được CSDL; sửa liên kết "Xóa bộ lọc" ở Tìm sân; bỏ trang "Nghiên cứu PHP".
Cấu hình hoạt động nằm ở hàm `activities()` trong `config.php`.

## Camp Nou (v11)
- Đổi thương hiệu thành **Camp Nou**; thư mục website là `campnou` (`http://localhost/campnou/`). Tên CSDL vẫn là `sancovn` để không phải import lại.
- Sân đổi tên `Camp Nou A1, A2` (5 người), `B1, B2` (7 người), `C1, C2` (11 người). CSDL cũ: chạy `doi-ten-san.sql` hoặc nạp lại `du-lieu-mau.sql`.
- Phân loại hoạt động theo loại sân (sửa trong `activities()` ở `config.php`): sân 7 = team building, tennis; sân 11 = concert, giải đấu 11 người; sân 5 = giải mini, thể dục nhóm, tiệc/họp lớp. Hiện thành nhãn "Phù hợp" trên thẻ sân và bảng tổng hợp ở trang Hoạt động.

## Banner ảnh & trang phụ (v12)
- Banner: `assets/banner/banner-1..3.jpg` tự thành 3 slide (ảnh gốc nhỏ nên hơi mờ khi phóng to; ảnh 1920x800 sẽ nét hơn).
- Mọi trang phụ có dải thông tin nhanh ở đầu trang (`facts_strip()`) và mục "Xem tiếp" ở cuối (`related_block()`), cùng nằm trong `config.php`.
- Thêm trang `gioi-thieu.php`; bổ sung quy định đặt sân (Hướng dẫn), 3 câu hỏi mới (Hỏi đáp), ghi chú giá sự kiện (Bảng giá), chọn hoạt động nhanh (Liên hệ).


## Bản v9: vệ tinh + thêm sân + mô tả
- **Bản đồ vệ tinh** (Esri World Imagery) ở trang Tìm sân và mini-map ở trang đặt sân; khung lớp ở góc phải để đổi giữa Vệ tinh / Bản đồ đường phố và bật/tắt tên đường. Code dùng chung nằm ở `assets/bando.js`. Cần có Internet; ảnh vệ tinh có thể cũ hoặc mờ ở một số vùng nông thôn. Nếu triển khai thương mại, hãy xem điều khoản dịch vụ Esri hoặc dùng nhà cung cấp bản đồ có khóa API riêng.
- **Thêm 9 sân mẫu** (A3–A5, B3–B5, C3–C5; tổng 15 sân): có sẵn trong `database.sql` (cài mới) và `du-lieu-mau.sql`; với CSDL đang dùng, bấm **Quản trị → Sao lưu & nạp dữ liệu → Thêm 9 sân mẫu** (chạy `them-san-mau.sql`, không xóa dữ liệu).
- Toạ độ các sân mẫu **chỉ là ước lượng**: hãy xem lớp Vệ tinh và chỉnh lại cho đúng vị trí sân thật.
- Thêm đoạn mô tả ở trang chủ, tìm sân, đặt sân (thông tin sân + chỉ đường), bảng giá, tin tức, hỏi đáp, tài khoản và các trang quản trị.


## Bản v10: xóa sân, hỗ trợ khách hàng, đánh giá
- **Xóa sân** (Quản trị → Quản lý sân → cột Xóa): có hộp xác nhận; sân đã có đơn thì xóa kèm các đơn và đánh giá của sân đó. Muốn chỉ ẩn tạm thì dùng trạng thái Bảo trì.
- **Hỗ trợ khách hàng**: nút **Hỗ trợ** nổi ở góc phải mọi trang khách (gọi hotline, gửi yêu cầu, tra cứu, hướng dẫn, hỏi đáp); trang `ho-tro.php` để gửi phiếu và tra cứu phản hồi bằng mã phiếu (HT0001) + số điện thoại; admin trả lời ở `admin/ho-tro.php`.
- **Đánh giá**: khách có đơn đã xác nhận và buổi chơi đã kết thúc bấm **Đánh giá** trong Tài khoản (`danh-gia.php`, 1–5 sao + nhận xét, mỗi đơn một lần). Điểm hiện ở thẻ sân, trang sân và mục "Khách hàng nói gì" ở trang chủ; admin ẩn/xóa ở `admin/ho-tro.php`. Tên khách được rút gọn (Nguyễn A.).
- Bảng `reviews`, `tickets` tự được tạo ở lần truy cập đầu; `du-lieu-mau.sql` có thêm 6 đánh giá và 2 phiếu MẪU (xóa trước khi công khai).

## Trang đặt sân mới (v11)
- `dat-san.php`: bố cục 2 cột – trái: **1) chọn ngày** (dải 14 ngày kèm số giờ còn trống, hoặc lịch tới 60 ngày) và **2) chọn giờ** (chia Sáng / Trưa-chiều / Tối cao điểm); phải: **Tóm tắt đặt sân** dính khi cuộn (ngày, giờ, thời lượng, chi tiết giờ thường/cao điểm, tổng tiền).
- Chọn giờ: bấm 1 ô, bấm tiếp ô liền kề hoặc ô xa hơn để kéo dài (chỉ khi mọi ô ở giữa còn trống); bấm ô đầu/cuối để rút ngắn; tối đa `MAX_HOURS` giờ.
- Ô giờ có 5 trạng thái: còn trống, cao điểm, đang chọn, bạn đã đặt, đã kín/đã qua.
- Chưa đăng nhập: vẫn xem lịch; nút "Đăng nhập để đặt sân" quay lại đúng trang sau khi đăng nhập.
- Đặt xong: chuyển hướng (tránh gửi lại form) và hiện thẻ xác nhận có mã đơn `DSxxxx`.
- Server vẫn kiểm tra lại toàn bộ (ngày, giờ, tối đa giờ, ≤ 60 ngày) và khóa dòng sân khi ghi để không trùng giờ.
- Điện thoại: thanh tổng tiền cố định ở đáy màn hình. CSS nằm ở cuối `assets/style.css`.

## Bản v12: liên hệ, CSKH, tên sân, đánh giá
- **Liên hệ**: số hotline/Zalo `0349 110 733` đặt ở hằng `SITE_PHONE` và `SITE_ZALO` trong `config.php` (đổi một chỗ, cả website đổi theo). Trang Liên hệ có nút Nhắn Zalo / Gọi ngay.
- **CSKH** (nút xanh góc phải dưới mọi trang khách): Chat Zalo, Gọi ngay, gửi yêu cầu hỗ trợ, tra cứu phiếu, hướng dẫn, hỏi đáp; hiện trạng thái "Đang trực" trong giờ `OPEN_HOUR`–`CLOSE_HOUR`.
- **Tên sân** theo thứ tự `Camp Nou A, B, C …` (A1→A, A2→B, B1→C, B2→D, C1→E, C2→F, A3→G … C5→O). Loại sân (5/7/11 người) vẫn hiện bên cạnh tên.
- **Đánh giá**: hiện họ tên đầy đủ của khách (hàm `mask_name()` trong `config.php`), kèm ngày + giờ; bấm vào đánh giá để mở hộp thoại xem đầy đủ nội dung và nút "Xem sân & đặt". Dữ liệu mẫu có 9 đánh giá dài, ngày giờ khác nhau.
- Đặt múi giờ `Asia/Ho_Chi_Minh` trong `config.php` để "giờ đã qua" và giờ trực CSKH tính đúng giờ Việt Nam.
- **CSDL đang chạy**: chạy `cap-nhat-v12.sql` trong phpMyAdmin (không xóa đơn đặt, tài khoản). `du-lieu-mau.sql` cũng đã cập nhật nếu muốn nạp lại từ đầu.

## Bản v13: tên sân dễ nhớ + banner hai bên
- **Tên sân**: `S5.1 Camp Nou … S5.5` (sân 5 người), `S7.1 … S7.5` (sân 7 người), `S11.1 … S11.5` (sân 11 người). Nhìn tên là biết loại sân. (Mục "Bản v12" ở trên về tên A, B, C… đã được thay bằng cách đặt tên này.) CSDL đang chạy: chạy `cap-nhat-v13.sql`. Sân thêm mới trong Quản trị cứ đặt theo mẫu `S5.6 Camp Nou`.
- **Banner quảng cáo hai bên** (`side_ads()` trong `config.php`): 2 banner cột trái, 2 banner cột phải, đứng yên khi cuộn, chỉ hiện khi màn hình rộng từ 1600px, có nút "Ẩn quảng cáo". Bấm banner mở trang Liên hệ đã điền sẵn nội dung hợp tác. Nội dung hiện tại là thẻ MẪU (giày, quần áo, phụ kiện, nước uống) – thay bằng ảnh thật của nhà tài trợ bằng cách chép `trai-1.jpg, trai-2.jpg, phai-1.jpg, phai-2.jpg` vào `assets/ads/` (xem `assets/ads/HUONG-DAN.txt`).

## Bản v14: trang adidas, banner giữa trang chủ, trang Hoạt động mới
- **Trang quảng cáo `adidas.php`**: phần đầu, 6 nhóm sản phẩm (giày TF/AG, áo đấu, bóng, găng thủ môn, tất & bọc ống đồng, túi), gợi ý theo loại sân 5/7/11, khối **Liên hệ quảng cáo** và dòng ghi chú "Nội dung quảng cáo". Không ghi giá/ưu đãi: người dùng bấm sang adidas.com.vn. Ảnh nền tùy chọn: `assets/ads/adidas/hero.jpg`. Hai banner bên trang (cột trái) và footer cũng dẫn tới trang này.
- **Banner giữa trang chủ** (`index.php`): khối adidas, bên dưới vẫn giữ khu "Thương hiệu của bạn có thể xuất hiện ở đây" + nút Liên hệ quảng cáo (mở trang Liên hệ đã điền sẵn).
- **Trang Hoạt động & sự kiện** viết lại: lọc theo loại sân (Tất cả / 5 / 7 / 11), thẻ hoạt động có biểu tượng + sân phù hợp (kèm số sân), mục "Chọn quy mô sân" (số sân, giá từ, hoạt động phù hợp), quy trình 4 bước dạng dòng thời gian, khối tư vấn Zalo / gọi.
- Thanh menu gọn hơn, ẩn thanh cuộn ngang; file CSS có số phiên bản tự đổi theo lần sửa nên trình duyệt không giữ CSS cũ.


## v15 – Tách quản trị & trang quảng cáo
- Quản trị nằm riêng ở `admin/` (đăng nhập tại `/campnou/admin/dang-nhap.php`, phiên đăng nhập riêng, `admin.php` cũ chuyển hướng sang đây). Tài khoản admin **không** đăng nhập được ở trang khách; website khách không còn nút Quản trị.
- Banner "Bạn là chủ sân?" ở trang chủ được thay bằng khối quảng cáo trỏ tới `quang-cao.php` (trang giới thiệu các vị trí quảng cáo, số liệu lấy từ CSDL).


## v16 – Dịch vụ mở rộng & giao diện
- **Cửa hàng tại sân** (`cua-hang.php`): đặt trước đồ uống/phụ kiện, mua hoặc thuê dụng cụ, gắn vào đơn sân, giỏ hàng tính tiền trực tiếp; kho trừ khi đặt, hoàn lại khi hủy.
- **Gói hội viên** (`hoi-vien.php`): đăng ký gói, chủ sân kích hoạt; hội viên được giảm giá cho đơn dịch vụ (đặt online và bán tại quầy theo SĐT).
- **Tìm đối thủ** (`tim-doi-thu.php`): đăng kèo, nhận kèo, chủ kèo thấy SĐT đội nhận.
- **Quản trị**: `admin/dich-vu.php` (đơn dịch vụ, bán/thuê tại quầy, kho) và `admin/hoi-vien.php` (kích hoạt hội viên, quản lý gói, kiểm duyệt kèo).
- Bảng mới tự tạo khi mở website (không cần import). Giá và tồn kho là **dữ liệu mẫu**, sửa trong Quản trị.
- Giao diện: menu thả xuống Dịch vụ, hiệu ứng hiện dần, thẻ nâng khi rê chuột, đổ bóng menu khi cuộn (`assets/fx.js`, tôn trọng chế độ giảm chuyển động).

## v19
- Banner trang Tìm đối thủ dùng ảnh sân bóng VS (`assets/img/tim-doi-thu-banner.svg`, bản ngang của ảnh trên thẻ Dịch vụ) với lớp phủ nhạt hơn. Đổi ảnh/độ phủ ở dòng `ph_img` / `ph_ov` đầu trang `tim-doi-thu.php`.


## Bản v22: làm lại trang đăng nhập
- **Khách** (`tai-khoan.php`) và **quản trị** (`admin/dang-nhap.php`) dùng chung bố cục hai cột: bên trái logo + lợi ích, bên phải form. Có hiện/ẩn mật khẩu, cảnh báo Caps Lock, nhớ số điện thoại (chỉ SĐT, lưu trên trình duyệt), kiểm tra SĐT/mật khẩu ngay khi gõ, thanh đo độ mạnh mật khẩu, đếm ngược khi bị tạm khóa.
- **Logic**: SĐT chấp nhận +84/84/khoảng trắng; chống dò mật khẩu theo SĐT (5 lần sai/10 phút) và theo IP (25 lần), lưu ở bảng `login_log` (tự tạo) nên đổi cookie không né được; luôn kiểm tra băm để không lộ SĐT có tồn tại; báo số lần thử còn lại; về đúng trang đang xem sau khi đăng nhập (khách: trang đặt sân; admin: trang quản trị đang mở); tài khoản admin đăng nhập nhầm ở trang khách được hướng sang trang quản trị.
- **Đăng xuất** chỉ thoát đúng khu vực (khách không làm mất phiên admin và ngược lại); phiên quản trị tự hết hạn sau 2 giờ không hoạt động.
- **Quên mật khẩu**: liên kết mở Trung tâm hỗ trợ với chủ đề sẵn; admin vào **Khách hàng & mật khẩu** (`admin/khach-hang.php`) để cấp mật khẩu tạm (hiện một lần, đồng thời mở khóa), khách tự đổi lại ở Tài khoản → Đổi mật khẩu.


## Bản v23: quản trị dạng thanh bên + hiệu ứng rê chuột
- **Khu quản trị**: tất cả tác vụ gom về **cột dọc bên trái** (logo, nhóm Tổng quan / Nội dung / Khách hàng / Hệ thống, mục đang mở có vạch vàng, huy hiệu số đơn chờ xác nhận và phiếu hỗ trợ chưa trả lời), thanh trên cùng hiện tên trang + tài khoản + Đăng xuất, cuối cột có "Xem website". Trên điện thoại cột này thu thành menu ☰. Toàn bộ nằm ở `admin/inc.php` (`admin_head`) và cuối `assets/style.css`, các trang admin cũ không phải sửa.
- **Hiệu ứng rê chuột**: thẻ *Vì sao chọn* (thanh màu chạy ngang, ô số xoay + đổi màu, đèn rọi theo con trỏ), banner *Quảng cáo* (nền chuyển màu, vệt sáng quét, nút có mũi tên dịch chuyển), khối đối tác (adidas) và dải quảng cáo vàng. Tự tắt khi thiết bị cảm ứng hoặc người dùng bật "giảm chuyển động".

## Bản v25: hai banner sản phẩm giữa trang chủ
- Thay hai vị trí cũ (khối adidas và dải "Thương hiệu của bạn có thể xuất hiện ở đây") bằng hai banner thiết kế riêng, gọi bằng `pb_banner('adidas')` và `pb_banner('nike')` trong `index.php`:
  - **adidas – áo đấu**: khung đen/trắng, 4 ô sản phẩm (áo sân nhà, trẻ em, bản đặc biệt, áo tập), nút Xem áo đấu (sang `adidas.php`) và adidas.com.vn.
  - **Nike – giày tennis**: nền sân đất nện có vạch kẻ sân, 3 ô giày (sân cứng, nhẹ êm, đất nện), nút sang nike.com/vn và trang Hoạt động tennis.
- Mỗi banner có nhãn "Quảng cáo" và liên kết **Đặt banner tại đây** (mở trang Liên hệ điền sẵn nội dung hợp tác). Khối "Đưa thương hiệu của bạn đến người chơi Camp Nou" cuối trang chủ vẫn dẫn tới `quang-cao.php`.
- Nội dung sửa trong hàm `pb_banner()` ở `config.php` (tiêu đề, mô tả, tên sản phẩm, giá tùy chọn ở phần tử thứ 4 của mỗi sản phẩm). Hình minh họa vẽ bằng SVG ở `assets/img/ad/`, không dùng logo hay ảnh của hãng; muốn dùng ảnh thật thì chép `sp-1.jpg…` vào `assets/ads/adidas/` hoặc `assets/ads/nike/`.

## Bản v26: sửa lỗi hiển thị
- **Trang Hoạt động & sự kiện** bị dồn/đè thẻ: do class `.hd` của thẻ hoạt động trùng với `.hd` của thanh menu dính (sticky). Đã đổi toàn bộ sang tiền tố `hv-` (`hv`, `hv-grid`, `hv-top`, `hv-ic`, `hv-fit`, `hv-ac`, `hvf`).
- **Hình sản phẩm trong banner** không hiện: hình áo/giày nay được vẽ trực tiếp bằng PHP (`pb_art()` trong `config.php`, dạng data URI) nên không cần thư mục `assets/img/ad/` nữa.
- **Banner adidas** chuyển xuống cuối trang chủ (ngay trên chân trang); banner Nike giữ ở giữa trang.

## Bản v27: Lịch sử xác nhận – đổi quyết định bất cứ lúc nào
Trước đây đơn **đã hủy là trạng thái cuối** (không mở lại được) và hệ thống không lưu ai đã xác nhận/hủy, lúc nào. Từ v27:
- **Đổi quyết định tự do:** chờ xác nhận ⇄ đã xác nhận ⇄ đã hủy. Mỗi đơn có nút theo trạng thái hiện tại: *Xác nhận*, *Chuyển về chờ*, *Hủy đơn*, *Mở lại (chờ xác nhận)*, *Xác nhận lại*.
- **Hoàn tác:** nút *↶ Hoàn tác* đưa đơn về đúng trạng thái trước thao tác gần nhất (bản thân việc hoàn tác cũng được ghi lại, nên bấm lần nữa sẽ quay lại như cũ).
- **Ghi lại mọi thay đổi:** bảng mới `booking_logs` lưu ai làm (quản trị / khách hàng), lúc nào, từ trạng thái nào sang trạng thái nào và **lý do/ghi chú** (tùy chọn). Dòng "Tạo đơn" được ghi khi khách đặt sân; khách tự hủy đơn chờ ở *Tài khoản* cũng được ghi.
- **Không bao giờ trùng giờ:** khi mở lại một đơn đã hủy, hệ thống khóa dòng sân trong transaction (cùng cách làm của trang đặt sân) và kiểm tra khung giờ đó có còn trống không. Nếu đã có đơn khác, thao tác bị từ chối kèm mã đơn đang giữ giờ.
- **Trang mới Quản trị → Lịch sử xác nhận** (`admin/lich-su.php`): mỗi đơn là một thẻ có dòng thời gian, lọc theo trạng thái hiện tại, tìm theo tên/SĐT/sân/mã `DS0012`, lọc theo thời gian có thao tác, phân trang. Trang *Đơn đặt & sân* cũng có cột **Mã**, **Đổi quyết định** và liên kết **Lịch sử (n)** tới đúng đơn.
- **Cập nhật cho CSDL đang chạy:** không cần làm gì, bảng `booking_logs` tự tạo ở lần truy cập đầu tiên (các đơn cũ chưa có lịch sử; từ lần đổi trạng thái tiếp theo sẽ được ghi). Cài mới: `database.sql` đã có sẵn bảng. Sao lưu và nạp dữ liệu mẫu (`du-lieu-mau.sql`) đã tính cả bảng này, dữ liệu mẫu có kèm lịch sử, trong đó có một đơn "xác nhận rồi đổi quyết định sang hủy".
- File thay đổi: `lib-lich-su.php` (mới, logic lõi), `admin/lich-su.php` (mới), `admin/inc.php`, `admin/index.php`, `config.php`, `dat-san.php`, `tai-khoan.php`, `lib-du-lieu.php`, `admin/du-lieu.php`, `database.sql`, `du-lieu-mau.sql`, `assets/style.css`.


## v28
- Trang đặt sân: khối "Thông tin sân" làm lại thành 2 cột: thẻ thông tin (loại sân, giá, giờ) và thẻ vị trí gồm mini map, địa chỉ nổi bật, nút Chỉ đường, Sao chép địa chỉ. Sân chưa có tọa độ vẫn có nút Chỉ đường theo địa chỉ. Style cuối `assets/style.css`.

## v29
- Tìm sân: sửa ô trắng lớn trong thẻ sân (lớp CSS `.ad` của banner quảng cáo trùng với dòng địa chỉ, nay địa chỉ dùng `.addr`); thêm mini map tĩnh (`map_thumb()` trong config.php) có ghim đúng vị trí.
- Banner quảng cáo hai bên và ô sản phẩm adidas/Nike ở trang chủ dùng ảnh trong `assets/ads/`; thẻ quảng cáo có ảnh vuông + hãng, tên, nút.

## v30
- Ảnh quảng cáo đặt theo đúng tên file gốc (xem assets/ads/HUONG-DAN.txt); ô adidas thứ 4 giờ cũng có ảnh thật (áo tập); nhãn ô Nike khớp tên ảnh.
