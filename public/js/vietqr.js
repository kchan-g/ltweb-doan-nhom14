/**
 * js/vietqr.js — Sao chép thông tin chuyển khoản và tự động kiểm tra trạng thái VietQR mỗi 3 giây.
 */
document.querySelectorAll('[data-copy-target]').forEach((btn) => {
  btn.addEventListener('click', async () => {
    const id = btn.getAttribute('data-copy-target');
    const el = id ? document.getElementById(id) : null;
    if (!el) return;
    try {
      await navigator.clipboard.writeText(el.textContent.trim());
      const old = btn.textContent;
      btn.textContent = 'Đã chép';
      setTimeout(() => { btn.textContent = old; }, 1500);
    } catch {
      // Bỏ qua nếu trình duyệt không cấp quyền clipboard
    }
  });
});

const statusBox = document.getElementById('vietqr-status');
if (statusBox) {
  const maDon = statusBox.dataset.maDon || '';
  let timer = null;

  const kiemTra = async () => {
    if (!maDon) return;
    try {
      const res = await fetch(`/api/kiem-tra-thanh-toan?ma_don=${encodeURIComponent(maDon)}`, {
        headers: { 'Accept': 'application/json' },
      });
      if (!res.ok) return;
      const data = await res.json();
      if (data.trang_thai === 'da_thanh_toan') {
        clearInterval(timer);
        statusBox.className = 'alert alert-success py-2 small mb-0';
        statusBox.textContent = 'Đã nhận thanh toán! Đang chuyển sang trang vé QR...';
        setTimeout(() => { window.location.href = '/ve-cua-toi'; }, 900);
      } else if (data.trang_thai === 'da_huy') {
        clearInterval(timer);
        statusBox.className = 'alert alert-danger py-2 small mb-0';
        statusBox.textContent = 'Đơn hàng đã bị hủy.';
      }
    } catch {
      // Thử lại ở chu kỳ sau
    }
  };

  timer = setInterval(kiemTra, 3000);
}

const expireBox = document.getElementById('vietqr-expire-countdown');
const expireText = document.getElementById('vietqr-expire-text');
if (expireBox && expireText) {
  let secs = Number(expireBox.dataset.giay || 0);
  setInterval(() => {
    if (secs <= 0) return;
    secs -= 1;
    const m = String(Math.floor(secs / 60)).padStart(2, '0');
    const s = String(secs % 60).padStart(2, '0');
    expireText.textContent = `${m}:${s}`;
  }, 1000);
}
