<?php
require_once __DIR__ . "/ham_student.php";
yeu_cau_dang_nhap_sv();

$ma = lay_ma_sinh_vien();
$sv = lay_thong_tin_sinh_vien($ma);

$dd = duong_dan_du_lieu();
$diem = doc_json($dd["diem"], []);
$dang_ky = doc_json($dd["dang_ky"], []);

$tong_dk = 0; $tong_co_diem = 0;
foreach ($dang_ky as $dk) if (($dk["ma_sv"] ?? "") === $ma) $tong_dk++;
foreach ($diem as $d) if (($d["ma_sv"] ?? "") === $ma && $d["diem"] !== null) $tong_co_diem++;

$nav = menu_dieu_huong() . "
  <form method='post' action='dang_xuat.php' style='display:inline-block;margin-left:8px;'>
    " . truong_csrf() . "
    <button class='btn btn-danger' type='submit'>Đăng xuất (POST)</button>
  </form>
";
tieu_de_trang("Student Portal", $nav);
?>
<div class="card">
  <div class="card-header">👋 Xin chào, <?= h($sv["ho_ten"] ?? $ma) ?>!</div>
  <p>Mã SV: <b><?= h($ma) ?></b></p>
  <p>Học phần đã đăng ký: <b><?= $tong_dk ?></b></p>
  <p>Học phần có điểm: <b><?= $tong_co_diem ?></b></p>

  <div style="margin-top:16px;display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:10px;">
    <a class="btn" href="ho_so.php">👤 Hồ sơ</a>
    <a class="btn" href="diem.php">📊 Điểm</a>
    <a class="btn btn-primary" href="hoc_phan.php">📚 Đăng ký học phần</a>
    <a class="btn" href="dang_ky.php">📝 Đã đăng ký</a>
  </div>
</div>
<?php chan_trang(); ?>
