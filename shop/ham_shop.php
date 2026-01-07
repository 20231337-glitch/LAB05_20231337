<?php
require_once __DIR__ . "/../includes/cau_hinh.php";
require_once __DIR__ . "/../includes/thong_bao.php";
require_once __DIR__ . "/../includes/csrf.php";
require_once __DIR__ . "/../includes/giao_dien.php";

/**
 * LAB05 VIP - SHOP
 * Nâng cao:
 * - Remember me bằng remember_token (cookie) + data/tokens.json
 * - Phân quyền role (admin/user)
 * - Log login/logout vào data/log.txt
 */

function duong_dan_tokens_shop() {
    $goc = realpath(__DIR__ . "/../data");
    if ($goc === false) $goc = __DIR__ . "/../data";
    return [
        "tokens" => $goc . "/tokens.json",
        "log"    => $goc . "/log.txt"
    ];
}

function doc_json_an_toan($path, $mac_dinh) {
    if (!file_exists($path)) return $mac_dinh;
    $raw = file_get_contents($path);
    $data = json_decode($raw, true);
    return is_array($data) ? $data : $mac_dinh;
}

function ghi_json_an_toan($path, $data) {
    $dir = dirname($path);
    if (!is_dir($dir)) mkdir($dir, 0777, true);
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    file_put_contents($path, $json);
}

function ghi_log_shop($su_kien, $username) {
    $dd = duong_dan_tokens_shop();
    $time = date("Y-m-d H:i:s");
    $line = "[$time] $su_kien - $username" . PHP_EOL;
    file_put_contents($dd["log"], $line, FILE_APPEND);
}

function lay_danh_sach_nguoi_dung_shop() {
    // Demo users (không dùng CSDL)
    return [
        "admin" => [
            "mat_khau_hash" => password_hash("admin123", PASSWORD_DEFAULT),
            "vai_tro" => "admin",
            "ten" => "Quản trị viên"
        ],
        "user" => [
            "mat_khau_hash" => password_hash("user123", PASSWORD_DEFAULT),
            "vai_tro" => "user",
            "ten" => "Người dùng"
        ],
    ];
}

function kiem_tra_dang_nhap_shop() {
    return !empty($_SESSION["shop_user"]) && is_array($_SESSION["shop_user"]);
}

function yeu_cau_dang_nhap_shop() {
    if (!kiem_tra_dang_nhap_shop()) {
        thiet_lap_thong_bao("canh_bao", "Vui lòng đăng nhập để tiếp tục.");
        chuyen_huong("dang_nhap.php");
    }
}

function lay_thong_tin_nguoi_dung_shop() {
    return $_SESSION["shop_user"] ?? null;
}

function dang_xuat_shop() {
    unset($_SESSION["shop_user"]);
    unset($_SESSION["gio_hang"]);
}

function lay_danh_sach_san_pham_shop() {
    return [
        ["ma" => "SP001", "ten" => "Áo sơ mi nam", "gia" => 220000, "icon" => "👔"],
        ["ma" => "SP002", "ten" => "Quần jean nữ", "gia" => 350000, "icon" => "👖"],
        ["ma" => "SP003", "ten" => "Váy đầm", "gia" => 420000, "icon" => "👗"],
        ["ma" => "SP004", "ten" => "Áo khoác", "gia" => 520000, "icon" => "🧥"],
        ["ma" => "SP005", "ten" => "Giày thể thao", "gia" => 650000, "icon" => "👟"],
    ];
}

function lay_gio_hang_shop() {
    if (!isset($_SESSION["gio_hang"]) || !is_array($_SESSION["gio_hang"])) $_SESSION["gio_hang"] = [];
    return $_SESSION["gio_hang"];
}

function dat_gio_hang_shop($gio_hang) {
    $_SESSION["gio_hang"] = $gio_hang;
}

function dem_so_luong_gio_hang_shop() {
    $gio = lay_gio_hang_shop();
    return array_sum($gio);
}

/**
 * ===== Remember me nâng cao =====
 * Cookie: remember_token_shop
 * File: data/tokens.json
 * tokens.json format: [{ "token": "...", "username": "admin", "expires_at": 1700000000 }]
 */

function tao_token_ngau_nhien() {
    return bin2hex(random_bytes(32));
}

function them_token_shop($username, $token, $expiresAt) {
    $dd = duong_dan_tokens_shop();
    $tokens = doc_json_an_toan($dd["tokens"], []);
    $tokens[] = [
        "token" => $token,
        "username" => $username,
        "expires_at" => (int)$expiresAt
    ];
    ghi_json_an_toan($dd["tokens"], $tokens);
}

function xoa_token_shop($token) {
    if (!$token) return;
    $dd = duong_dan_tokens_shop();
    $tokens = doc_json_an_toan($dd["tokens"], []);
    $tokens_moi = [];
    foreach ($tokens as $t) {
        if (($t["token"] ?? "") === $token) continue;
        $tokens_moi[] = $t;
    }
    ghi_json_an_toan($dd["tokens"], $tokens_moi);
}

function tim_username_tu_token_shop($token) {
    if (!$token) return null;
    $dd = duong_dan_tokens_shop();
    $tokens = doc_json_an_toan($dd["tokens"], []);
    $now = time();
    $tokens_moi = [];
    $username = null;

    foreach ($tokens as $t) {
        $exp = (int)($t["expires_at"] ?? 0);
        if ($exp > $now) $tokens_moi[] = $t; // giữ token chưa hết hạn
        if (($t["token"] ?? "") === $token && $exp > $now) {
            $username = $t["username"] ?? null;
        }
    }

    // dọn token hết hạn
    ghi_json_an_toan($dd["tokens"], $tokens_moi);

    return $username;
}

function dat_cookie_remember_shop($token, $expiresAt) {
    // localhost -> secure = false
    setcookie("remember_token_shop", $token, [
        "expires" => $expiresAt,
        "path" => "/",
        "httponly" => true,
        "samesite" => "Lax",
        "secure" => false
    ]);
}

function xoa_cookie_remember_shop() {
    setcookie("remember_token_shop", "", [
        "expires" => time() - 3600,
        "path" => "/",
        "httponly" => true,
        "samesite" => "Lax",
        "secure" => false
    ]);
}

function tu_dong_dang_nhap_tu_cookie_shop() {
    if (kiem_tra_dang_nhap_shop()) return;

    $token = $_COOKIE["remember_token_shop"] ?? "";
    if (!$token) return;

    $username = tim_username_tu_token_shop($token);
    if (!$username) {
        // token không hợp lệ / hết hạn
        xoa_cookie_remember_shop();
        return;
    }

    $users = lay_danh_sach_nguoi_dung_shop();
    if (!isset($users[$username])) {
        xoa_cookie_remember_shop();
        xoa_token_shop($token);
        return;
    }

    $_SESSION["shop_user"] = [
        "ten_dang_nhap" => $username,
        "vai_tro" => $users[$username]["vai_tro"],
        "ten" => $users[$username]["ten"]
    ];
}

// auto login (nếu có remember_token)
tu_dong_dang_nhap_tu_cookie_shop();

/* === ALIAS_COMPAT_LAB05_VIP ===
   Mục tiêu: tương thích file cũ (gio_hang.php, san_pham.php, trang_chu.php bản cũ...)
   Nếu file cũ gọi hàm không có hậu tố _shop, ta map về hàm mới.
*/

function kiem_tra_dang_nhap() { return kiem_tra_dang_nhap_shop(); }
function yeu_cau_dang_nhap() { return yeu_cau_dang_nhap_shop(); }
function lay_thong_tin_nguoi_dung() { return lay_thong_tin_nguoi_dung_shop(); }

function lay_danh_sach_san_pham() { return lay_danh_sach_san_pham_shop(); }

function lay_gio_hang() { return lay_gio_hang_shop(); }
function dat_gio_hang($gio_hang) { return dat_gio_hang_shop($gio_hang); }
function dem_so_luong_gio_hang() { return dem_so_luong_gio_hang_shop(); }

function dang_xuat() { return dang_xuat_shop(); }

?>
