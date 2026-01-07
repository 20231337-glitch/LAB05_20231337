<?php
require_once __DIR__ . "/ham_student.php";
yeu_cau_dang_nhap_sv();

$ma = lay_ma_sinh_vien();
$sv = lay_thong_tin_sinh_vien($ma);

$nav = menu_dieu_huong();
tieu_de_trang("Hồ sơ sinh viên", $nav);
?>
<div class="card" style="max-width:720px;margin:0 auto;">
  <div class="card-header">👤 Thông tin cá nhân</div>
  <div class="table-container">
    <table>
      <tbody>
        <tr><th style="width:200px;">Mã SV</th><td><b><?= h($sv["ma_sv"] ?? $ma) ?></b></td></tr>
        <tr><th>Họ tên</th><td><?= h($sv["ho_ten"] ?? "") ?></td></tr>
        <tr><th>Lớp</th><td><span class="badge badge-info"><?= h($sv["lop"] ?? "") ?></span></td></tr>
        <tr><th>Email</th><td><a href="mailto:<?= h($sv["email"] ?? "") ?>"><?= h($sv["email"] ?? "") ?></a></td></tr>
      </tbody>
    </table>
  </div>
</div>
<?php chan_trang(); ?>
