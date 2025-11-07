<!DOCTYPE html>
<html>
<head>
  <title>Laporan Mahasiswa</title>
  <link rel="stylesheet" type="text/css" href="beranda.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
</head>
<body>
<nav>
    <div>
      <h2 align="center"><img src="ITSA.png" width="60" height="60"> Teknik Informatika</h2>
    </div>
    <ul>
      <li><a href="dashboardM.php">Beranda</a></li>
      <li><a href="lowonganM.php ">Lowongan</a></li>
      <li><a href="laporanM.php">Laporan</a></li>

      <button type="button" class="btn btn-danger" onclick="window.location.href = '../login.php';">Logout</button>
    </ul>
  </nav>


    <?php
session_start(); // Start the session

// Include the database connection file
include 'koneksi.php';

// Check if the user is logged in and the email data is available in the session
if (isset($_SESSION['email'])) {
    $email = $_SESSION['email'];

    // Retrieve the NIM from the Mahasiswa table based on the user's email
    $sqlMahasiswa = "SELECT nim FROM Mahasiswa WHERE email = '$email'";
    $resultMahasiswa = $conn->query($sqlMahasiswa);

    // Check if the Mahasiswa data is found
    if ($resultMahasiswa->num_rows > 0) {
        $rowMahasiswa = $resultMahasiswa->fetch_assoc();
        $nim = $rowMahasiswa['nim'];

        // Query to retrieve the Penugasan data for the specific Mahasiswa
        $sqlPenugasan = "SELECT P.id_penugasan, P.id_magang, P.tgl_post, P.keterangan, M.judul, M.tempat
                        FROM Penugasan P
                        JOIN Magang M ON P.id_magang = M.id_magang
                        WHERE P.nim = '$nim' AND P.keterangan = 'Diterima'";
        $resultPenugasan = $conn->query($sqlPenugasan);

        // Check if there is Penugasan data found
        if ($resultPenugasan->num_rows > 0) {
            echo "<h2>Daftar Penugasan</h2>";
            echo "<table>";
            echo "<tr><th>Judul Lowongan</th><th>Tempat Lowongan</th><th>Tanggal Post</th><th>Keterangan</th><th>Aksi</th></tr>";

            // Display the Penugasan data in a table
            while ($rowPenugasan = $resultPenugasan->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $rowPenugasan['judul'] . "</td>";
                echo "<td>" . $rowPenugasan['tempat'] . "</td>";
                echo "<td>" . $rowPenugasan['tgl_post'] . "</td>";
                echo "<td>" . $rowPenugasan['keterangan'] . "</td>";
                echo "<td><a href='laporkan.php?id_penugasan=" . $rowPenugasan['id_penugasan'] . "'>Laporkan</a></td>";
                echo "</tr>";
            }

            echo "</table>";
        } else {
            echo "Tidak ada penugasan yang diterima.";
        }
    } else {
        echo "Data Mahasiswa tidak ditemukan.";
    }
} else {
    echo "Pengguna tidak terotentikasi.";
}

// Close the database connection
$conn->close();
?>

<?php


// Include the database connection file
include 'koneksi.php';

// Check if the user is logged in and the email data is available in the session
if (isset($_SESSION['email'])) {
    $email = $_SESSION['email'];

    // Retrieve the NIM from the Mahasiswa table based on the user's email
    $sqlMahasiswa = "SELECT nim FROM Mahasiswa WHERE email = '$email'";
    $resultMahasiswa = $conn->query($sqlMahasiswa);

    // Check if the Mahasiswa data is found
    if ($resultMahasiswa->num_rows > 0) {
        $rowMahasiswa = $resultMahasiswa->fetch_assoc();
        $nim = $rowMahasiswa['nim'];

        // Query to retrieve the Penugasan data for the specific Mahasiswa
        $sqlPenugasan = "SELECT P.id_penugasan, P.id_magang, P.tgl_post, P.keterangan, M.judul, M.tempat
                        FROM Penugasan P
                        JOIN Magang M ON P.id_magang = M.id_magang
                        WHERE P.nim = '$nim' AND P.keterangan = 'TAK Done' or P.keterangan = 'Selesai'";
        $resultPenugasan = $conn->query($sqlPenugasan);

        // Check if there is Penugasan data found
        if ($resultPenugasan->num_rows > 0) {
            echo "<h2>Daftar Laporan Yang Sudah Selesai</h2>";
            echo "<table>";
            echo "<tr><th>Judul Lowongan</th><th>Tempat Lowongan</th><th>Tanggal Post</th><th>Keterangan</th><th>Aksi</th></tr>";

            // Display the Penugasan data in a table
            while ($rowPenugasan = $resultPenugasan->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $rowPenugasan['judul'] . "</td>";
                echo "<td>" . $rowPenugasan['tempat'] . "</td>";
                echo "<td>" . $rowPenugasan['tgl_post'] . "</td>";
                echo "<td>" . $rowPenugasan['keterangan'] . "</td>";
                echo "<td><a href='detailLaporan.php?id_penugasan=" . $rowPenugasan['id_penugasan'] . "'>Detail</a></td>";
                echo "</tr>";
            }

            echo "</table>";
        } else {
            echo "Tidak ada penugasan yang diterima.";
        }
    } else {
        echo "Data Mahasiswa tidak ditemukan.";
    }
} else {
    echo "Pengguna tidak terotentikasi.";
}

// Close the database connection
$conn->close();
?>



