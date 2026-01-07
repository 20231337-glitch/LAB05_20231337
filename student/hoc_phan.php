<?php
require_once __DIR__ . "/ham_student.php";
yeu_cau_dang_nhap_sv();

$ma = lay_ma_sinh_vien();
$dd = duong_dan_du_lieu();
$hoc_phan = doc_json($dd["hoc_phan"], []);

$nav = menu_dieu_huong();
tieu_de_trang("Danh mục học phần", $nav);
?>
<div class="card">
  <div class="card-header">📚 Danh mục học phần</div>
  <div class="table-container">
    <table>
      <thead>
        <tr><th>Icon</th><th>Mã HP</th><th>Tên</th><th>Tín chỉ</th><th>Trạng thái</th><th>Đăng ký</th></tr>
      </thead>
      <tbody>
        <?php foreach ($hoc_phan as $hp): ?>
          <?php $ma_hp=$hp["ma_hp"]; $dk=da_dang_ky($ma,$ma_hp); $cd=co_diem($ma,$ma_hp); ?>
          <tr>
            <td style="font-size:30px;"><?= $hp["icon"] ?? "📖" ?></td>
            <td><code><?= h($ma_hp) ?></code></td>
            <td><b><?= h($hp["ten_hp"]) ?></b></td>
            <td><?= h($hp["tin_chi"]) ?></td>
            <td>
              <?php if ($dk): ?>
                <span class="badge badge-success">✓ Đã đăng ký</span>
                <?php if ($cd): ?><span class="badge badge-info">Có điểm</span><?php endif; ?>
              <?php else: ?>
                <span class="badge">Chưa đăng ký</span>
              <?php endif; ?>
            </td>
            <td>
              <?php if (!$dk): ?>
                <form method="post" action="dang_ky_hp.php" style="display:inline;">
                  <?= truong_csrf() ?>
                  <input type="hidden" name="ma_hp" value="<?= h($ma_hp) ?>">
                  <button class="btn btn-primary" type="submit">+ Đăng ký</button>
                </form>
              <?php else: ?>
                <span class="text-muted">—</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php chan_trang(); ?>
