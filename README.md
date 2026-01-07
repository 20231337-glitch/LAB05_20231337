# LAB05 - VIP

**Môn:** IT3220 - Lập trình Web với PHP  
**Tác giả:** Trịnh Hoàng Thành  
**Root:** `C:\xampp\htdocs\lab05_vip`

## Chạy
- Mở XAMPP → Start Apache
- Truy cập: `http://localhost/lab05_vip/`

## Bài 1 (Shop)
- URL: `http://localhost/lab05_vip/shop/dang_nhap.php`
- Tài khoản:
  - `admin / admin123`
  - `user / user123`
- Có: Session, Cookie remember, CSRF, Logout POST, Cart session.

## Bài 2 (Student Portal - JSON)
- URL: `http://localhost/lab05_vip/student/dang_nhap.php`
- Tài khoản:
  - `20231337 / 123456`
  - `20230001 / 123456`
  - `20230002 / 123456`
- Có: JSON storage, đăng ký/hủy học phần, không hủy nếu có điểm.

## Ảnh minh chứng nên chụp
- Shop: login → sản phẩm → giỏ hàng → logout (POST)
- Student: login → học phần → đăng ký → đã đăng ký → hủy (môn chưa có điểm) → thử hủy môn có điểm (bị khóa)
