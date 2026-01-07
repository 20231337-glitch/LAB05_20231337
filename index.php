<?php require_once __DIR__ . "/includes/cau_hinh.php"; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>LAB05 - Trang chủ VIP</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    .hero{background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);color:#fff;padding:60px 20px;border-radius:16px;text-align:center;margin-bottom:40px;box-shadow:var(--bong-lon)}
    .hero h1{font-size:42px;margin-bottom:16px}
    .features{display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:24px}
    .feature-card{background:#fff;padding:32px;border-radius:16px;box-shadow:var(--bong);transition:.3s}
    .feature-card:hover{transform:translateY(-8px);box-shadow:var(--bong-lon)}
    .feature-icon{font-size:48px;margin-bottom:16px}
    .feature-title{font-size:24px;font-weight:700;margin-bottom:12px;color:var(--mau-chinh)}
    .feature-btn{width:100%;text-align:center;padding:12px;background:var(--mau-chinh);color:#fff;text-decoration:none;border-radius:8px;font-weight:600;display:inline-block;margin-top:16px}
    .feature-btn:hover{background:var(--mau-phu);text-decoration:none}
  </style>
</head>
<body>
  <div class="container">
    <div class="hero">
      <h1>🚀 LAB05 - Phiên bản VIP</h1>
      <p style="font-size:18px;">Session • Cookie • CSRF • JSON Portal</p>
      <p style="margin-top:12px;opacity:.9;">IT3220 - PHP</p>
    </div>

    <div class="features">
      <div class="feature-card">
        <div class="feature-icon">🛒</div>
        <h2 class="feature-title">Bài 1: Cửa hàng</h2>
        <p class="text-muted">Login + Remember Cookie + Cart(Session) + Logout POST + CSRF</p>
        <div style="background:#f8fafc;padding:12px;border-radius:8px;margin:16px 0;">
          <p style="font-size:13px;margin:4px 0;"><code>admin / admin123</code></p>
          <p style="font-size:13px;margin:4px 0;"><code>user / user123</code></p>
        </div>
        <a href="shop/dang_nhap.php" class="feature-btn">Vào cửa hàng →</a>
      </div>

      <div class="feature-card">
        <div class="feature-icon">🎓</div>
        <h2 class="feature-title">Bài 2: Student Portal</h2>
        <p class="text-muted">JSON storage + đăng ký/hủy học phần + không hủy nếu có điểm</p>
        <div style="background:#f8fafc;padding:12px;border-radius:8px;margin:16px 0;">
          <p style="font-size:13px;margin:4px 0;"><code>20231337 / 123456</code></p>
          <p style="font-size:13px;margin:4px 0;"><code>20230001 / 123456</code></p>
          <p style="font-size:13px;margin:4px 0;"><code>20230002 / 123456</code></p>
        </div>
        <a href="student/dang_nhap.php" class="feature-btn">Vào portal →</a>
      </div>
    </div>

    <div class="footer">© <?= date('Y') ?> LAB05 VIP - Trịnh Hoàng Thành</div>
  </div>
</body>
</html>
