<?php
require_once __DIR__ . "/ham_shop.php";
require_once __DIR__ . "/../includes/json_luu_tru.php";

yeu_cau_dang_nhap();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo "Phương thức không được phép. Thanh toán phải dùng POST.";
    exit;
}

xac_minh_csrf_hoac_tu_choi();

$gio = lay_gio_hang();
if (!$gio) {
    thiet_lap_thong_bao("canh_bao", "Giỏ hàng đang trống, không thể thanh toán.");
    chuyen_huong("gio_hang.php");
}

$user = lay_thong_tin_nguoi_dung();
$ten_dn = $user["ten_dang_nhap"] ?? "user";
$ten = $user["ten"] ?? "Người dùng";

$ds = lay_danh_sach_san_pham();
$map = [];
foreach ($ds as $sp) $map[$sp["ma"]] = $sp;

$tong = 0;
$items = [];

foreach ($gio as $ma => $sl) {
    if (!isset($map[$ma])) continue;
    $sl = (int)$sl;
    if ($sl < 1) continue;

    $sp = $map[$ma];
    $thanh_tien = $sp["gia"] * $sl;
    $tong += $thanh_tien;

    $items[] = [
        "ma" => $ma,
        "ten" => $sp["ten"],
        "gia" => $sp["gia"],
        "so_luong" => $sl,
        "thanh_tien" => $thanh_tien
    ];
}

if (!$items) {
    thiet_lap_thong_bao("canh_bao", "Giỏ hàng không hợp lệ (sản phẩm không tồn tại).");
    dat_gio_hang([]);
    chuyen_huong("gio_hang.php");
}

/** Lưu đơn hàng vào JSON */
$path = realpath(__DIR__ . "/../data");
if ($path === false) $path = __DIR__ . "/../data";
$file = $path . "/don_hang_shop.json";

$don_hang = doc_json($file, []);
$ma_don = "DH" . date("YmdHis") . "-" . substr(bin2hex(random_bytes(3)), 0, 6);

$don_hang[] = [
    "ma_don" => $ma_don,
    "ten_dang_nhap" => $ten_dn,
    "ten_hien_thi" => $ten,
    "thoi_gian" => date("d/m/Y H:i:s"),
    "tong_tien" => $tong,
    "items" => $items
];

ghi_json($file, $don_hang);

/** Xóa giỏ hàng sau thanh toán */
dat_gio_hang([]);

thiet_lap_thong_bao("thanh_cong", "✅ Thanh toán thành công! Mã đơn: $ma_don. Tổng: " . dinh_dang_tien($tong));
chuyen_huong("trang_chu.php");
?>
