/**
 * js/chon-ghe.js — Giữ ghế 10 phút qua fetch POST + CSRF, đồng hồ đếm ngược và polling 4 giây.
 */
const form = document.querySelector('#form-dat-ve');
if (form) {
  const suatId = Number(form.dataset.suatId);
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
  const statusMsg = document.querySelector('#seat-status-msg');
  const listEl = document.querySelector('#selected-seats-list');
  const totalEl = document.querySelector('#total-price');
  const timerBox = document.querySelector('#hold-timer-box');
  const timerText = document.querySelector('#hold-timer-text');

  let giayConLai = Number(timerBox?.dataset.giay || 0);

  function dinhDangTien(n) {
    return n > 0 ? new Intl.NumberFormat('vi-VN').format(n) + ' đ' : '0 đ';
  }

  function capNhatTomTat() {
    const cbs = [...form.querySelectorAll('input[name="ghe_ids[]"]:checked')];
    listEl.textContent = '';
    if (cbs.length === 0) {
      const li = document.createElement('li');
      li.className = 'text-muted';
      li.textContent = 'Chưa chọn ghế nào.';
      listEl.appendChild(li);
      totalEl.textContent = '0 đ';
      return;
    }
    let tong = 0;
    for (const cb of cbs) {
      const label = cb.closest('.seat-item');
      const gia = Number(label?.dataset.gia || 0);
      tong += gia;
      const li = document.createElement('li');
      li.className = 'd-flex justify-content-between py-1 border-bottom';
      const s1 = document.createElement('span');
      s1.textContent = `${label?.dataset.maGhe || ''} (${label?.dataset.hang || ''})`;
      const s2 = document.createElement('strong');
      s2.textContent = dinhDangTien(gia);
      li.append(s1, s2);
      listEl.appendChild(li);
    }
    totalEl.textContent = dinhDangTien(tong);
  }

  function baoTrangThai(msg, laLoi = false) {
    if (!statusMsg) return;
    statusMsg.textContent = msg;
    statusMsg.className = laLoi ? 'small text-danger fw-semibold mb-2' : 'small text-muted mb-2';
  }

  form.addEventListener('change', async (e) => {
    const cb = e.target;
    if (!(cb instanceof HTMLInputElement) || cb.name !== 'ghe_ids[]') return;
    const label = cb.closest('.seat-item');
    const gheId = Number(cb.value);
    const muonGiu = cb.checked;

    try {
      const res = await fetch('api/giu-ghe.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrfToken },
        body: JSON.stringify({ suat_id: suatId, ghe_id: gheId, hanh_dong: muonGiu ? 'giu' : 'bo' }),
      });
      const data = await res.json();
      if (!res.ok || !data.thanh_cong) {
        cb.checked = !muonGiu;
        baoTrangThai(data.loi || data.thong_bao || 'Không thể giữ ghế.', true);
        await dongBoSoDo();
        return;
      }
      if (muonGiu) {
        label?.classList.add('seat-item--chon');
        if (typeof data.giay_con_lai === 'number' && data.giay_con_lai > giayConLai) {
          giayConLai = data.giay_con_lai;
        }
      } else {
        label?.classList.remove('seat-item--chon');
      }
      baoTrangThai(data.thong_bao || 'Đã cập nhật ghế.');
      capNhatTomTat();
    } catch {
      cb.checked = !muonGiu;
      baoTrangThai('Mất kết nối máy chủ.', true);
    }
  });

  async function dongBoSoDo() {
    try {
      const res = await fetch(`api/so-do-ghe.php?suat_id=${suatId}`);
      if (!res.ok) return;
      const data = await res.json();
      if (!data.thanh_cong || !Array.isArray(data.ghe)) return;
      if (typeof data.giay_con_lai === 'number') giayConLai = data.giay_con_lai;

      for (const g of data.ghe) {
        const label = form.querySelector(`.seat-item[data-ghe-id="${g.id}"]`);
        const cb = label?.querySelector('input[type="checkbox"]');
        if (!label || !cb) continue;
        label.classList.remove('seat-item--chon', 'seat-item--dang-giu', 'seat-item--da-ban');
        if (g.trang_thai === 'da_ban') {
          label.classList.add('seat-item--da-ban');
          cb.checked = false;
          cb.disabled = true;
        } else if (g.trang_thai === 'dang_giu') {
          label.classList.add('seat-item--dang-giu');
          cb.checked = false;
          cb.disabled = true;
        } else if (g.trang_thai === 'dang_giu_boi_toi') {
          label.classList.add('seat-item--chon');
          cb.checked = true;
          cb.disabled = false;
        } else {
          cb.checked = false;
          cb.disabled = false;
        }
      }
      capNhatTomTat();
    } catch {
      // Bỏ qua lỗi mạng tạm thời
    }
  }

  setInterval(() => {
    if (!timerText) return;
    if (giayConLai > 0) {
      giayConLai--;
      const m = String(Math.floor(giayConLai / 60)).padStart(2, '0');
      const s = String(giayConLai % 60).padStart(2, '0');
      timerText.textContent = `${m}:${s}`;
      if (giayConLai === 0) {
        baoTrangThai('Hết thời gian giữ ghế 10 phút.', true);
        dongBoSoDo();
      }
    } else {
      timerText.textContent = '10:00';
    }
  }, 1000);

  setInterval(dongBoSoDo, 4000);
}
