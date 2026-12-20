import 'bootstrap'; // dropdown, navbar HP, tombol tutup alert

// Navbar sembunyi waktu scroll ke bawah, muncul lagi waktu scroll ke atas
var lastScroll = 0;

window.addEventListener('scroll', function () {
    var navbar = document.getElementById('navbar');
    var scroll = window.scrollY;

    if (scroll > lastScroll && scroll > 200) {
        navbar.classList.add('navbar-hidden'); // scroll ke bawah, sudah lewat 200px
    } else {
        navbar.classList.remove('navbar-hidden'); // scroll ke atas
    }
    lastScroll = scroll;
});
