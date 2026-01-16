// Ambil elemen tombol dark mode
const darkToggle = document.getElementById('darkToggle');

// Ambil elemen body
const body = document.body;

// Cek preferensi user dari localStorage saat halaman dimuat
const isDarkMode = localStorage.getItem('darkMode') === 'true';

// Jika preferensi dark mode sudah ada, terapkan kelas dark-mode
if (isDarkMode) {
    body.classList.add('dark-mode');
    darkToggle.querySelector('i').classList.remove('bi-moon-fill');
    darkToggle.querySelector('i').classList.add('bi-sun-fill');
}

// Tambahkan event listener untuk mendengarkan klik pada tombol
darkToggle.addEventListener('click', () => {
    // Toggle (tambah/hapus) kelas 'dark-mode' pada body
    body.classList.toggle('dark-mode');

    // Ubah ikon tombol dari bulan ke matahari dan sebaliknya
    const icon = darkToggle.querySelector('i');
    if (body.classList.contains('dark-mode')) {
        icon.classList.remove('bi-moon-fill');
        icon.classList.add('bi-sun-fill');
    } else {
        icon.classList.remove('bi-sun-fill');
        icon.classList.add('bi-moon-fill');
    }

    // Simpan preferensi dark mode ke localStorage
    // Ini penting agar mode gelap tetap aktif saat user kembali ke halaman
    const currentMode = body.classList.contains('dark-mode');
    localStorage.setItem('darkMode', currentMode);
});