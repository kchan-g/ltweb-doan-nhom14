/**
 * js/main.js — Menu responsive, Tabs phim Galaxy & Thanh Mua Vé Nhanh.
 */
document.documentElement.classList.add('js');

const btnMenu = document.querySelector('#cm-menu-toggle');
const nav = document.querySelector('#cm-nav');

if (btnMenu && nav) {
  btnMenu.addEventListener('click', () => {
    const mo = nav.classList.toggle('is-open');
    btnMenu.setAttribute('aria-expanded', mo ? 'true' : 'false');
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && nav.classList.contains('is-open')) {
      nav.classList.remove('is-open');
      btnMenu.setAttribute('aria-expanded', 'false');
    }
  });
}

// Tabs Phim Đang chiếu / Sắp chiếu
const tabButtons = document.querySelectorAll('[data-cm-tab]');
const tabPanels = document.querySelectorAll('[data-cm-tab-panel]');
if (tabButtons.length > 0 && tabPanels.length > 0) {
  tabButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
      const target = btn.getAttribute('data-cm-tab');
      tabButtons.forEach((b) => {
        const active = b === btn;
        b.classList.toggle('is-active', active);
        b.setAttribute('aria-selected', active ? 'true' : 'false');
      });
      tabPanels.forEach((panel) => {
        panel.classList.toggle('d-none', panel.getAttribute('data-cm-tab-panel') !== target);
      });
    });
  });
}

// Thanh Mua Vé Nhanh (Quick Booking Bar)
const qbDataEl = document.querySelector('#cm-quick-book-data');
const qbForm = document.querySelector('#cm-quick-book-form');
const qbPhim = document.querySelector('#qb-phim');
const qbNgay = document.querySelector('#qb-ngay');
const qbSuat = document.querySelector('#qb-suat');
const qbSubmit = document.querySelector('#qb-submit');

if (qbDataEl && qbForm && qbPhim && qbNgay && qbSuat && qbSubmit) {
  let qbList = [];
  try {
    qbList = JSON.parse(qbDataEl.textContent || '[]');
  } catch {
    qbList = [];
  }

  const byId = new Map(qbList.map((m) => [String(m.id), m]));

  const resetSuat = () => {
    qbSuat.innerHTML = '<option value="">-- Chọn suất chiếu --</option>';
    qbSuat.disabled = true;
    qbSubmit.disabled = true;
  };

  qbPhim.addEventListener('change', () => {
    const movie = byId.get(qbPhim.value);
    qbNgay.innerHTML = '<option value="">-- Chọn ngày --</option>';
    resetSuat();
    if (!movie) {
      qbNgay.disabled = true;
      return;
    }
    const dates = Object.keys(movie.ngay || {}).sort();
    dates.forEach((iso) => {
      const [y, m, d] = iso.split('-');
      const opt = document.createElement('option');
      opt.value = iso;
      opt.textContent = `${d}/${m}/${y}`;
      qbNgay.appendChild(opt);
    });
    qbNgay.disabled = dates.length === 0;
  });

  qbNgay.addEventListener('change', () => {
    const movie = byId.get(qbPhim.value);
    resetSuat();
    if (!movie || !qbNgay.value) return;
    const shows = movie.ngay[qbNgay.value] || [];
    shows.forEach((s) => {
      const opt = document.createElement('option');
      opt.value = String(s.suat_id);
      opt.textContent = `${s.gio} • ${s.phong} (Còn ${s.con} ghế)`;
      qbSuat.appendChild(opt);
    });
    qbSuat.disabled = shows.length === 0;
  });

  qbSuat.addEventListener('change', () => {
    qbSubmit.disabled = !qbSuat.value;
  });

  qbForm.addEventListener('submit', (e) => {
    e.preventDefault();
    if (qbSuat.value) {
      window.location.href = `chon-ghe.php?suat_id=${encodeURIComponent(qbSuat.value)}`;
    }
  });
}
