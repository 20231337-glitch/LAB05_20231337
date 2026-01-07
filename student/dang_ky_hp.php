<?php
require_once __DIR__ . "/ham_student.php";
yeu_cau_dang_nhap_sv();

if ($_SERVER["REQUEST_METHOD"] !== "POST") { http_response_code(405); echo "Method not allowed"; exit; }
xac_minh_csrf_hoac_tu_choi();

$ma = lay_ma_sinh_vien();
$ma_hp = trim($_POST["ma_hp"] ?? "");
if (!$ma_hp) { thiet_lap_thong_bao("loi","Thiếu mã học phần."); chuyen_huong("hoc_phan.php"); }

$dd = duong_dan_du_lieu();
$hoc_phan = doc_json($dd["hoc_phan"], []);
$hop_le = false;
foreach ($hoc_phan as $hp) if (($hp["ma_hp"] ?? "") === $ma_hp) { $hop_le = true; break; }
if (!$hop_le) { thiet_lap_thong_bao("loi","Học phần không tồn tại."); chuyen_huong("hoc_phan.php"); }

if (da_dang_ky($ma, $ma_hp)) { thiet_lap_thong_bao("canh_bao","Bạn đã đăng ký học phần này rồi."); chuyen_huong("hoc_phan.php"); }

$dk = doc_json($dd["dang_ky"], []);
$dk[] = ["ma_sv"=>$ma,"ma_hp"=>$ma_hp,"ngay_dang_ky"=>date("d/m/Y H:i")];
ghi_json($dd["dang_ky"], $dk);

thiet_lap_thong_bao("thanh_cong","Đăng ký học phần thành công!");
chuyen_huong("dang_ky.php");
?>
