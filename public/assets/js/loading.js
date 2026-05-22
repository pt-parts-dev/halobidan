
  // // Saat halaman mulai dimuat
  // window.addEventListener('load', function() {
  //   const overlay = document.getElementById('loading-overlay');
  //   const message = document.getElementById('loading-message');
  //   overlay.style.display = 'none'; // Sembunyikan setelah halaman selesai
  // });

  // // Tampilkan overlay saat halaman mulai dimuat
  // document.addEventListener('DOMContentLoaded', function() {
  //   const overlay = document.getElementById('loading-overlay');
  //   const message = document.getElementById('loading-message');
  //   message.textContent = 'Memuat halaman...';
  //   overlay.style.display = 'flex';
  // });

  // // Saat form dikirim
  const form = document.getElementById('form');
  if (form) {
    form.addEventListener('submit', function() {
      const overlay = document.getElementById('loading-overlay');
      const message = document.getElementById('loading-message');
      if (!overlay || !message) return;
      message.textContent = 'Mengirim data, tunggu sebentar...';
      overlay.style.display = 'flex';
    });
  }