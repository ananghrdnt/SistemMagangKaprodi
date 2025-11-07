<!DOCTYPE html>
<html>
<head>
  <title>Laporkan Penugasan</title>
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
      <li><a href="lowonganM.php">Lowongan</a></li>
      <li><a href="laporanM.php">Laporan</a></li>

      <button type="button" class="btn btn-danger" onclick="window.location.href = '../login.php';">Logout</button>
    </ul>
  </nav>

  <?php
// Memasukkan file koneksi.php
include 'koneksi.php';

// Mengecek apakah parameter id_penugasan tersedia
if (isset($_GET['id_penugasan'])) {
    $id_penugasan = $_GET['id_penugasan'];

    // Query SQL untuk mengambil data penugasan berdasarkan id_penugasan
    $sqlPenugasan = "SELECT * FROM Penugasan WHERE id_penugasan = '$id_penugasan'";
    $resultPenugasan = $conn->query($sqlPenugasan);

    // Memeriksa apakah penugasan ditemukan
    if ($resultPenugasan->num_rows > 0) {
        $rowPenugasan = $resultPenugasan->fetch_assoc();

        // Menangani pengiriman laporan
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Mendapatkan tanggal saat ini
            $tgl_lapor = date("Y-m-d");

            // Mendapatkan NIM dari penugasan
            $nim = $rowPenugasan['nim'];

            // Mendapatkan deskripsi laporan dari inputan
            $deskripsi = $_POST['deskripsi'];

            // Menyimpan data laporan ke dalam tabel laporan_progres
            $sqlInsert = "INSERT INTO laporan_progres (nim, deskripsi, tgl_lapor, id_penugasan) VALUES ('$nim', '$deskripsi', '$tgl_lapor', '$id_penugasan')";
            if ($conn->query($sqlInsert) === TRUE) {
                echo "<h2>Laporkan Penugasan</h2>";
                echo "<p>Laporan berhasil dikirim pada tanggal " . $tgl_lapor . ".</p>";
            } else {
                echo "Terjadi kesalahan dalam penyimpanan laporan: " . $conn->error;
            }
        } else {
            // Menampilkan formulir laporan
            echo "<h2>Laporkan Penugasan</h2>";
            echo "<form action='laporkan.php?id_penugasan=" . $id_penugasan . "' method='POST'>";
            echo "<label for='deskripsi'>Deskripsi:</label>";
            echo "<textarea id='deskripsi' name='deskripsi' rows='4' cols='50' required></textarea>";
            echo "<br><br>";
            echo "<input type='submit' value='Submit'>";
            echo "</form>";
        }
    } else {
        echo "Penugasan tidak ditemukan.";
    }
} else {
    echo "Parameter id_penugasan tidak tersedia.";
}

// Menutup koneksi database
$conn->close();
?>


