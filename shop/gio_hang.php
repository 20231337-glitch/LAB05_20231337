<?php
require_once __DIR__ . "/ham_shop.php";
yeu_cau_dang_nhap();

$san_pham = lay_danh_sach_san_pham();
$map = [];
foreach ($san_pham as $sp) $map[$sp["ma"]] = $sp;

$gio_hang = lay_gio_hang();

/**
 * POST xử lý:
 * - cap_nhat: cập nhật số lượng
 * - xoa: xóa 1 sản phẩm
 * - xoa_tat_ca: xóa toàn bộ giỏ
 */
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    xac_minh_csrf_hoac_tu_choi();

    $hanh_dong = $_POST["hanh_dong"] ?? "";

    if ($hanh_dong === "cap_nhat") {
        $so_luong = $_POST["so_luong"] ?? [];
        foreach ($so_luong as $ma => $sl) {
            $sl = (int)$sl;
            if ($sl <= 0) unset($gio_hang[$ma]);
            else $gio_hang[$ma] = $sl;
        }
        dat_gio_hang($gio_hang);
        thiet_lap_thong_bao("thanh_cong", "Đã cập nhật giỏ hàng!");
        chuyen_huong("gio_hang.php");
    }

    if ($hanh_dong === "xoa") {
        $ma = $_POST["ma"] ?? "";
        unset($gio_hang[$ma]);
        dat_gio_hang($gio_hang);
        thiet_lap_thong_bao("thanh_cong", "Đã xóa sản phẩm khỏi giỏ hàng!");
        chuyen_huong("gio_hang.php");
    }

    if ($hanh_dong === "xoa_tat_ca") {
        dat_gio_hang([]);
        thiet_lap_thong_bao("thanh_cong", "Đã xóa toàn bộ giỏ hàng!");
        chuyen_huong("gio_hang.php");
    }
}

$tong_tien = 0;

$nav = "
  <a class='btn' href='trang_chu.php'>🏠 Trang chủ</a>
  <a class='btn' href='san_pham.php'>🛍️ Sản phẩm</a>
";
tieu_de_trang("Giỏ hàng của bạn", $nav);
?>

<div class="card">
  <div class="card-header">🛒 Giỏ hàng</div>

  <?php if (!$gio_hang): ?>
    <div class="empty-state">
      <div class="empty-icon">🛒</div>
      <p>Giỏ hàng của bạn đang trống.</p>
      <a href="san_pham.php" class="btn btn-primary" style="margin-top: 16px;">🛍️ Bắt đầu mua sắm</a>
    </div>
  <?php else: ?>

    <!-- FORM: CẬP NHẬT SỐ LƯỢNG -->
    <form method="post">
      <?= truong_csrf() ?>
      <input type="hidden" name="hanh_dong" value="cap_nhat">

      <div class="table-container">
        <table>
          <thead>
            <tr>
              <th>ICON</th>
              <th>MÃ</th>
              <th>TÊN</th>
              <th>GIÁ</th>
              <th>SỐ LƯỢNG</th>
              <th>THÀNH TIỀN</th>
              <th>XÓA</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($gio_hang as $ma => $sl): ?>
              <?php
                if (!isset($map[$ma])) continue;
                $sp = $map[$ma];
                $sl = (int)$sl;
                if ($sl < 1) $sl = 1;
                $thanh_tien = $sp["gia"] * $sl;
                $tong_tien += $thanh_tien;
              ?>
              <tr>
                <td style="font-size: 32px;"><?= $sp["icon"] ?></td>
                <td><code><?= h($ma) ?></code></td>
                <td><strong><?= h($sp["ten"]) ?></strong></td>
                <td><?= dinh_dang_tien($sp["gia"]) ?></td>
                <td>
                  <input type="number" value="<?= h($sl) ?>"
                         min="0" max="99" class="form-control"
                         style="width:90px; padding:8px 10px;" readonly>
                </td>
                <td><strong><?= dinh_dang_tien($thanh_tien) ?></strong></td>
                <td>
                  <!-- FORM: XÓA 1 SẢN PHẨM (tách riêng để tránh đè input) -->
                  <form method="post" action="gio_hang.php" style="display:inline;">
                    <?= truong_csrf() ?>
                    <input type="hidden" name="hanh_dong" value="xoa">
                    <input type="hidden" name="ma" value="<?= h($ma) ?>">
                    <button type="submit" class="btn btn-danger" onclick="return xacNhanXoa('Xóa sản phẩm này?');">
                      ✕
                    </button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot>
            <tr style="background: var(--mau-nen); font-weight: 700;">
              <td colspan="5" style="text-align:right;">Tổng cộng:</td>
              <td colspan="2" style="font-size: 18px; color: var(--mau-thanh-cong);">
                <?= dinh_dang_tien($tong_tien) ?>
              </td>
            </tr>
          </tfoot>
        </table>
      </div>

      <div style="display:flex; gap:12px; margin-top:18px; flex-wrap:wrap;">
        <button type="submit" class="btn btn-primary">✓ Cập nhật số lượng</button>
      </div>
    </form>

    <!-- FORM: XÓA TẤT CẢ -->
    <form method="post" action="gio_hang.php" style="margin-top:12px;">
      <?= truong_csrf() ?>
      <input type="hidden" name="hanh_dong" value="xoa_tat_ca">
      <button type="submit" class="btn btn-danger" onclick="return xacNhanXoa('Xóa toàn bộ giỏ hàng?');">
        🗑️ Xóa toàn bộ
      </button>
      <a href="san_pham.php" class="btn">+ Mua thêm</a>
    </form>

    <!-- FORM: THANH TOÁN -->
    <form method="post" action="thanh_toan.php" style="margin-top:12px;">
      <?= truong_csrf() ?>
      <button type="submit" class="btn btn-success">
        ✅ Thanh toán (POST)
      </button>
      <span class="text-muted" style="margin-left:10px;">(Giả lập checkout: lưu đơn + xóa giỏ)</span>
    </form>

  <?php endif; ?>
</div>

<?php chan_trang(); ?>

