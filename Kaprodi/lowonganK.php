<!DOCTYPE html>
<html>

<head>
  <title>Input lowongan</title>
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
  <div class="container">

  <button onclick="location.href='insertLowongan.php'" class="btn btn-primary">Tambah Lowongan</button>
  <button onclick="location.href='insertTAK.php'" class="btn btn-primary">Tambah TAK </button>


  <h1 class="centered data-heading">Data Magang</h1>
  <style>
  .btn-terima, .btn-tolak {
    background-color: #007bff;
    color: #fff;
    border: none;
    border-radius: 5px;
    padding: 5px 10px;
    cursor: pointer;
  }

  /* Style for the "Hapus" button */
  .btn-hapus {
    background-color: #dc3545;
    color: #fff;
    border: none;
    border-radius: 5px;
    padding: 5px 10px;
    cursor: pointer;
  }
</style>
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

        $sqlPenugasan = "SELECT P.id_penugasan, P.nim, P.tgl_post, P.keterangan, M.judul, M.tempat, Mahasiswa.nama_mahasiswa
                FROM Penugasan P
                JOIN Magang M ON P.id_magang = M.id_magang
                JOIN Mahasiswa ON P.nim = Mahasiswa.nim
                WHERE M.nip = '$nip' AND P.keterangan != 'Selesai' and P.Keterangan != 'TAK Done'";
$resultPenugasan = $conn->query($sqlPenugasan);

// Check if there is Penugasan data found
if ($resultPenugasan->num_rows > 0) {
    echo "<h1 class='centered data-heading'>Data Penugasan</h1>";
    echo "<table>";
    echo "<tr><th style='display:none;'>ID Penugasan</th><th>NIM</th><th>Nama Mahasiswa</th><th>Judul Lowongan</th><th>Tempat Lowongan</th><th>Tanggal Post</th><th>Keterangan</th><th>Aksi</th></tr>";

    // Display the Penugasan data in a table
    while ($rowPenugasan = $resultPenugasan->fetch_assoc()) {
        echo "<tr>";
        echo "<td style='display:none;'>" . $rowPenugasan['id_penugasan'] . "</td>";
        echo "<td>" . $rowPenugasan['nim'] . "</td>";
        echo "<td>" . $rowPenugasan['nama_mahasiswa'] . "</td>";
        echo "<td>" . $rowPenugasan['judul'] . "</td>";
        echo "<td>" . $rowPenugasan['tempat'] . "</td>";
        echo "<td>" . $rowPenugasan['tgl_post'] . "</td>";
        echo "<td>" . $rowPenugasan['keterangan'] . "</td>";

        // Check if the keterangan is "Diterima"
        if ($rowPenugasan['keterangan'] == "Diterima") {
            echo "<td><button  class='btn-hapus' onclick=\"hapusPenugasan(" . $rowPenugasan['id_penugasan'] . ")\">Hapus</button></td>";
        } else {
            echo "<td><button class='btn-terima' onclick=\"terimaPenugasan(" . $rowPenugasan['id_penugasan'] . ")\">Terima</button> <button class='btn-hapus' onclick=\"tolakPenugasan(" . $rowPenugasan['id_penugasan'] . ")\">Tolak</button></td>";
        }
        
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "Tidak ada data Penugasan yang tersedia.";
}
    }
  }

// Close the database connection
$conn->close();
?>

<script>
    function terimaPenugasan(id_penugasan) {
        if (confirm('Apakah Anda yakin untuk menerima Penugasan?')) {
            window.location.href = 'terima.php?id_penugasan=' + id_penugasan;
        }
    }

    function tolakPenugasan(id_penugasan) {
        if (confirm('Apakah Anda yakin untuk menolak Penugasan?')) {
            window.location.href = 'tolak.php?id_penugasan=' + id_penugasan;
        }
    }

    function hapusPenugasan(id_penugasan) {
        if (confirm('Apakah Anda yakin untuk menghapus Penugasan?')) {
            window.location.href = 'tolak.php?id_penugasan=' + id_penugasan;
        }
    }
    
</script>
</div>
</body>
</html>