<?php
require_once __DIR__ . "/ham_shop.php";
yeu_cau_dang_nhap_shop();

$user = lay_thong_tin_nguoi_dung_shop();
$role = $user["vai_tro"] ?? "user";

if ($role !== "admin") {
    http_response_code(403);
    $nav = "<a class='btn' href='trang_chu.php'>← Trang chủ</a>";
    tieu_de_trang("403 - Không có quyền", $nav);
    echo "<div class='card text-center'>";
    echo "<h2 style='color: var(--mau-loi);'>🚫 403 - Cấm truy cập</h2>";
    echo "<p>Bạn không có quyền truy cập Admin Panel.</p>";
    echo "</div>";
    chan_trang();
    exit;
}

$dd = duong_dan_tokens_shop();
$tokens = doc_json_an_toan($dd["tokens"], []);
$log = file_exists($dd["log"]) ? file_get_contents($dd["log"]) : "";

$nav = "
  <a class='btn' href='trang_chu.php'>🏠 Trang chủ</a>
  <a class='btn' href='san_pham.php'>🛍️ Sản phẩm</a>
  <a class='btn' href='gio_hang.php'>🛒 Giỏ hàng</a>
";
tieu_de_trang("Admin Panel", $nav);
?>

<div class="card">
  <div class="card-header">🛡️ Quản trị hệ thống (Demo)</div>

  <p class="text-muted">Trang này chỉ hiển thị với <b>admin</b> theo yêu cầu phân quyền.</p>

  <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 18px;">
    <div class="card" style="margin:0;">
      <div class="card-header">🔑 Tokens (data/tokens.json)</div>
      <?php if (!$tokens): ?>
        <div class="empty-state" style="padding:20px;">
          <div class="empty-icon">🧾</div>
          <p>Chưa có token nào.</p>
        </div>
      <?php else: ?>
        <div class="table-container">
          <table>
            <thead>
              <tr>
                <th>Username</th>
                <th>Hết hạn</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($tokens as $t): ?>
                <tr>
                  <td><code><?= h($t["username"] ?? "") ?></code></td>
                  <td class="text-muted">
                    <?= h(date("Y-m-d H:i:s", (int)($t["expires_at"] ?? 0))) ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>

    <div class="card" style="margin:0;">
      <div class="card-header">📝 Log (data/log.txt)</div>
      <?php if (!trim($log)): ?>
        <div class="empty-state" style="padding:20px;">
          <div class="empty-icon">📄</div>
          <p>Chưa có log.</p>
        </div>
      <?php else: ?>
        <pre style="white-space:pre-wrap; background: var(--mau-nen); padding:12px; border-radius:8px; border:1px solid var(--mau-vien); max-height:320px; overflow:auto;"><?= h($log) ?></pre>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php chan_trang(); ?>
