<?php
$judul          = 'Pesan';
$halaman        = 'pesan';
$skrip_tambahan = 'js/pesan.js';
require __DIR__ . '/includes/header.php';

$terpilih = $_GET['produk'] ?? '';

banner_halaman('Pesan', 'Isi data di bawah, total harga dihitung otomatis.');
?>

<section class="seksi">
    <div class="container">
        <div class="row justify-content-center g-4">
            <div class="col-lg-7">
                <form id="formPesan" class="kartu-form" novalidate
                      data-min-kg="<?= MIN_KG ?>" data-max-kg="<?= MAX_KG ?>" data-max-unit="<?= MAX_UNIT ?>">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama" name="nama" maxlength="60" required>
                    </div>

                    <div class="mb-3">
                        <label for="whatsapp" class="form-label">Nomor WhatsApp</label>
                        <input type="tel" class="form-control" id="whatsapp" name="whatsapp" placeholder="08123456789" required>
                    </div>

                    <div class="mb-3">
                        <label for="produk" class="form-label">Pilihan Produk</label>
                        <select class="form-select" id="produk" name="produk" required>
                            <option value="">Pilih produk</option>
                            <?php foreach (kategori_semua() as $kode => $k): ?>
                                <optgroup label="<?= e($k['ikon'] . ' ' . $k['nama']) ?>">
                                    <?php foreach (produk_semua() as $p): ?>
                                        <?php if ($p['kategori'] !== $kode) continue; ?>
                                        <option value="<?= e($p['id']) ?>"
                                                data-harga="<?= (int) $p['harga'] ?>"
                                                data-satuan="<?= e($p['satuan']) ?>"
                                                <?= $terpilih === $p['id'] ? 'selected' : '' ?>>
                                            <?= e($p['nama']) ?> - <?= rupiah($p['harga']) ?>/<?= e($p['satuan']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </optgroup>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-sm-6 mb-3">
                            <label for="jumlah" class="form-label">Jumlah (<span id="labelSatuan">kg</span>)</label>
                            <input type="number" class="form-control" id="jumlah" name="jumlah" value="1" required>
                            <div class="form-text" id="bantuJumlah"></div>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label for="metode" class="form-label">Metode Pengambilan</label>
                            <select class="form-select" id="metode" name="metode" required>
                                <option value="Ambil di Lapak">Ambil di Lapak</option>
                                <option value="Diantar">Diantar</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="catatan" class="form-label">Catatan <span class="text-muted">(opsional)</span></label>
                        <input type="text" class="form-control" id="catatan" name="catatan" maxlength="100"
                               placeholder="Contoh: ikan dibersihkan, cabai dipisah">
                    </div>

                    <div id="notif" class="alert d-none" role="alert"></div>

                    <button type="submit" class="btn btn-aksen btn-lg w-100" id="tombolKirim">Kirim Pesanan</button>
                </form>
            </div>

            <div class="col-lg-4">
                <aside class="ringkasan">
                    <h2>Ringkasan</h2>
                    <dl>
                        <dt>Produk</dt> <dd id="rProduk">-</dd>
                        <dt>Harga</dt>  <dd id="rHarga">-</dd>
                        <dt>Jumlah</dt> <dd id="rJumlah">-</dd>
                    </dl>
                    <div class="ringkasan-total">
                        <span>Total</span>
                        <strong id="rTotal">Rp0</strong>
                    </div>
                    <p class="small mb-0">Pembayaran dilakukan saat pesanan diambil atau diterima.</p>
                </aside>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
