<?php
require_once __DIR__ . "/ham_shop.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo "Phương thức không được phép. Đăng xuất phải dùng POST.";
    exit;
}

xac_minh_csrf_hoac_tu_choi();

$user = lay_thong_tin_nguoi_dung_shop();
$username = $user["ten_dang_nhap"] ?? "unknown";

$token = $_COOKIE["remember_token_shop"] ?? "";
if ($token) {
    xoa_token_shop($token);
}
xoa_cookie_remember_shop();

dang_xuat_shop();
ghi_log_shop("LOGOUT", $username);

thiet_lap_thong_bao("thanh_cong", "Bạn đã đăng xuất thành công!");
chuyen_huong("dang_nhap.php");
?>
