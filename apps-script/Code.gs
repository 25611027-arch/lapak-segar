/**
 * Google Apps Script untuk Lapak Segar.
 * Tempel kode ini di Extensions > Apps Script pada Google Sheets,
 * lalu Deploy > New deployment > Web app (Execute as: Me, Who has access: Anyone).
 */
var NAMA_SHEET = 'Pesanan';
var HEADER = ['Timestamp', 'Kode Pesanan', 'Nama Lengkap', 'Nomor WhatsApp', 'Produk', 'Kategori',
              'Jumlah', 'Satuan', 'Harga per Satuan', 'Total', 'Metode Pengambilan', 'Catatan'];

// Teks yang diawali = + - @ bisa terbaca sebagai rumus oleh Sheets. Beri tanda petik agar jadi teks biasa.
function aman(teks) {
  teks = String(teks || '');
  return /^[=+\-@]/.test(teks) ? "'" + teks : teks;
}

function doPost(e) {
  var p = e.parameter;
  var ss = SpreadsheetApp.getActiveSpreadsheet();
  var sheet = ss.getSheetByName(NAMA_SHEET) || ss.insertSheet(NAMA_SHEET);

  // Buat judul kolom otomatis kalau sheet masih kosong
  if (sheet.getLastRow() === 0) {
    sheet.appendRow(HEADER);
    sheet.getRange(1, 1, 1, HEADER.length).setFontWeight('bold').setBackground('#245c33').setFontColor('#ffffff');
    sheet.setFrozenRows(1);
  }

  sheet.appendRow([
    new Date(), p.kode, aman(p.nama), '', p.produk, p.kategori,
    Number(p.jumlah), p.satuan, Number(p.harga), Number(p.total), p.metode, aman(p.catatan)
  ]);

  // Simpan nomor WhatsApp sebagai teks supaya angka 0 di depan tidak hilang
  var baris = sheet.getLastRow();
  sheet.getRange(baris, 4).setNumberFormat('@').setValue(p.whatsapp);
  sheet.getRange(baris, 9, 1, 2).setNumberFormat('"Rp"#,##0');

  return ContentService
    .createTextOutput(JSON.stringify({ result: 'success' }))
    .setMimeType(ContentService.MimeType.JSON);
}
