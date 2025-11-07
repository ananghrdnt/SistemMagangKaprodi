<!DOCTYPE html>
<html>
<head>
  <title>Dasboard Kaprodi</title>
  <link rel="stylesheet" type="text/css" href="beranda.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
</head>
<body>

<style>
     <style>
    body {
      font-family: "Arial", sans-serif;
      line-height: 1.6;
      margin: 0;
      padding: 0;
    }

    nav {
      background-color: #333;
      color: #664229f;
      padding: 1rem;
      text-align: center;
    }

    nav h2 {
      margin: 0;
    }

    nav ul {
      list-style: none;
      padding: 0;
      margin: 1rem 0;
    }

    nav ul li {
      display: inline-block;
      margin: 0 10px;
    }

    nav ul li a {
      color: #fff;
      text-decoration: none;
      padding: 5px 10px;
      border-radius: 5px;
      transition: background-color 0.3s ease;
    }

    nav ul li a:hover {
      background-color: #555;
    }

    .container {
      padding: 1rem;
    }

    .centered {
      text-align: center;
    }

    .data-heading {
      font-family: "Helvetica", sans-serif;
      font-weight: bold;
      font-size: 28px;
      margin-top: 20px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th, td {
      padding: 10px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }

    th {
      background-color: #f2f2f2;
    }

    .logout-btn {
      background-color: #d9534f;
      color: #fff;
      padding: 8px 15px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

    .logout-btn:hover {
      background-color: #c9302c;
    }
  </style>

<nav>
    <div>
      <h2 align="center"><img src="ITSA.png" width="60" height="60"> Teknik Informatika</h2>
    </div>
    <ul>
      <li><a href="dashboardK.php">Beranda</a></li>
      <li><a href="lowonganK.php ">Lowongan</a></li>
      <li><a href="approval.php">Approval</a></li>
      <li><a href="laporanK.php">Laporan</a></li>

      <button type="button" class="btn btn-danger">Logout</button>
    </ul>
  </nav>

<!-- Isi konten halaman -->
<div class="container">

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
    echo "<div class='welcome-msg alert alert-success'>Selamat datang, Dosen " . $nama_dosen . "</div>";
  } 
// Memeriksa apakah pengguna ditemukan di tabel Mahasiswa
elseif ($resultMahasiswa->num_rows > 0) {
    $row = $resultMahasiswa->fetch_assoc();
    $nama_mahasiswa = $row['nama_mahasiswa'];

    // Menampilkan nama mahasiswa yang sedang login
    echo "<div class='welcome-msg alert alert-success'>Selamat datang, Mahasiswa " . $nama_mahasiswa . "</div>";
  } else {
    echo "Pengguna tidak ditemukan.";
}

// Menutup koneksi database
$conn->close();

?>


<h1 class="centered data-heading">Data Magang</h1>
  
  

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
</div>
</body>
</html>