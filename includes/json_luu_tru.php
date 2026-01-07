<?php
require_once __DIR__ . "/cau_hinh.php";

function doc_json($duong_dan, $mac_dinh) {
  if (!file_exists($duong_dan)) return $mac_dinh;
  $raw = file_get_contents($duong_dan);
  $data = json_decode($raw, true);
  return is_array($data) ? $data : $mac_dinh;
}
function ghi_json($duong_dan, $du_lieu) {
  $thu_muc = dirname($duong_dan);
  if (!is_dir($thu_muc)) { mkdir($thu_muc, 0777, true); }
  $json = json_encode($du_lieu, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
  file_put_contents($duong_dan, $json);
}
?>
