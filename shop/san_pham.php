<?php
require_once __DIR__ . "/ham_shop.php";
yeu_cau_dang_nhap();

$san_pham = lay_danh_sach_san_pham();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  xac_minh_csrf_hoac_tu_choi();

  $ma = $_POST["ma"] ?? "";
  $so_luong = (int)($_POST["so_luong"] ?? 1);
  if ($so_luong < 1) $so_luong = 1;

  $ton_tai = false;
  foreach ($san_pham as $sp) { if ($sp["ma"] === $ma) { $ton_tai = true; break; } }
  if (!$ton_tai) {
    thiet_lap_thong_bao("loi", "Sản phẩm không tồn tại.");
    chuyen_huong("san_pham.php");
  }

  $gio = lay_gio_hang();
  $gio[$ma] = ($gio[$ma] ?? 0) + $so_luong;
  dat_gio_hang($gio);

  thiet_lap_thong_bao("thanh_cong", "Đã thêm sản phẩm vào giỏ hàng!");
  chuyen_huong("gio_hang.php");
}

$so_luong_gio = dem_so_luong_gio_hang();
$nav = "
  <a class='btn' href='trang_chu.php'>🏠 Trang chủ</a>
  <a class='btn' href='gio_hang.php'>🛒 Giỏ hàng ($so_luong_gio)</a>
";
tieu_de_trang("Danh sách sản phẩm", $nav);
?>
<div class="card">
  <div class="card-header">🛍️ Sản phẩm</div>
  <div class="table-container">
    <table>
      <thead>
        <tr><th>Icon</th><th>Mã</th><th>Tên</th><th>Giá</th><th style="width:220px;">Thêm</th></tr>
      </thead>
      <tbody>
        <?php foreach ($san_pham as $sp): ?>
          <tr>
            <td style="font-size:30px;"><?= $sp["icon"] ?></td>
            <td><code><?= h($sp["ma"]) ?></code></td>
            <td><b><?= h($sp["ten"]) ?></b></td>
            <td><span class="badge badge-success"><?= dinh_dang_tien($sp["gia"]) ?></span></td>
            <td>
              <form method="post" style="display:flex;gap:8px;align-items:center;">
                <?= truong_csrf() ?>
                <input type="hidden" name="ma" value="<?= h($sp["ma"]) ?>">
                <input type="number" name="so_luong" value="1" min="1" max="99" class="form-control" style="width:90px;padding:8px;">
                <button class="btn btn-primary" type="submit">+ Thêm</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php chan_trang(); ?>
