<?php
// Memasukkan file koneksi.php
include 'koneksi.php';

if (isset($_GET['id'])) {
    // Mendapatkan ID lowongan yang akan direject dari parameter URL
    $id_magang = $_GET['id'];

    // Query SQL untuk menghapus data lowongan berdasarkan ID
    $sql = "DELETE FROM Magang WHERE id_magang = $id_magang";

    // Menjalankan query
    if ($conn->query($sql) === TRUE) {
        echo "Lowongan berhasil dihapus.";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
} else {
    echo "ID magang tidak ditemukan.";
}

// Menutup koneksi database
$conn->close();
header ('location:approval.php')

?>
