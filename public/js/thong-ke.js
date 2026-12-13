/**
 * js/thong-ke.js — Vẽ biểu đồ Chart.js (Dark Cinema) cho trang thong-ke.php.
 */
document.addEventListener('DOMContentLoaded', () => {
  if (typeof window.Chart !== 'function') return;
  const wrapper = document.querySelector('#charts-wrapper');
  if (!wrapper) return;

  const suatData = JSON.parse(wrapper.dataset.suat || '{}');
  const hangData = JSON.parse(wrapper.dataset.hang || '{}');

  const tickColor = '#a8a29e';
  const gridColor = '#332f2b';

  const ctx1 = document.querySelector('#chart-doanh-thu');
  if (ctx1 && Array.isArray(suatData.labels)) {
    new window.Chart(ctx1, {
      type: 'bar',
      data: {
        labels: suatData.labels,
        datasets: [{
          label: 'Doanh thu (VNĐ)',
          data: suatData.doanhThu || [],
          backgroundColor: '#f58020',
          borderRadius: 6,
        }],
      },
      options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
          x: { ticks: { color: tickColor }, grid: { color: gridColor } },
          y: { beginAtZero: true, ticks: { color: tickColor }, grid: { color: gridColor } },
        },
      },
    });
  }

  const ctx2 = document.querySelector('#chart-hang-ve');
  if (ctx2 && Array.isArray(hangData.labels)) {
    new window.Chart(ctx2, {
      type: 'doughnut',
      data: {
        labels: hangData.labels,
        datasets: [{
          data: hangData.soVe || [],
          backgroundColor: ['#4c1d95', '#db2777', '#f58020'],
          borderColor: '#1b1917',
          borderWidth: 2,
        }],
      },
      options: {
        responsive: true,
        plugins: {
          legend: { position: 'bottom', labels: { color: '#e7e5e4' } },
        },
      },
    });
  }
});
