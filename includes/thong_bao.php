<?php
require_once __DIR__ . "/cau_hinh.php";

function thiet_lap_thong_bao($loai, $noi_dung) {
  $_SESSION["_thong_bao"][] = ["loai"=>$loai, "noi_dung"=>$noi_dung];
}
function lay_tat_ca_thong_bao() {
  $tb = $_SESSION["_thong_bao"] ?? [];
  unset($_SESSION["_thong_bao"]);
  return $tb;
}
function hien_thi_thong_bao() {
  $tbs = lay_tat_ca_thong_bao();
  if (!$tbs) return;

  echo "<div class='flash-container'>";
  foreach ($tbs as $t) {
    $loai = $t["loai"];
    $noi = h($t["noi_dung"]);

    $icon = "✓"; $class = "flash-success";
    if ($loai === "canh_bao") { $icon="⚠"; $class="flash-warning"; }
    if ($loai === "loi") { $icon="✕"; $class="flash-error"; }

    echo "<div class='flash-message $class'><span class='flash-icon'>$icon</span><span>$noi</span></div>";
  }
  echo "</div>";
}
?>
