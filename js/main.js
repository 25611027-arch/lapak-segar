// Skrip umum untuk semua halaman
(function () {
    const header    = document.getElementById('header');
    const scrollTop = document.getElementById('scrollTop');

    // Bayangan header dan tombol "kembali ke atas" muncul setelah di-scroll
    function aturScroll() {
        header.classList.toggle('terscroll', window.scrollY > 20);
        scrollTop.classList.toggle('tampil', window.scrollY > 400);
    }
    aturScroll();
    document.addEventListener('scroll', aturScroll, { passive: true });

    scrollTop.addEventListener('click', function (e) {
        e.preventDefault();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // Tutup menu hamburger setelah tautan dipilih (kecuali dropdown)
    const menu = document.getElementById('menu');
    menu.querySelectorAll('a.nav-link:not(.dropdown-toggle), a.dropdown-item, a.btn').forEach(function (a) {
        a.addEventListener('click', function () {
            if (menu.classList.contains('show')) {
                bootstrap.Collapse.getOrCreateInstance(menu).hide();
            }
        });
    });

    if (!('IntersectionObserver' in window)) return;

    // Animasi muncul untuk kartu
    const kartu = document.querySelectorAll('.kotak-alasan, .langkah, .kotak-info, .item-menu');
    const ioKartu = new IntersectionObserver(function (items) {
        items.forEach(function (it) {
            if (it.isIntersecting) {
                it.target.classList.add('tampil');
                ioKartu.unobserve(it.target);
            }
        });
    }, { threshold: 0.1 });
    kartu.forEach(function (el) { el.classList.add('muncul'); ioKartu.observe(el); });

    // Angka statistik naik dari 0 sampai target
    const angka = document.querySelectorAll('.angka[data-target]');
    const ioAngka = new IntersectionObserver(function (items) {
        items.forEach(function (it) {
            if (!it.isIntersecting) return;
            const el = it.target;
            const target = parseInt(el.dataset.target, 10);
            const mulai = performance.now();
            const durasi = 1200;

            (function langkah(sekarang) {
                const t = Math.min((sekarang - mulai) / durasi, 1);
                el.textContent = Math.round(target * t);
                if (t < 1) requestAnimationFrame(langkah);
            })(mulai);

            ioAngka.unobserve(el);
        });
    }, { threshold: 0.5 });
    angka.forEach(function (el) { ioAngka.observe(el); });
})();
