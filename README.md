# DAWNCHILL — HỆ THỐNG QUẢN LÝ & ĐẶT PHÒNG KHÁCH SẠN

Đồ án môn **Thực hành làm việc nhóm** — Website quản lý và đặt phòng khách sạn **DawnChill Hotel**, hỗ trợ đầy đủ luồng nghiệp vụ cho **Khách hàng**, **Quản trị viên (Admin)** và **Nhân viên (Quản lý, Lễ tân, Bếp trưởng, Nhân viên phục vụ/dọn phòng)**.

---

## Mục lục

- [Thành viên nhóm](#thành-viên-nhóm)
- [Tính năng chính](#tính-năng-chính)
- [Công nghệ sử dụng](#công-nghệ-sử-dụng)
- [Hướng dẫn cài đặt & chạy Demo](#hướng-dẫn-cài-đặt--chạy-demo)
- [Tài khoản Demo](#tài-khoản-demo)
- [Cấu trúc thư mục](#cấu-trúc-thư-mục)
- [Hình minh hoạ](#hình-minh-hoạ)

---

## Thành viên nhóm

| STT | Họ và tên | Vai trò | Phần phụ trách |
| --- | --- | --- | --- |
| 1 | Nguyễn Anh Kiệt | Trưởng nhóm | Điều phối, đặt phòng, thanh toán / webhook |
| 2 | Trần Gia Bin | Thành viên | Giao diện khách hàng / danh sách phòng |
| 3 | Nguyễn Tấn Cường | Thành viên | Hệ thống ẩm thực / đơn món |
| 4 | Thongme Laongam | Thành viên | Cổng Admin / quản lý phòng & tiện nghi |
| 5 | Hoàng Thân Quốc Thắng | Thành viên | Cổng nhân viên / chatbot / tối ưu giao diện |

---

## Tính năng chính

### 1. Dành cho Khách hàng
- Tìm kiếm và lọc phòng trống theo ngày nhận/trả, số lượng người lớn/trẻ em, tầng và tiện ích.
- Chọn số phòng cụ thể, tính phụ thu trẻ em tự động, đổi ngày / yêu cầu check-out sớm.
- Đăng ký, đăng nhập, quên mật khẩu qua OTP Gmail (PHPMailer) + Image CAPTCHA.
- Tích điểm & hạng thành viên (Member, Silver, Gold, Platinum) và quy đổi điểm khi đặt phòng.
- Đặt món ăn từ thực đơn nhà hàng (QR, COD, cộng vào hóa đơn trả phòng), đánh giá phòng & thích món ăn.
- Hỗ trợ khách hàng thông minh **3 tầng**: Chatbot AI (tra cứu phòng trống, giá, chính sách, đơn cá nhân, đặt phòng/đặt món) → tự chuyển **Lễ tân tự động** khi vượt khả năng → đẩy ưu tiên cho **Lễ tân thật** tiếp quản kèm gợi ý trả lời AI.

### 2. Dành cho Quản trị viên (`/admin`)
- Dashboard thống kê doanh thu, đặt phòng, đánh giá, người dùng.
- Quản lý phòng, số phòng, trạng thái bảo dưỡng/dọn phòng, tiện ích, trình chiếu, kho vật dụng, thực đơn, tài khoản nhân viên, hạng thành viên và cài đặt hệ thống.
- Duyệt đặt phòng, đổi ngày, hoàn tiền và xuất hóa đơn PDF (`fpdf186`).

### 3. Dành cho Nhân viên (`/nhanvien`)
- **Quản lý**: theo dõi biểu đồ doanh thu phòng/ẩm thực, chấm công và báo cáo ngày.
- **Lễ tân**: check-in/check-out, duyệt ảnh chuyển khoản cọc, xử lý đổi ngày, hoàn tiền, live chat với khách, lập/in hóa đơn & khoản bồi thường.
- **Bếp trưởng**: nhận đơn món ăn, cập nhật trạng thái chế biến và kiểm món.
- **Nhân viên phục vụ**: nhận task dọn phòng sau check-out và giao món đến phòng.

---

## Công nghệ sử dụng

- **Frontend:** HTML5, CSS3, JavaScript (Vanilla JS), Bootstrap Icons, SwiperJS, Chart.js
- **Backend:** PHP 8+ (mysqli prepared statements)
- **Database:** MySQL / MariaDB
- **Tích hợp:** PHPMailer (OTP Email), VietQR / Casso Webhook, Groq LLM API (Chatbot)

---

## Hướng dẫn cài đặt & chạy Demo

1. Tải và cài đặt [XAMPP](https://www.apachefriends.org/download.html) (Apache + MySQL + PHP 8+).
2. Clone hoặc tải repository về thư mục `htdocs` của XAMPP:
   - Windows: `C:\xampp\htdocs\Quanly_khachsan` (hoặc `D:\xampp\htdocs\Quanly_khachsan`)
   - macOS: `/Applications/XAMPP/htdocs/Quanly_khachsan`
3. Mở **XAMPP Control Panel**, khởi động **Apache** và **MySQL**.
4. Mở `http://localhost/phpmyadmin`, tạo database tên **`quanlykhachsan`** (`utf8mb4_general_ci`) và import file **`quanlykhachsan.sql`**.
5. Sao chép file `.env.example` thành `.env` ở thư mục gốc dự án và cập nhật thông tin cấu hình của bạn:
   - `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`
   - *(Tuỳ chọn cho gửi OTP Gmail, Chatbot AI, Webhook Casso)*: `MAIL_USER`, `MAIL_PASS`, `GROQ_API_KEY`, `CASSO_SECRET`
6. Truy cập website trên trình duyệt:
   - **Trang khách hàng:** `http://localhost/Quanly_khachsan/index.php`
   - **Trang Admin:** `http://localhost/Quanly_khachsan/admin/index.php`
   - **Cổng Nhân viên:** `http://localhost/Quanly_khachsan/nhanvien/dangnhap.php`

---

## Tài khoản Demo

| Vai trò | Đường dẫn đăng nhập | Tài khoản | Mật khẩu |
| --- | --- | --- | --- |
| Quản trị viên (Admin) | `/admin/index.php` | `nhom2` | `123456` |
| Quản lý | `/nhanvien/dangnhap.php` | `quanly` | `123456` |
| Lễ tân | `/nhanvien/dangnhap.php` | `letan01` | `123456` |
| Bếp trưởng | `/nhanvien/dangnhap.php` | `beptruong` | `123456` |
| Nhân viên dọn phòng / giao món | `/nhanvien/dangnhap.php` | `nhanvien01` | `123456` |

---

## Cấu trúc thư mục

```text
Quanly_khachsan/
├── admin/              # Giao diện & API quản trị viên
├── ajax/               # Các endpoint AJAX cho khách hàng, chatbot, webhook
├── css/                # Stylesheet chung của trang khách hàng
├── images/             # Ảnh phòng, tiện nghi, carousel, avatar, screenshots
├── inc/                # Header, footer, links dùng chung
├── js/                 # Script UI & polling realtime
├── nhanvien/           # Cổng nhân viên (Quản lý, Lễ tân, Bếp trưởng, NV)
├── PHPMailer/          # Thư viện gửi email OTP
├── .env.example        # Mẫu biến môi trường (copy thành .env khi chạy)
├── quanlykhachsan.sql  # Cơ sở dữ liệu mẫu
└── README.md
```

---

## Hình minh hoạ

<details open>
<summary><b>1. Giao diện Khách hàng (Trang chủ, Phòng, Ẩm thực & Chatbot AI)</b></summary>
<br>

**Trang chủ & Thanh đặt phòng nhanh**
![Trang chủ DawnChill](images/screenshots/home.png)

**Danh sách phòng theo tầng**
![Danh sách phòng theo tầng](images/screenshots/home-floors.png)

**Danh sách phòng & Chi tiết phòng**
![Danh sách phòng](images/screenshots/rooms.png)
![Chi tiết phòng](images/screenshots/room-details.png)

**Thực đơn nhà hàng & Trợ lý AI DawnChill**
![Thực đơn ẩm thực](images/screenshots/food.png)
![Trợ lý AI 3 tầng DawnChill](images/screenshots/chatbot.png)

**Giới thiệu & Lời cảm ơn**
![Về chúng tôi](images/screenshots/about.png)

</details>

<details>
<summary><b>2. Cổng Quản trị viên (Admin)</b></summary>
<br>

![Đăng nhập Admin](images/screenshots/admin-login.png)
![Bảng theo dõi Admin](images/screenshots/admin-dashboard.png)
![Quản lý danh sách phòng](images/screenshots/admin-rooms.png)
![Thống kê đặt phòng](images/screenshots/admin-bookings.png)

</details>

<details>
<summary><b>3. Cổng Nhân viên (Quản lý & Lễ tân)</b></summary>
<br>

![Đăng nhập cổng nhân viên](images/screenshots/staff-login.png)
![Dashboard Quản lý](images/screenshots/staff-manager.png)
![Quản lý hóa đơn & nghiệp vụ Lễ tân](images/screenshots/staff-reception.png)

</details>
