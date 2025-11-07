<?php
// Memasukkan file koneksi.php
include 'koneksi.php';

// Mengecek apakah parameter id_penugasan tersedia
if (isset($_GET['id_penugasan'])) {
    $id_penugasan = $_GET['id_penugasan'];

    // Query SQL untuk mengupdate keterangan menjadi "Diterima" berdasarkan id_penugasan
    $sqlUpdate = "UPDATE Penugasan SET keterangan = 'Diterima' WHERE id_penugasan = '$id_penugasan'";

    if ($conn->query($sqlUpdate) === TRUE) {
        echo "Penugasan dengan ID Penugasan $id_penugasan telah diterima.";
    } else {
        echo "Terjadi kesalahan: " . $conn->error;
    }
} else {
    echo "Parameter id_penugasan tidak tersedia.";
}

// Menutup koneksi database
$conn->close();
header ('location: lowonganK.php');

?>