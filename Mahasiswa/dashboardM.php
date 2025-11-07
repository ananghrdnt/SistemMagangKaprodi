<!DOCTYPE html>
<html>
<head>
  <title>Dasboard Mahasiswa</title>
  <link rel="stylesheet" type="text/css" href="beranda.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
</head>
<body>
<nav>
    <div>
      <h2 align="center"><img src=
      "ITSA.png" width="60" height="60"> Teknik Informatika</h2>
    </div>
    <ul>
      <li><a href="dashboardM.php">Beranda</a></li>
      <li><a href="lowonganM.php ">Lowongan</a></li>
      <li><a href="laporanM.php">Laporan</a></li>

      <button type="button" class="btn btn-danger" onclick="window.location.href = '../login.php';">Logout</button>
    </ul>
  </nav>

  
  <?php
session_start();

// Mengakses nilai email yang sedang login
$email = $_SESSION['email'];

// Koneksi ke database
$host = "localhost";
$username = "root";
$password = "";
$database = "sismapro";

$conn = mysqli_connect($host, $username, $password, $database);
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Query SQL untuk memeriksa keberadaan pengguna dengan email yang sesuai di tabel Dosen
$sqlDosen = "SELECT * FROM Dosen WHERE email = '$email'";
$resultDosen = $conn->query($sqlDosen);

// Query SQL untuk memeriksa keberadaan pengguna dengan email yang sesuai di tabel Mahasiswa
$sqlMahasiswa = "SELECT * FROM Mahasiswa WHERE email = '$email'";
$resultMahasiswa = $conn->query($sqlMahasiswa);

// Memeriksa apakah pengguna ditemukan di tabel Dosen
if ($resultDosen->num_rows > 0) {
    $row = $resultDosen->fetch_assoc();
    $nama_dosen = $row['nama_dosen'];

    // Menampilkan nama dosen yang sedang login
    echo "Selamat datang, Dosen " . $nama_dosen;
} 
// Memeriksa apakah pengguna ditemukan di tabel Mahasiswa
elseif ($resultMahasiswa->num_rows > 0) {
    $row = $resultMahasiswa->fetch_assoc();
    $nama_mahasiswa = $row['nama_mahasiswa'];

    // Menampilkan nama mahasiswa yang sedang login
    echo "Selamat datang, Mahasiswa " . $nama_mahasiswa;
} else {
    echo "Pengguna tidak ditemukan.";
}
?>

  <h1>Data Magang</h1>
  
  <?php
// Memasukkan file koneksi.php
include 'koneksi.php';

// Query SQL untuk mengambil data lowongan dengan status "Approved" dan tidak memiliki keterangan penugasan "TAK Done" sama dengan atau lebih dari kuota
$sqlMagang = "SELECT M.id_magang, M.judul, M.tempat, M.status, M.kuota, M.tgl_mulai, M.tgl_akhir, M.TAK, D.nama_dosen
              FROM Magang M
              JOIN Dosen D ON M.nip = D.nip
              WHERE M.status = 'Approved'
              AND NOT EXISTS (
                  SELECT *
                  FROM Penugasan P
                  WHERE P.id_magang = M.id_magang
                  AND P.keterangan = 'TAK Done'
                  HAVING COUNT(*) >= M.kuota
              )";
$resultMagang = $conn->query($sqlMagang);

// Memeriksa apakah ada data lowongan yang ditemukan
if ($resultMagang) {
    $row_count = $resultMagang->num_rows;

    if ($row_count > 0) {
    
        echo "<table>";
        echo "<tr><th>Judul</th><th>Tempat</th><th>Status</th><th>Kuota</th><th>Tanggal Mulai</th><th>Tanggal Akhir</th><th>Jumlah TAK</th><th>Nama Dosen</th></tr>";

        // Menampilkan data lowongan dengan status "Approved" dan tidak memiliki keterangan penugasan "TAK Done" sama dengan atau lebih dari kuota ke dalam tabel
        while ($row = $resultMagang->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['judul'] . "</td>";
            echo "<td>" . $row['tempat'] . "</td>";
            echo "<td>" . $row['status'] . "</td>";
            echo "<td>" . $row['kuota'] . "</td>";
            echo "<td>" . $row['tgl_mulai'] . "</td>";
            echo "<td>" . $row['tgl_akhir'] . "</td>";
            echo "<td>" . $row['TAK'] . "</td>";
            echo "<td>" . $row['nama_dosen'] . "</td>";
            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "Tidak ada data lowongan yang telah di 'Approved' atau telah mencapai kuota.";
    }
} else {
    echo "Query error: " . $conn->error;
}

// Menutup koneksi database
$conn->close();
?>



<?php
// Memeriksa apakah sesi email telah ada
if (isset($_SESSION['email'])) {
    // Mengambil email dari sesi yang sedang login
    $email = $_SESSION['email'];

    // Memasukkan file koneksi.php
    include 'koneksi.php';

    // Query SQL untuk mengambil data penugasan yang sudah selesai berdasarkan email mahasiswa
    $sqlPenugasan = "SELECT P.id_penugasan, M.judul, M.tempat, D.nama_dosen, P.tak, P.tgl_post, P.keterangan
                     FROM Penugasan P
                     JOIN Magang M ON P.id_magang = M.id_magang
                     JOIN Dosen D ON M.nip = D.nip
                     JOIN Mahasiswa Mhs ON P.nim = Mhs.nim
                     WHERE P.keterangan = 'TAK Done' AND Mhs.email = '$email'";
    $resultPenugasan = $conn->query($sqlPenugasan);

    // Memeriksa apakah ada data penugasan yang sudah selesai
    if ($resultPenugasan->num_rows > 0) {
        echo "<h2>Penugasan Yang Sudah Diberi TAK</h2>";
        echo "<table>";
        echo "<tr><th>Judul</th><th>Tempat</th><th>Pemberi Lowongan</th><th>Jumlah TAK</th><th>Keterangan</th></tr>";

        // Menampilkan data penugasan yang sudah selesai ke dalam tabel
        while ($rowPenugasan = $resultPenugasan->fetch_assoc()) {
            echo "<tr>";
            echo "<td style='display:none;'>" . $rowPenugasan['id_penugasan'] . "</td>";
            echo "<td>" . $rowPenugasan['judul'] . "</td>";
            echo "<td>" . $rowPenugasan['tempat'] . "</td>";
            echo "<td>" . $rowPenugasan['nama_dosen'] . "</td>";
            echo "<td>" . $rowPenugasan['tak'] . "</td>";
            echo "<td>" . $rowPenugasan['keterangan'] . "</td>";
            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "Tidak ada penugasan yang sudah selesai.";
    }

    // Menutup koneksi database
    $conn->close();
} else {
    echo "Sesi email tidak ditemukan.";
}
?>





