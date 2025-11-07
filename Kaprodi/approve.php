<?php
// Memasukkan file koneksi.php
include 'koneksi.php';

if (isset($_GET['id'])) {
    // Mendapatkan ID lowongan yang akan diapprove dari parameter URL
    $id_magang = $_GET['id'];

    // Query SQL untuk mengupdate status lowongan menjadi "approved"
    $sql = "UPDATE Magang SET status = 'Approved' WHERE id_magang = $id_magang";

    // Menjalankan query
    if ($conn->query($sql) === TRUE) {
        echo "Lowongan berhasil diapprove.";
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
