<?php
require_once __DIR__ . "/ham_shop.php";

if (kiem_tra_dang_nhap_shop()) {
    chuyen_huong("trang_chu.php");
}

$ten_dang_nhap = "";
$loi = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    xac_minh_csrf_hoac_tu_choi();

    $ten_dang_nhap = trim($_POST["ten_dang_nhap"] ?? "");
    $mat_khau = (string)($_POST["mat_khau"] ?? "");
    $remember = isset($_POST["remember_me"]);

    $users = lay_danh_sach_nguoi_dung_shop();

    if (!$ten_dang_nhap || !$mat_khau) {
        $loi = "Vui lòng nhập đủ tên đăng nhập và mật khẩu.";
    } elseif (!isset($users[$ten_dang_nhap])) {
        $loi = "Tên đăng nhập hoặc mật khẩu không đúng.";
    } else {
        $hash = $users[$ten_dang_nhap]["mat_khau_hash"];
        if (!password_verify($mat_khau, $hash)) {
            $loi = "Tên đăng nhập hoặc mật khẩu không đúng.";
        } else {
            // set session
            $_SESSION["shop_user"] = [
                "ten_dang_nhap" => $ten_dang_nhap,
                "vai_tro" => $users[$ten_dang_nhap]["vai_tro"],
                "ten" => $users[$ten_dang_nhap]["ten"]
            ];

            // remember token nâng cao
            if ($remember) {
                $token = tao_token_ngau_nhien();
                $expiresAt = time() + 7*24*3600; // 7 ngày
                them_token_shop($ten_dang_nhap, $token, $expiresAt);
                dat_cookie_remember_shop($token, $expiresAt);
            } else {
                // nếu user bỏ chọn, xóa cookie (nếu có)
                $old = $_COOKIE["remember_token_shop"] ?? "";
                if ($old) xoa_token_shop($old);
                xoa_cookie_remember_shop();
            }

            ghi_log_shop("LOGIN", $ten_dang_nhap);

            thiet_lap_thong_bao("thanh_cong", "Đăng nhập thành công! Xin chào " . $users[$ten_dang_nhap]["ten"]);
            chuyen_huong("trang_chu.php");
        }
    }
}

$nav = "<a class='btn' href='../index.php'>← Trang chủ</a>";
tieu_de_trang("Đăng nhập Cửa hàng", $nav);
?>

<div class="card" style="max-width:520px; margin: 0 auto;">
  <div class="card-header">🔐 Đăng nhập hệ thống</div>

  <form method="post">
    <?= truong_csrf() ?>

    <div class="form-group">
      <label class="form-label">Tên đăng nhập</label>
      <input type="text" name="ten_dang_nhap" value="<?= h($ten_dang_nhap) ?>"
             class="form-control" required autofocus placeholder="admin hoặc user">
    </div>

    <div class="form-group">
      <label class="form-label">Mật khẩu</label>
      <input type="password" name="mat_khau" class="form-control" required placeholder="mat khau">
    </div>

    <div class="form-check">
      <input type="checkbox" name="remember_me" id="rememberMe">
      <label for="rememberMe">Remember me (token + tokens.json, 7 ngày)</label>
    </div>

    <?php if ($loi): ?>
      <div class="flash-message flash-error" style="margin-top: 16px;">
        <span class="flash-icon">✕</span>
        <span><?= h($loi) ?></span>
      </div>
    <?php endif; ?>

    <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 20px;">
      Đăng nhập
    </button>
  </form>

  <div style="margin-top: 24px; padding-top: 20px; border-top: 1px solid var(--mau-vien);">
    <p class="text-muted" style="margin-bottom: 12px;">Tài khoản demo:</p>
    <div style="display: grid; gap: 8px;">
      <code>admin / admin123</code> - Admin (thấy Admin Panel)
      <code>user / user123</code> - User thường
    </div>
  </div>
</div>

<?php chan_trang(); ?>
