<?php
session_start(); // Memulai sesi

// Memasukkan file koneksi.php
include 'koneksi.php';

// Memeriksa apakah pengguna telah login dan data email tersedia dalam sesi
if (isset($_SESSION['email'])) {
    $email = $_SESSION['email'];

    // Mengambil NIM dari tabel Mahasiswa berdasarkan email pengguna
    $sqlMahasiswa = "SELECT nim FROM Mahasiswa WHERE email = '$email'";
    $resultMahasiswa = $conn->query($sqlMahasiswa);

    // Memeriksa apakah data Mahasiswa ditemukan
    if ($resultMahasiswa->num_rows > 0) {
        $rowMahasiswa = $resultMahasiswa->fetch_assoc();
        $nim = $rowMahasiswa['nim'];

        // Mengambil NIP dari tabel Dosen berdasarkan ID Magang
        $idMagang = $_GET['id']; // ID Magang yang diberikan dari URL

        // Memeriksa apakah data penugasan sudah ada
        $sqlCheck = "SELECT * FROM Penugasan WHERE id_magang = '$idMagang' AND nim = '$nim'";
        $resultCheck = $conn->query($sqlCheck);
        if ($resultCheck->num_rows > 0) {
            echo "<script>alert('Anda telah mengajukan penugasan sebelumnya.'); window.location.href = 'lowonganM.php';</script>";
            // Tambahkan kode lain jika diperlukan (misalnya, redireksi ke halaman lain)
            exit; // Hentikan eksekusi lebih lanjut
        }

        // Mengambil data kuota dari tabel Magang berdasarkan ID Magang
        $sqlKuota = "SELECT kuota FROM Magang WHERE id_magang = '$idMagang'";
        $resultKuota = $conn->query($sqlKuota);

        // Memeriksa apakah data Magang ditemukan
        if ($resultKuota->num_rows > 0) {
            $rowKuota = $resultKuota->fetch_assoc();
            $kuota = $rowKuota['kuota'];

            // Menghitung jumlah penugasan yang sudah diajukan
            $sqlJumlahPenugasan = "SELECT COUNT(*) AS jumlah_penugasan FROM Penugasan WHERE id_magang = '$idMagang' AND keterangan = 'diterima'";
            $resultJumlahPenugasan = $conn->query($sqlJumlahPenugasan);

            // Memeriksa apakah data penugasan ditemukan
            if ($resultJumlahPenugasan->num_rows > 0) {
                $rowJumlahPenugasan = $resultJumlahPenugasan->fetch_assoc();
                $jumlahPenugasan = $rowJumlahPenugasan['jumlah_penugasan'];

                // Memeriksa apakah kuota sudah penuh
                if ($jumlahPenugasan >= $kuota) {
                    echo "<script>alert('Kuota penugasan sudah penuh.'); window.location.href = 'lowonganM.php';</script>";

                    // Tambahkan kode lain jika diperlukan (misalnya, redireksi ke halaman lain)
                    exit; // Hentikan eksekusi lebih lanjut
                }

                // Mengambil NIP dari tabel Dosen berdasarkan ID Magang
                $sqlDosen = "SELECT nip FROM Magang WHERE id_magang = '$idMagang'";
                $resultDosen = $conn->query($sqlDosen);

                // Memeriksa apakah data Dosen ditemukan
                if ($resultDosen->num_rows > 0) {
                    $rowDosen = $resultDosen->fetch_assoc();
                    $nip = $rowDosen['nip'];

                    // Jika kuota belum penuh, melakukan insert data ke tabel Penugasan dengan keterangan "belum diterima"
                    $sqlInsert = "INSERT INTO Penugasan (id_magang, nip, nim, tgl_post, keterangan) VALUES ('$idMagang', '$nip', '$nim', CURDATE(), 'belum diterima')";

                    if ($conn->query($sqlInsert) === TRUE) {
                        echo "Data penugasan berhasil diinsert.";
                    } else {
                        echo "Terjadi kesalahan: " . $conn->error;
                    }
                } else {
                    echo "Data Dosen tidak ditemukan.";
                }
            } else {
                echo "Data penugasan tidak ditemukan.";
            }
        } else {
            echo "Data Magang tidak ditemukan.";
        }
    } else {
        echo "Data Mahasiswa tidak ditemukan.";
    }
} else {
    echo "Pengguna tidak terotentikasi.";
}

// Menutup koneksi database
$conn->close();
header('location: dashboardM.php');
?>