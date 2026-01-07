<?php
require_once __DIR__ . "/cau_hinh.php";

function tao_ma_csrf() {
  if (empty($_SESSION["_ma_csrf"])) {
    $_SESSION["_ma_csrf"] = bin2hex(random_bytes(32));
  }
  return $_SESSION["_ma_csrf"];
}
function truong_csrf() {
  $ma = h(tao_ma_csrf());
  return "<input type='hidden' name='_ma_csrf' value='$ma'>";
}
function xac_minh_csrf_hoac_tu_choi() {
  $ma_gui = $_POST["_ma_csrf"] ?? "";
  $ma_phien = $_SESSION["_ma_csrf"] ?? "";
  if (!$ma_gui || !$ma_phien || !hash_equals($ma_phien, $ma_gui)) {
    http_response_code(403);
    echo "<!DOCTYPE html><html><head><meta charset='utf-8'><title>403</title>";
    echo "<link rel='stylesheet' href='../assets/css/style.css'></head><body><div class='container'>";
    echo "<div class='card text-center'><h2 style='color: var(--mau-loi);'>🚫 403 - CSRF không hợp lệ</h2>";
    echo "<p>Vui lòng tải lại trang và thử lại.</p>";
    echo "<a href='javascript:history.back()' class='btn btn-primary'>← Quay lại</a>";
    echo "</div></div></body></html>";
    exit;
  }
}
?>
