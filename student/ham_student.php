<?php
require_once __DIR__ . "/../includes/cau_hinh.php";
require_once __DIR__ . "/../includes/thong_bao.php";
require_once __DIR__ . "/../includes/csrf.php";
require_once __DIR__ . "/../includes/giao_dien.php";
require_once __DIR__ . "/../includes/json_luu_tru.php";

function duong_dan_du_lieu() {
  $goc = realpath(__DIR__ . "/../data");
  if ($goc === false) $goc = __DIR__ . "/../data";
  return [
    "sinh_vien" => $goc . "/sinh_vien.json",
    "xac_thuc"  => $goc . "/xac_thuc_sv.json",
    "diem"      => $goc . "/diem.json",
    "hoc_phan"  => $goc . "/hoc_phan.json",
    "dang_ky"   => $goc . "/dang_ky_hp.json",
  ];
}

function khoi_tao_du_lieu_mau() {
  $dd = duong_dan_du_lieu();

  if (!file_exists($dd["sinh_vien"])) {
    ghi_json($dd["sinh_vien"], [
      ["ma_sv"=>"20231337","ho_ten"=>"Trịnh Hoàng Thành","lop"=>"DCCNTT14.4","email"=>"20231337@eaut.edu.vn"],
      ["ma_sv"=>"20230001","ho_ten"=>"Nguyễn Văn An","lop"=>"DCCNTT14.4","email"=>"20230001@eaut.edu.vn"],
      ["ma_sv"=>"20230002","ho_ten"=>"Trần Thị Bình","lop"=>"DCCNTT14.3","email"=>"20230002@eaut.edu.vn"],
    ]);
  }

  if (!file_exists($dd["hoc_phan"])) {
    ghi_json($dd["hoc_phan"], [
      ["ma_hp"=>"IT3220","ten_hp"=>"Lập trình Web với PHP","tin_chi"=>3,"icon"=>"💻"],
      ["ma_hp"=>"IT1110","ten_hp"=>"Nhập môn lập trình","tin_chi"=>3,"icon"=>"📚"],
      ["ma_hp"=>"IT2220","ten_hp"=>"Cơ sở dữ liệu","tin_chi"=>3,"icon"=>"🗄️"],
      ["ma_hp"=>"IT3320","ten_hp"=>"Mạng máy tính","tin_chi"=>3,"icon"=>"🌐"],
    ]);
  }

  if (!file_exists($dd["dang_ky"])) ghi_json($dd["dang_ky"], []);

  if (!file_exists($dd["diem"])) {
    // 20231337: IT1110 đã có điểm => không được hủy môn đó
    ghi_json($dd["diem"], [
      ["ma_sv"=>"20231337","ma_hp"=>"IT1110","diem"=>8.5],
      ["ma_sv"=>"20231337","ma_hp"=>"IT2220","diem"=>null],
    ]);
  }

  if (!file_exists($dd["xac_thuc"])) {
    ghi_json($dd["xac_thuc"], [
      ["ma_sv"=>"20231337","mat_khau_hash"=>password_hash("123456", PASSWORD_DEFAULT)],
      ["ma_sv"=>"20230001","mat_khau_hash"=>password_hash("123456", PASSWORD_DEFAULT)],
      ["ma_sv"=>"20230002","mat_khau_hash"=>password_hash("123456", PASSWORD_DEFAULT)],
    ]);
  }
}

function kiem_tra_dang_nhap_sv() { return !empty($_SESSION["ma_sinh_vien"]); }

function yeu_cau_dang_nhap_sv() {
  if (kiem_tra_session_het_han()) {
    thiet_lap_thong_bao("canh_bao", "Phiên đăng nhập đã hết hạn. Vui lòng đăng nhập lại.");
    chuyen_huong("dang_nhap.php");
  }
  if (!kiem_tra_dang_nhap_sv()) {
    thiet_lap_thong_bao("canh_bao", "Vui lòng đăng nhập Student Portal.");
    chuyen_huong("dang_nhap.php");
  }
}

function lay_ma_sinh_vien() { return $_SESSION["ma_sinh_vien"] ?? ""; }

function lay_thong_tin_sinh_vien($ma) {
  $dd = duong_dan_du_lieu();
  $sv = doc_json($dd["sinh_vien"], []);
  foreach ($sv as $s) if (($s["ma_sv"] ?? "") === $ma) return $s;
  return null;
}

function co_diem($ma_sv, $ma_hp) {
  $dd = duong_dan_du_lieu();
  $diem = doc_json($dd["diem"], []);
  foreach ($diem as $d) {
    if (($d["ma_sv"] ?? "") === $ma_sv && ($d["ma_hp"] ?? "") === $ma_hp) return ($d["diem"] !== null);
  }
  return false;
}

function da_dang_ky($ma_sv, $ma_hp) {
  $dd = duong_dan_du_lieu();
  $dk = doc_json($dd["dang_ky"], []);
  foreach ($dk as $d) if (($d["ma_sv"] ?? "") === $ma_sv && ($d["ma_hp"] ?? "") === $ma_hp) return true;
  return false;
}

function menu_dieu_huong() {
  return "
    <a class='btn' href='trang_chu.php'>🏠 Trang chủ</a>
    <a class='btn' href='ho_so.php'>👤 Hồ sơ</a>
    <a class='btn' href='diem.php'>📊 Điểm</a>
    <a class='btn' href='hoc_phan.php'>📚 Học phần</a>
    <a class='btn' href='dang_ky.php'>📝 Đã đăng ký</a>
  ";
}
?>
