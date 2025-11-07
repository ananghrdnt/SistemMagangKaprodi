<?php
// Memeriksa apakah parameter "id_laporan" tersedia
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id_laporan'])) {
    // Mengambil ID laporan dari parameter URL
    $id_laporan = $_GET['id_laporan'];

    // Memasukkan file koneksi.php
    include 'koneksi.php';

    // Query SQL untuk mengupdate keterangan menjadi "Selesai" pada tabel Penugasan
    $sqlUpdatePenugasan = "UPDATE Penugasan
                           SET keterangan = 'Selesai'
                           WHERE id_penugasan IN (
                               SELECT id_penugasan
                               FROM laporan_progres
                               WHERE id_laporan = '$id_laporan'
                           )";
    $resultUpdatePenugasan = $conn->query($sqlUpdatePenugasan);

    // Memeriksa apakah query update berhasil dijalankan
    if ($resultUpdatePenugasan) {
        echo "Keterangan pada penugasan berhasil diubah menjadi 'Selesai'.";
    } else {
        echo "Terjadi kesalahan saat mengubah keterangan pada penugasan.";
    }

    // Menutup koneksi database
    $conn->close();
} else {
    echo "Parameter id_laporan tidak tersedia.";
}

header ('location: laporanK.php')
?>
