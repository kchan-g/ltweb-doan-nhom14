/**
 * js/soat-ve.js — Quét QR bằng camera html5-qrcode & gửi soát vé qua fetch POST + CSRF.
 */
const readerEl = document.querySelector('#qr-reader');
const formSoat = document.querySelector('#form-soat-ve');
const inputMaVe = document.querySelector('#ma-ve-input');
const resultBox = document.querySelector('#scan-result-container');
const historyTbody = document.querySelector('#lich-su-soat-tbody');
const btnBat = document.querySelector('#btn-bat-camera');
const btnTat = document.querySelector('#btn-tat-camera');
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

const suatId = Number(readerEl?.dataset.suatId || 0);
let html5Qr = null;
let dangXuLy = false;

function hienKetQua(data) {
  if (!resultBox) return;
  resultBox.textContent = '';
  const div = document.createElement('div');
  let lop = 'scan-result-banner--err';
  if (data.hop_le) lop = 'scan-result-banner--ok';
  else if (data.trang_thai === 'da_dung') lop = 'scan-result-banner--warn';
  div.className = `scan-result-banner ${lop}`;

  const strong = document.createElement('strong');
  strong.textContent = data.thong_bao || data.loi || 'Lỗi kiểm tra vé.';
  div.appendChild(strong);

  if (data.chi_tiet?.ten_khach) {
    const p = document.createElement('div');
    p.className = 'small mt-1';
    p.textContent = `Khách: ${data.chi_tiet.ten_khach} | Ghế: ${data.chi_tiet.ma_ghe || ''}`;
    div.appendChild(p);
  }
  resultBox.appendChild(div);
}

function themDongLichSu(data) {
  if (!historyTbody) return;
  const emptyRow = historyTbody.querySelector('td[colspan="4"]');
  if (emptyRow) {
    emptyRow.closest('tr')?.remove();
  }

  const tr = document.createElement('tr');
  const now = new Date();
  const pad = (n) => String(n).padStart(2, '0');
  const timeStr = `${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())}`;

  const tdTime = document.createElement('td');
  tdTime.className = 'small text-nowrap';
  tdTime.textContent = timeStr;

  const tdGuest = document.createElement('td');
  tdGuest.className = 'small';
  if (data.chi_tiet?.ma_ghe) {
    const strong = document.createElement('strong');
    strong.textContent = data.chi_tiet.ma_ghe;
    tdGuest.appendChild(strong);
    tdGuest.appendChild(document.createTextNode(` - ${data.chi_tiet.ten_khach || ''}`));
  } else {
    tdGuest.textContent = '---';
  }

  const tdRes = document.createElement('td');
  const badge = document.createElement('span');
  if (data.hop_le) {
    badge.className = 'badge bg-success';
    badge.textContent = 'Hợp lệ';
  } else if (data.trang_thai === 'da_dung') {
    badge.className = 'badge bg-warning text-dark';
    badge.textContent = 'Đã dùng';
  } else if (data.trang_thai === 'sai_suat') {
    badge.className = 'badge bg-danger';
    badge.textContent = 'Sai suất';
  } else {
    badge.className = 'badge bg-secondary';
    badge.textContent = 'Không tồn tại';
  }
  tdRes.appendChild(badge);

  const tdNote = document.createElement('td');
  tdNote.className = 'small';
  tdNote.textContent = data.chi_tiet?.ma_ghe
    ? `Ghế ${data.chi_tiet.ma_ghe} - ${data.chi_tiet.ten_khach || ''}`
    : (data.thong_bao || '');

  tr.append(tdTime, tdGuest, tdRes, tdNote);
  historyTbody.prepend(tr);
  while (historyTbody.children.length > 15) {
    historyTbody.lastElementChild?.remove();
  }
}

async function guiSoatVe(maVe) {
  if (!suatId || !maVe || dangXuLy) return;
  dangXuLy = true;
  try {
    const res = await fetch('api/soat-ve.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrfToken },
      body: JSON.stringify({ suat_id: suatId, ma_ve: maVe }),
    });
    const data = await res.json();
    hienKetQua(data);
    themDongLichSu(data);
  } catch {
    hienKetQua({ hop_le: false, thong_bao: 'Lỗi kết nối máy chủ.' });
  } finally {
    setTimeout(() => { dangXuLy = false; }, 2000);
  }
}

formSoat?.addEventListener('submit', async (e) => {
  e.preventDefault();
  const ma = inputMaVe?.value.trim() || '';
  if (ma) await guiSoatVe(ma);
});

btnBat?.addEventListener('click', async () => {
  if (typeof window.Html5Qrcode !== 'function') {
    hienKetQua({ hop_le: false, thong_bao: 'Không tải được thư viện camera. Hãy nhập mã thủ công.' });
    return;
  }
  try {
    html5Qr = new window.Html5Qrcode('qr-reader');
    await html5Qr.start(
      { facingMode: 'environment' },
      { fps: 10, qrbox: { width: 220, height: 220 } },
      async (decodedText) => {
        if (inputMaVe) inputMaVe.value = decodedText;
        await guiSoatVe(decodedText);
      }
    );
    btnBat.disabled = true;
    btnTat.disabled = false;
  } catch {
    hienKetQua({ hop_le: false, thong_bao: 'Trình duyệt chỉ mở camera trên HTTPS hoặc localhost.' });
  }
});

btnTat?.addEventListener('click', async () => {
  if (html5Qr) {
    await html5Qr.stop();
    html5Qr.clear();
    html5Qr = null;
  }
  if (btnBat) btnBat.disabled = false;
  if (btnTat) btnTat.disabled = true;
});
