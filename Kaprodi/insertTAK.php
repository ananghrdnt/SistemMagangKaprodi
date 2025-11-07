<!DOCTYPE html>
<html>

<head>
  <title>Input TAK</title>
  <link rel="stylesheet" type="text/css" href="beranda.css">
  <link rel="stylesheet" type="text/css" href="table.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
</head>
<body>
<nav>
    <div>
      <h2 align="center"><img src="ITSA.png" width="60" height="60"> Teknik Informatika</h2>
    </div>
    <ul>
    <li><a href="dashboardK.php">Beranda</a></li>
      <li><a href="lowonganK.php">Lowongan</a></li>
      <li><a href="approval.php">Approval</a></li>
      <li><a href="laporanK.php">Laporan</a></li>
      <button type="button" class="btn btn-danger">Logout</button>
    </ul>
  </nav>

  <style>
  /* Style for the "Beri TAK" link */
  .btn-beri-tak {
    display: inline-block;
    padding: 8px 12px;
    background-color: #007bff;
    color: #fff;
    text-decoration: none;
    border: none;
    border-radius: 5px;
    cursor: pointer;
  }
</style>

  <div class="container">

<?php
session_start(); // Start the session

// Include the database connection file
include 'koneksi.php';

// Check if the user is logged in and the email data is available in the session
if (isset($_SESSION['email'])) {
    $email = $_SESSION['email'];

    // Retrieve the NIP from the Dosen table based on the user's email
    $sqlDosen = "SELECT nip FROM Dosen WHERE email = '$email'";
    $resultDosen = $conn->query($sqlDosen);

    // Check if the Dosen data is found
    if ($resultDosen->num_rows > 0) {
        $rowDosen = $resultDosen->fetch_assoc();
        $nip = $rowDosen['nip'];

        // Retrieve the completed Penugasan data
        $sqlPenugasanSelesai = "SELECT P.id_penugasan, P.nim, P.tgl_post, P.keterangan, M.judul, M.tempat, Mahasiswa.nama_mahasiswa
            FROM Penugasan P
            JOIN Magang M ON P.id_magang = M.id_magang
            JOIN Mahasiswa ON P.nim = Mahasiswa.nim
            WHERE M.nip = '$nip' AND P.keterangan = 'Selesai'";
        $resultPenugasanSelesai = $conn->query($sqlPenugasanSelesai);

        // Check if there is completed Penugasan data found
        if ($resultPenugasanSelesai->num_rows > 0) {
            echo "<h2>Data Penugasan Selesai</h2>";
            echo "<table>";
            echo "<tr><th style='display:none;'>ID Penugasan</th><th>NIM</th><th>Nama Mahasiswa</th><th>Judul Lowongan</th><th>Tempat Lowongan</th><th>Tanggal Post</th><th>Keterangan</th><th>TAK</th></tr>";

            // Display the completed Penugasan data in a table
            while ($rowPenugasanSelesai = $resultPenugasanSelesai->fetch_assoc()) {
                echo "<tr>";
                echo "<td style='display:none;'>" . $rowPenugasanSelesai['id_penugasan'] . "</td>";
                echo "<td>" . $rowPenugasanSelesai['nim'] . "</td>";
                echo "<td>" . $rowPenugasanSelesai['nama_mahasiswa'] . "</td>";
                echo "<td>" . $rowPenugasanSelesai['judul'] . "</td>";
                echo "<td>" . $rowPenugasanSelesai['tempat'] . "</td>";
                echo "<td>" . $rowPenugasanSelesai['tgl_post'] . "</td>";
                echo "<td>" . $rowPenugasanSelesai['keterangan'] . "</td>";
                echo "<td><a class='btn-beri-tak' href='pemberian_tak.php?id_penugasan=" . $rowPenugasanSelesai['id_penugasan'] . "'>Beri TAK</a></td>";
                echo "</tr>";
            }

            echo "</table>";
        } else {
            echo "Tidak ada data Penugasan yang selesai.";
        }

        // Retrieve all lowongan data created by the dosen
        $sqlLowongan = "SELECT id_magang, judul, tempat, kuota FROM Magang WHERE nip = '$nip'";
        $resultLowongan = $conn->query($sqlLowongan);

        
    }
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

    // Retrieve the NIP from the Dosen table based on the user's email
    $sqlDosen = "SELECT nip FROM Dosen WHERE email = '$email'";
    $resultDosen = $conn->query($sqlDosen);

    // Check if the Dosen data is found
    if ($resultDosen->num_rows > 0) {
        $rowDosen = $resultDosen->fetch_assoc();
        $nip = $rowDosen['nip'];

        // Retrieve the completed Penugasan data
        $sqlPenugasanSelesai = "SELECT P.id_penugasan, P.nim, P.tgl_post, P.keterangan, M.judul, M.tempat, Mahasiswa.nama_mahasiswa, p.tak
            FROM Penugasan P
            JOIN Magang M ON P.id_magang = M.id_magang
            JOIN Mahasiswa ON P.nim = Mahasiswa.nim
            WHERE M.nip = '$nip' AND P.keterangan = 'TAK Done'";
        $resultPenugasanSelesai = $conn->query($sqlPenugasanSelesai);

        // Check if there is completed Penugasan data found
        if ($resultPenugasanSelesai->num_rows > 0) {
            echo "<h2>Data Penugasan Yang Sudah Diberi TAK</h2>";
            echo "<table>";
            echo "<tr><th style='display:none;'>ID Penugasan</th><th>NIM</th><th>Nama Mahasiswa</th><th>Judul Lowongan</th><th>Tempat Lowongan</th><th>Tanggal Post</th><th>Keterangan</th><th>TAK</th></tr>";

            // Display the completed Penugasan data in a table
            while ($rowPenugasanSelesai = $resultPenugasanSelesai->fetch_assoc()) {
                echo "<tr>";
                echo "<td style='display:none;'>" . $rowPenugasanSelesai['id_penugasan'] . "</td>";
                echo "<td>" . $rowPenugasanSelesai['nim'] . "</td>";
                echo "<td>" . $rowPenugasanSelesai['nama_mahasiswa'] . "</td>";
                echo "<td>" . $rowPenugasanSelesai['judul'] . "</td>";
                echo "<td>" . $rowPenugasanSelesai['tempat'] . "</td>";
                echo "<td>" . $rowPenugasanSelesai['tgl_post'] . "</td>";
                echo "<td>" . $rowPenugasanSelesai['keterangan'] . "</td>";
                echo "<td>" . $rowPenugasanSelesai['tak'] . "</td>";
                echo "</tr>";
            }

            echo "</table>";
        } else {
            echo "Tidak ada data Penugasan yang selesai.";
        }

        // Retrieve all lowongan data created by the dosen
        
    }
}

// Close the database connection
$conn->close();
?>

</div>