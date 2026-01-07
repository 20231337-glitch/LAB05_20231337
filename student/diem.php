<?php
require_once __DIR__ . "/ham_student.php";
yeu_cau_dang_nhap_sv();

$ma = lay_ma_sinh_vien();
$dd = duong_dan_du_lieu();

$hoc_phan = doc_json($dd["hoc_phan"], []);
$hp_map = [];
foreach ($hoc_phan as $hp) $hp_map[$hp["ma_hp"]] = $hp;

$diem = doc_json($dd["diem"], []);
$mine = [];
foreach ($diem as $d) if (($d["ma_sv"] ?? "") === $ma) $mine[] = $d;

$nav = menu_dieu_huong();
tieu_de_trang("Bảng điểm", $nav);
?>
<div class="card">
  <div class="card-header">📊 Bảng điểm</div>

  <?php if (!$mine): ?>
    <div class="empty-state"><div class="empty-icon">📊</div><p>Chưa có dữ liệu điểm.</p></div>
  <?php else: ?>
    <div class="table-container">
      <table>
        <thead>
          <tr><th>Mã HP</th><th>Tên học phần</th><th>Tín chỉ</th><th>Điểm</th></tr>
        </thead>
        <tbody>
          <?php foreach ($mine as $d): ?>
            <?php $hp = $hp_map[$d["ma_hp"]] ?? null; ?>
            <tr>
              <td><code><?= h($d["ma_hp"]) ?></code></td>
              <td><?= h($hp["ten_hp"] ?? $d["ma_hp"]) ?></td>
              <td><?= h($hp["tin_chi"] ?? "?") ?></td>
              <td>
                <?php if ($d["diem"] === null): ?>
                  <span class="badge badge-warning">Chưa có</span>
                <?php else: ?>
                  <b><?= h($d["diem"]) ?></b>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <p class="text-muted" style="margin-top:12px;">💡 Học phần đã có điểm sẽ không được hủy đăng ký.</p>
  <?php endif; ?>
</div>
<?php chan_trang(); ?>
