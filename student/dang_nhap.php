<?php
require_once __DIR__ . "/ham_student.php";
khoi_tao_du_lieu_mau();

if (kiem_tra_dang_nhap_sv()) chuyen_huong("trang_chu.php");

$ma_ghi_nho = $_COOKIE["ghi_nho_sv"] ?? "";
$ma_sv = $ma_ghi_nho;
$loi = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  xac_minh_csrf_hoac_tu_choi();

  $ma_sv = trim($_POST["ma_sv"] ?? "");
  $mat_khau = (string)($_POST["mat_khau"] ?? "");
  $ghi_nho = isset($_POST["ghi_nho"]);

  if (!$ma_sv || !$mat_khau) {
    $loi = "Vui lòng nhập đủ mã sinh viên và mật khẩu.";
  } else {
    $dd = duong_dan_du_lieu();
    $xt = doc_json($dd["xac_thuc"], []);
    $found = null;
    foreach ($xt as $x) if (($x["ma_sv"] ?? "") === $ma_sv) { $found = $x; break; }

    if (!$found || !password_verify($mat_khau, $found["mat_khau_hash"])) {
      $loi = "Mã sinh viên hoặc mật khẩu không đúng.";
    } else {
      $_SESSION["ma_sinh_vien"] = $ma_sv;

      if ($ghi_nho) setcookie("ghi_nho_sv", $ma_sv, time()+7*24*3600, "/");
      else setcookie("ghi_nho_sv", "", time()-3600, "/");

      $sv = lay_thong_tin_sinh_vien($ma_sv);
      thiet_lap_thong_bao("thanh_cong", "Đăng nhập thành công! Chào mừng " . ($sv["ho_ten"] ?? $ma_sv));
      chuyen_huong("trang_chu.php");
    }
  }
}

$nav = "<a class='btn' href='../index.php'>← Trang chủ</a>";
tieu_de_trang("Đăng nhập Student Portal", $nav);
?>
<div class="card" style="max-width:560px;margin:0 auto;">
  <div class="card-header">🎓 Student Portal</div>

  <form method="post">
    <?= truong_csrf() ?>

    <div class="form-group">
      <label class="form-label">Mã sinh viên</label>
      <input name="ma_sv" class="form-control" value="<?= h($ma_sv) ?>" required autofocus>
    </div>

    <div class="form-group">
      <label class="form-label">Mật khẩu</label>
      <input type="password" name="mat_khau" class="form-control" required>
    </div>

    <div class="form-check">
      <input type="checkbox" name="ghi_nho" id="ghiNho" <?= $ma_ghi_nho ? "checked" : "" ?>>
      <label for="ghiNho">Ghi nhớ mã sinh viên (7 ngày)</label>
    </div>

    <?php if ($loi): ?>
      <div class="flash-message flash-error"><span class="flash-icon">✕</span><span><?= h($loi) ?></span></div>
    <?php endif; ?>

    <button class="btn btn-primary" style="width:100%;margin-top:10px;">Đăng nhập</button>
  </form>

  <div style="margin-top:18px;padding-top:14px;border-top:1px solid var(--mau-vien);">
    <p class="text-muted">Tài khoản demo:</p>
    <div style="display:grid;gap:8px;margin-top:8px;">
      <code>20231337 / 123456</code>
      <code>20230001 / 123456</code>
      <code>20230002 / 123456</code>
    </div>
  </div>
</div>
<?php chan_trang(); ?>
