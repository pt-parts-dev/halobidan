
(function() {
    // Sembunyikan overlay loading saat halaman selesai dimuat
    window.addEventListener('load', function() {
        const overlay = document.getElementById('loading-overlay');
        if (overlay) {
            overlay.style.opacity = '0';
            setTimeout(() => overlay.style.display = 'none', 500);
        }
    });

    // Hanya izinkan angka pada input dengan class .number
    document.querySelectorAll('.number').forEach(function(input) {
        input.addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    });

    // Fungsi untuk kapital awal tiap kata
    function capitalizeEachWord(text) {
        return text.toLowerCase().replace(/\b\w/g, function(char) {
            return char.toUpperCase();
        });
    }

    // Terapkan kapitalisasi ke input dengan class .kapital
    document.querySelectorAll('.capital').forEach(function(input) {
        input.addEventListener('input', function () {
            const start = this.selectionStart;
            const end = this.selectionEnd;

            this.value = capitalizeEachWord(this.value);
            this.setSelectionRange(start, end); // Kembalikan posisi kursor
        });
    });
})();
function ubahWarnaIkon(checkbox) {
    const icon = document.querySelector('.switch-label i');
    const otp = document.getElementById('otp');
    
    if (checkbox.checked) {
        icon.style.color = '#ff4d79';
        setTimeout(() => otp.focus(), 10);
    } else {
        icon.style.color = '#bbb';
        setTimeout(() => otp.focus(), 10);
    }
   
}

// Pastikan ikon dan pesan diatur saat halaman dimuat
window.onload = function() {
    const checkbox = document.getElementById('tetap-login');
    ubahWarnaIkon(checkbox);
};

