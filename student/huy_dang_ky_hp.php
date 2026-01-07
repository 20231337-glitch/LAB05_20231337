<?php
require_once __DIR__ . "/ham_student.php";
yeu_cau_dang_nhap_sv();

if ($_SERVER["REQUEST_METHOD"] !== "POST") { http_response_code(405); echo "Method not allowed"; exit; }
xac_minh_csrf_hoac_tu_choi();

$ma = lay_ma_sinh_vien();
$ma_hp = trim($_POST["ma_hp"] ?? "");
if (!$ma_hp) { thiet_lap_thong_bao("loi","Thiếu mã học phần."); chuyen_huong("dang_ky.php"); }

if (co_diem($ma, $ma_hp)) { thiet_lap_thong_bao("loi","Không thể hủy vì đã có điểm."); chuyen_huong("dang_ky.php"); }

$dd = duong_dan_du_lieu();
$dk = doc_json($dd["dang_ky"], []);
$dk_moi = [];
$da_xoa = false;

foreach ($dk as $d) {
  if (($d["ma_sv"] ?? "") === $ma && ($d["ma_hp"] ?? "") === $ma_hp) { $da_xoa = true; continue; }
  $dk_moi[] = $d;
}
ghi_json($dd["dang_ky"], $dk_moi);

thiet_lap_thong_bao($da_xoa ? "thanh_cong" : "canh_bao", $da_xoa ? "Đã hủy đăng ký!" : "Bạn chưa đăng ký học phần này.");
chuyen_huong("dang_ky.php");
?>
