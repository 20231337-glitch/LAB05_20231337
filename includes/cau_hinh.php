<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
date_default_timezone_set("Asia/Ho_Chi_Minh");

// Session timeout (1 giờ)
define('PHIEN_HET_HAN', 3600);

function h($chuoi) {
  return htmlspecialchars((string)$chuoi, ENT_QUOTES, "UTF-8");
}
function chuyen_huong($url) {
  header("Location: " . $url);
  exit;
}
function kiem_tra_session_het_han() {
  if (isset($_SESSION['thoi_gian_hoat_dong'])) {
    $idle = time() - $_SESSION['thoi_gian_hoat_dong'];
    if ($idle > PHIEN_HET_HAN) {
      session_unset();
      session_destroy();
      return true;
    }
  }
  $_SESSION['thoi_gian_hoat_dong'] = time();
  return false;
}
?>
