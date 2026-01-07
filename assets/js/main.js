function xacNhanXoa(thongDiep) {
  return confirm(thongDiep || 'Bạn có chắc chắn muốn xóa?');
}
document.addEventListener('DOMContentLoaded', function() {
  const flashMessages = document.querySelectorAll('.flash-message');
  flashMessages.forEach(function(msg) {
    setTimeout(function() {
      msg.style.transition = 'opacity 0.5s';
      msg.style.opacity = '0';
      setTimeout(function() { msg.remove(); }, 500);
    }, 5000);
  });
});
