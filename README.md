# Bài tập thực hành Laravel Framework

Đây là Source Code bài tập thực hành Laravel cơ bản (Routing, Blade View, Controller, Session) theo yêu cầu đề bài (Deadline 22/1/2026).

## 🚀 Tính năng đã hoàn thành

Dự án đã đáp ứng đầy đủ các yêu cầu trong đề bài:

1.  **Trang chủ (`/`)**: Giao diện Welcome.
2.  **Quản lý sản phẩm (`/product`)**:
    * Hiển thị danh sách sản phẩm mẫu (Fix cứng HTML).
    * Hiển thị sản phẩm thêm mới (Sử dụng **Session** để lưu tạm).
    * Nút "Thêm mới" dẫn đến Form nhập liệu.
3.  **Thêm sản phẩm (`/product/add`)**: Form nhập tên sản phẩm, xử lý POST request.
4.  **Chi tiết sản phẩm (`/product/{id}`)**:
    * Nhận tham số ID kiểu chuỗi.
    * Giá trị mặc định là `123`.
5.  **Thông tin sinh viên (`/sinhvien`)**:
    * Hiển thị thông tin người làm bài.
    * Tham số tùy chọn trên URL.
6.  **Bàn cờ vua (`/banco/{n}`)**:
    * Sử dụng vòng lặp Blade lồng nhau.
    * Logic tô màu ô trắng/đen dựa trên tọa độ chẵn lẻ.
    * Responsive theo kích thước `n`.
7.  **Xử lý lỗi**: Trang 404 tùy chỉnh (`error.404`) khi nhập sai Route.
8.  **Giao diện**:
    * Sử dụng Blade Layout (Master Layout) để đồng bộ giao diện.
    * CSS tùy chỉnh (Clean & Modern UI).

---

## 🛠️ Yêu cầu hệ thống

* PHP >= 8.1
* Composer

---

## ⚙️ Hướng dẫn cài đặt & Chạy dự án

Vì file `.env` không được đẩy lên GitHub (theo nguyên tắc bảo mật), thầy/cô vui lòng thực hiện lần lượt các bước sau trong Terminal (CMD/Git Bash) để chạy dự án:

### Bước 1: Clone dự án và cài đặt thư viện
Tải source code và cài đặt các gói phụ thuộc (Vendor):

```bash
git clone [https://github.com/LINK-CUA-BAN/phplaravel.git](https://github.com/LINK-CUA-BAN/phplaravel.git)
cd phplaravel
composer install
Bước 2: Cấu hình môi trường (Quan trọng)
Tạo file .env từ file mẫu và sinh khóa bảo mật (Application Key):
cp .env.example .env
php artisan key:generate
Bước 3: Khởi chạy Server
php artisan serve

