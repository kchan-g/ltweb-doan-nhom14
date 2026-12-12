/**
 * js/thong-ke.js — Vẽ biểu đồ Chart.js cho trang thong-ke.php.
 */
document.addEventListener('DOMContentLoaded', () => {
  if (typeof window.Chart !== 'function') return;
  const wrapper = document.querySelector('#charts-wrapper');
  if (!wrapper) return;

  const suatData = JSON.parse(wrapper.dataset.suat || '{}');
  const hangData = JSON.parse(wrapper.dataset.hang || '{}');

  const ctx1 = document.querySelector('#chart-doanh-thu');
  if (ctx1 && Array.isArray(suatData.labels)) {
    new window.Chart(ctx1, {
      type: 'bar',
      data: {
        labels: suatData.labels,
        datasets: [{ label: 'Doanh thu (VNĐ)', data: suatData.doanhThu || [], backgroundColor: '#0284c7', borderRadius: 4 }],
      },
      options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } },
    });
  }

  const ctx2 = document.querySelector('#chart-hang-ve');
  if (ctx2 && Array.isArray(hangData.labels)) {
    new window.Chart(ctx2, {
      type: 'doughnut',
      data: {
        labels: hangData.labels,
        datasets: [{ data: hangData.soVe || [], backgroundColor: hangData.mau || ['#0284c7', '#d97706', '#dc2626'] }],
      },
      options: { responsive: true, plugins: { legend: { position: 'bottom' } } },
    });
  }
});
