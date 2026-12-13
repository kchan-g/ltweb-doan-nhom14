/**
 * js/ve-qr.js — Vẽ mã QR cho từng vé điện tử từ thuộc tính data-qr-code.
 */
document.addEventListener('DOMContentLoaded', () => {
  if (typeof window.QRCode !== 'function') return;
  for (const el of document.querySelectorAll('.eticket__qr[data-qr-code]')) {
    const code = el.getAttribute('data-qr-code') || '';
    if (!code) continue;
    el.textContent = '';
    new window.QRCode(el, {
      text: code,
      width: 98,
      height: 98,
      colorDark: '#0a3d62',
      colorLight: '#ffffff',
      correctLevel: window.QRCode.CorrectLevel.M,
    });
  }
});
