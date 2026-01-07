<?php
require_once __DIR__ . "/ham_student.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") { http_response_code(405); echo "Đăng xuất phải dùng POST."; exit; }
xac_minh_csrf_hoac_tu_choi();

unset($_SESSION["ma_sinh_vien"]);
setcookie("ghi_nho_sv", "", time()-3600, "/");

thiet_lap_thong_bao("thanh_cong","Bạn đã đăng xuất thành công!");
chuyen_huong("dang_nhap.php");
?>
