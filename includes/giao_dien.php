<?php
require_once __DIR__ . "/cau_hinh.php";
require_once __DIR__ . "/thong_bao.php";

function tieu_de_trang($tieu_de, $dieu_huong = "") {
  echo "<!DOCTYPE html><html lang='vi'><head><meta charset='utf-8'>";
  echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
  echo "<title>" . h($tieu_de) . " - LAB05</title>";
  echo "<link rel='stylesheet' href='../assets/css/style.css'>";
  echo "</head><body><div class='container'>";
  echo "<div class='header'><div class='header-top'>";
  echo "<h1 class='header-title'>📚 " . h($tieu_de) . "</h1>";
  if ($dieu_huong) echo "<div class='nav'>$dieu_huong</div>";
  echo "</div></div>";
  hien_thi_thong_bao();
}

function chan_trang() {
  $nam = date("Y");
  echo "<div class='footer'>© $nam LAB05 VIP - Trịnh Hoàng Thành | IT3220</div>";
  echo "</div><script src='../assets/js/main.js'></script></body></html>";
}

function dinh_dang_tien($so_tien) {
  return number_format((float)$so_tien, 0, ",", ".") . " đ";
}
?>
