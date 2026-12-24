// Halaman pesan: hitung total otomatis + kirim formulir ke proses.php
(function () {
    const form   = document.getElementById('formPesan');
    const produk = document.getElementById('produk');
    const jumlah = document.getElementById('jumlah');
    const notif  = document.getElementById('notif');
    const tombol = document.getElementById('tombolKirim');

    const batas = {
        minKg:   parseFloat(form.dataset.minKg),
        maxKg:   parseFloat(form.dataset.maxKg),
        maxUnit: parseInt(form.dataset.maxUnit, 10)
    };

    const rp = function (n) { return 'Rp' + Math.round(n).toLocaleString('id-ID'); };

    // Produk per kg boleh kelipatan 0,5. Produk per ikat/paket harus bilangan bulat.
    function aturKolomJumlah() {
        const satuan = produk.options[produk.selectedIndex].dataset.satuan || 'kg';
        const perKg  = satuan === 'kg';

        document.getElementById('labelSatuan').textContent = satuan;
        jumlah.min  = perKg ? batas.minKg : 1;
        jumlah.max  = perKg ? batas.maxKg : batas.maxUnit;
        jumlah.step = perKg ? 0.5 : 1;

        document.getElementById('bantuJumlah').textContent = perKg
            ? 'Kelipatan 0,5 kg. Maksimal ' + batas.maxKg + ' kg.'
            : 'Bilangan bulat. Maksimal ' + batas.maxUnit + ' ' + satuan + '.';

        if (!perKg && jumlah.value) {
            jumlah.value = Math.max(1, Math.round(parseFloat(jumlah.value) || 1));
        }
    }

    function hitung() {
        const opsi   = produk.options[produk.selectedIndex];
        const harga  = Number(opsi.dataset.harga || 0);
        const satuan = opsi.dataset.satuan || '';
        const jml    = parseFloat(jumlah.value) || 0;

        document.getElementById('rProduk').textContent = harga ? opsi.text.split(' - ')[0] : '-';
        document.getElementById('rHarga').textContent  = harga ? rp(harga) + '/' + satuan : '-';
        document.getElementById('rJumlah').textContent = jml > 0 ? jml.toLocaleString('id-ID') + ' ' + satuan : '-';
        document.getElementById('rTotal').textContent  = rp(harga * jml);
    }

    function tampilNotif(jenis, teks) {
        notif.className = 'alert alert-' + jenis;
        notif.textContent = teks;
        notif.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    produk.addEventListener('change', function () { aturKolomJumlah(); hitung(); });
    jumlah.addEventListener('input', hitung);
    aturKolomJumlah();
    hitung();

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        if (!form.checkValidity()) {
            form.classList.add('was-validated');
            tampilNotif('warning', 'Mohon lengkapi semua kolom dengan benar.');
            return;
        }

        tombol.disabled = true;
        tombol.textContent = 'Mengirim...';

        fetch('proses.php', { method: 'POST', body: new FormData(form) })
            .then(function (r) { return r.json(); })
            .then(function (hasil) {
                if (hasil.ok) {
                    tampilNotif('success', hasil.pesan + ' Kode pesanan: ' + hasil.kode + ' (total ' + hasil.total + ').');
                    form.reset();
                    form.classList.remove('was-validated');
                    aturKolomJumlah();
                    hitung();
                } else {
                    tampilNotif('danger', hasil.pesan);
                }
            })
            .catch(function () {
                tampilNotif('danger', 'Tidak dapat terhubung ke server. Coba lagi.');
            })
            .finally(function () {
                tombol.disabled = false;
                tombol.textContent = 'Kirim Pesanan';
            });
    });
})();
