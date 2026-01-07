<?php
require_once __DIR__ . "/ham_student.php";
yeu_cau_dang_nhap_sv();

$ma = lay_ma_sinh_vien();
$dd = duong_dan_du_lieu();

$hoc_phan = doc_json($dd["hoc_phan"], []);
$hp_map = [];
foreach ($hoc_phan as $hp) $hp_map[$hp["ma_hp"]] = $hp;

$dk_all = doc_json($dd["dang_ky"], []);
$mine = [];
foreach ($dk_all as $dk) if (($dk["ma_sv"] ?? "") === $ma) $mine[] = $dk;

$nav = menu_dieu_huong();
tieu_de_trang("Học phần đã đăng ký", $nav);
?>
<div class="card">
  <div class="card-header">📝 Học phần đã đăng ký</div>

  <?php if (!$mine): ?>
    <div class="empty-state"><div class="empty-icon">📝</div><p>Chưa đăng ký học phần nào.</p>
      <a class="btn btn-primary" href="hoc_phan.php" style="margin-top:16px;">📚 Đăng ký ngay</a>
    </div>
  <?php else: ?>
    <div class="table-container">
      <table>
        <thead>
          <tr><th>Icon</th><th>Mã HP</th><th>Tên</th><th>Tín chỉ</th><th>Ngày đăng ký</th><th>Hủy</th></tr>
        </thead>
        <tbody>
          <?php foreach ($mine as $dk): ?>
            <?php
              $ma_hp = $dk["ma_hp"];
              $hp = $hp_map[$ma_hp] ?? null;
              $cd = co_diem($ma, $ma_hp);
            ?>
            <tr>
              <td style="font-size:30px;"><?= $hp["icon"] ?? "📖" ?></td>
              <td><code><?= h($ma_hp) ?></code></td>
              <td><?= h($hp["ten_hp"] ?? $ma_hp) ?></td>
              <td><?= h($hp["tin_chi"] ?? "?") ?></td>
              <td class="text-muted"><?= h($dk["ngay_dang_ky"] ?? "") ?></td>
              <td>
                <?php if ($cd): ?>
                  <span class="text-muted">🔒 Có điểm</span>
                <?php else: ?>
                  <form method="post" action="huy_dang_ky_hp.php" style="display:inline;">
                    <?= truong_csrf() ?>
                    <input type="hidden" name="ma_hp" value="<?= h($ma_hp) ?>">
                    <button class="btn btn-danger" type="submit" onclick="return xacNhanXoa('Hủy học phần này?');">✕ Hủy</button>
                  </form>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <p class="text-muted" style="margin-top:12px;">💡 Không thể hủy học phần đã có điểm.</p>
  <?php endif; ?>
</div>
<?php chan_trang(); ?>
