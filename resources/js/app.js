import './bootstrap';
// resources/js/app.js

// Impor AOS.js dan CSS-nya
import AOS from 'aos';
import 'aos/dist/aos.css';

// Inisialisasi AOS
document.addEventListener("DOMContentLoaded", function() {
    AOS.init({
        once: true // Opsional: Animasi hanya berjalan sekali
    });
});