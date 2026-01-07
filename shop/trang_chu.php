<?php
require_once __DIR__ . "/ham_shop.php";
yeu_cau_dang_nhap_shop();

$user = lay_thong_tin_nguoi_dung_shop();
$ten = $user["ten"] ?? ($user["ten_dang_nhap"] ?? "Bạn");
$role = $user["vai_tro"] ?? "user";

$so_luong_gio = dem_so_luong_gio_hang_shop();

$adminLink = "";
if ($role === "admin") {
    $adminLink = "<a class='btn' href='admin_panel.php'>🛡️ Admin Panel</a>";
}

$nav = "
  <a class='btn' href='san_pham.php'>🛍️ Sản phẩm</a>
  <a class='btn' href='gio_hang.php'>🛒 Giỏ hàng ($so_luong_gio)</a>
  $adminLink
  <form method='post' action='dang_xuat.php' style='display:inline-block; margin-left:8px;'>
    " . truong_csrf() . "
    <button type='submit' class='btn btn-danger'>Đăng xuất (POST)</button>
  </form>
";
tieu_de_trang("Trang chủ Cửa hàng", $nav);
?>

<div class="card">
  <div class="card-header">👋 Xin chào, <?= h($ten) ?>!</div>

  <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:16px; margin-top: 16px;">
    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color:white; padding:22px; border-radius:12px;">
      <div style="opacity:.9; font-size:14px;">Vai trò</div>
      <div style="margin-top:8px; font-size:22px; font-weight:700;">
        <?= $role === "admin" ? "🔑 Quản trị viên" : "👤 Người dùng" ?>
      </div>
    </div>

    <div style="background: linear-gradient(135deg, #34d399 0%, #10b981 100%); color:white; padding:22px; border-radius:12px;">
      <div style="opacity:.9; font-size:14px;">Giỏ hàng</div>
      <div style="margin-top:8px; font-size:22px; font-weight:700;">
        🛒 <?= (int)$so_luong_gio ?> sản phẩm
      </div>
    </div>
  </div>

  <div style="margin-top: 26px;">
    <h3 style="margin-bottom: 12px;">🚀 Truy cập nhanh</h3>
    <div style="display:grid; gap:10px; max-width:420px;">
      <a href="san_pham.php" class="btn btn-primary" style="text-align:center;">🛍️ Xem sản phẩm</a>
      <a href="gio_hang.php" class="btn" style="text-align:center;">🛒 Xem giỏ hàng</a>
      <?php if ($role === "admin"): ?>
        <a href="admin_panel.php" class="btn" style="text-align:center;">🛡️ Admin Panel</a>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php chan_trang(); ?>
