document.addEventListener("DOMContentLoaded", function () {
  // Tombol kembali (jika ada)
  const tombolKembali = document.getElementById("tombolKembali");
  if (tombolKembali) {
    tombolKembali.addEventListener("click", function () {
      window.history.back();
    });
  }

  // CETAK PDF - Sekarang menggunakan route Laravel
  const tombolCetak = document.getElementById("tombolCetakPDF");
  if (tombolCetak) {
    tombolCetak.addEventListener("click", function() {
      // PDF akan di-generate oleh Laravel backend
      // Route: /guru/catatan/{id}/pdf
      // Sudah di-handle di Blade template dengan link href
      console.log("PDF akan di-download...");
    });
  }

  // HAPUS SEMUA CODE JSPDF CLIENT-SIDE!
  // PDF sekarang di-generate di server menggunakan DomPDF
  // Tidak perlu lagi jspdf.umd.min.js!
});