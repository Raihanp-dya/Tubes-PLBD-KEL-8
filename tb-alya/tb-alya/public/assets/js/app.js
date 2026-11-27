// Perilaku kecil yang dipakai di banyak halaman.
document.addEventListener('click', (e) => {
  if (e.target.closest('[data-print]')) window.print();
});

// <form data-autosubmit>: kirim otomatis saat input berubah (dipakai di Laporan).
document.querySelectorAll('form[data-autosubmit]').forEach((form) => {
  form.addEventListener('change', () => form.requestSubmit());
});
