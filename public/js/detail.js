document.addEventListener("DOMContentLoaded", function () {
  const tombolCetak = document.getElementById("tombolCetakPDF");
  const tombolKembali = document.getElementById("tombolKembali");

  // Fungsi kembali ke daftar catatan
  tombolKembali.addEventListener("click", function () {
    window.location.href = "daftarCatatan.html";
  });

  // Fungsi cetak PDF
  tombolCetak.addEventListener("click", async function () {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    doc.setFont("helvetica", "bold");
    doc.text("LAPORAN PERKEMBANGAN SISWA", 70, 15);

    doc.setFont("helvetica", "normal");
    doc.setFontSize(11);
    doc.text(`Nama: ${document.getElementById("dataNama").textContent}`, 20, 30);
    doc.text(`Kelas: ${document.getElementById("dataKelas").textContent}`, 20, 38);
    doc.text(`Semester: ${document.getElementById("dataSemester").textContent}`, 20, 46);
    doc.text(`Tahun Ajaran: ${document.getElementById("dataTahun").textContent}`, 20, 54);

    doc.autoTable({
      startY: 65,
      head: [["Aspek", "Nilai", "Deskripsi"]],
      body: [
        ["Agama dan Budi Pekerti", document.getElementById("dataAgama").textContent, document.getElementById("deskAgama").textContent],
        ["Jati Diri", document.getElementById("dataJatidiri").textContent, document.getElementById("deskJatidiri").textContent],
        ["STEM", document.getElementById("dataSTEM").textContent, document.getElementById("deskSTEM").textContent],
      ],
      styles: { fontSize: 10, cellPadding: 4 },
      headStyles: { fillColor: [39, 92, 180], textColor: 255 },
    });

    doc.save(`Laporan_${document.getElementById("dataNama").textContent}.pdf`);
  });
});
