<?php
// Memasukkan file koneksi.php
include 'koneksi.php';

// Memeriksa apakah ada parameter id_penugasan yang dikirim melalui metode GET
if (isset($_GET['id_penugasan'])) {
    // Mendapatkan nilai id_penugasan dari parameter URL
    $idPenugasan = $_GET['id_penugasan'];

    // Memulai transaksi
    $conn->begin_transaction();

    try {
        // Menghapus entri penugasan dari tabel laporan_progres berdasarkan id_penugasan
        $sqlDeleteLaporan = "DELETE FROM laporan_progres WHERE id_penugasan = $idPenugasan";
        $conn->query($sqlDeleteLaporan);

        // Menghapus penugasan berdasarkan id_penugasan
        $sqlDeletePenugasan = "DELETE FROM Penugasan WHERE id_penugasan = $idPenugasan";
        $conn->query($sqlDeletePenugasan);

        // Commit transaksi jika berhasil
        $conn->commit();
        echo "Penugasan berhasil ditolak dan dihapus.";
    } catch (Exception $e) {
        // Rollback transaksi jika terjadi kesalahan
        $conn->rollback();
        echo "Terjadi kesalahan dalam menghapus penugasan: " . $e->getMessage();
    }
} else {
    echo "Parameter id_penugasan tidak ditemukan.";
}

// Menutup koneksi database
$conn->close();
header ('location: Lowongan.php')
?>
