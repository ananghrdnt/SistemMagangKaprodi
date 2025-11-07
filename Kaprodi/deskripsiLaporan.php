<!DOCTYPE html>
<html>
<head>
  <title>Deskripsi Laporan</title>
  <link rel="stylesheet" type="text/css" href="beranda.css">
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
/* beranda.css */
body {
  font-family: Arial, sans-serif;
  background-color: #f2f2f2;
  margin: 0;
  padding: 0;
}
/* beranda.css */
/* ... Gaya CSS sebelumnya ... */

/* Gaya kotak di sekitar konten */
.box {
  max-width: 600px;
  margin: 20px auto; /* Memberi jarak antara box dengan elemen lain */
  padding: 20px;
  background-color: #fff;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  border-radius: 4px;
  text-align: left; /* Konten disusun sejajar di sebelah kiri */
}

/* Gaya untuk setiap baris */
.box p {
  margin: 5px 0;
  text-align: left; /* Konten paragraf disusun sejajar di sebelah kiri */
}

nav {
  background-color: #333;
  color: #fff;
  padding: 10px;
  text-align: center; /* Centerkan konten pada navbar */
}

nav h2 {
  margin: 0;
  padding: 0;
  font-size: 24px;
}

nav ul {
  list-style: none;
  padding: 0;
  margin: 0;
  display: flex;
  justify-content: space-around;
}

nav ul li {
  margin: 0;
}

nav ul li a {
  color: #fff;
  text-decoration: none;
  padding: 10px;
}

nav ul li a:hover {
  background-color: #555;
  border-radius: 4px;
}

h2 {
  margin-top: 20px;
  text-align: center; /* Centerkan judul */
}

p {
  margin: 5px 0;
  text-align: center; /* Centerkan konten paragraf */
}

button {
  background-color: #4CAF50;
  color: #fff;
  padding: 10px 20px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  display: block; /* Mendapatkan surat tombol */
  margin: 0 auto; /* Centerkan tombol */
}

button:hover {
  background-color: #45a049;
}

/* Tambahkan gaya khusus untuk tombol ajukan */
button.confirm-button {
  background-color: #f44336;
}

button.confirm-button:hover {
  background-color: #d32f2f;
}

.container {
  max-width: 600px;
  margin: 0 auto;
  padding: 20px;
  background-color: #fff;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  border-radius: 4px;
  text-align: center; /* Centerkan konten pada container */
}

/* Gaya tombol "OPEN" */
a.open-button {
  display: inline-block;
  padding: 8px 20px;
  background-color: #4CAF50;
  color: white;
  text-align: center;
  text-decoration: none;
  font-size: 16px;
  border-radius: 4px;
  margin: 0 auto; /* Centerkan tombol */
}

a.open-button:hover {
  background-color: #45a049;
}

.blue-button {
        display: inline-block;
        padding: 8px 20px;
        background-color: #007bff;
        color: white;
        text-align: center;
        text-decoration: none;
        font-size: 16px;
        border-radius: 4px;
    }

    .blue-button:hover {
        background-color: #0056b3;
    }
        </style>
        <div class=box>

  <?php
  // Memeriksa apakah parameter "id_laporan" tersedia
  if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id_laporan'])) {
      // Mengambil ID laporan dari parameter URL
      $id_laporan = $_GET['id_laporan'];

      // Memasukkan file koneksi.php
      include 'koneksi.php';

      // Query SQL untuk mengambil data laporan_progres berdasarkan id_laporan
      $sqlLaporan = "SELECT LP.deskripsi, P.keterangan
                     FROM laporan_progres LP
                     JOIN Penugasan P ON LP.id_penugasan = P.id_penugasan
                     WHERE LP.id_laporan = '$id_laporan'";
      $resultLaporan = $conn->query($sqlLaporan);

      // Memeriksa apakah data laporan_progres ditemukan
      if ($resultLaporan->num_rows > 0) {
          $rowLaporan = $resultLaporan->fetch_assoc();
          $deskripsi = $rowLaporan['deskripsi'];
          $keterangan = $rowLaporan['keterangan'];

          // Menampilkan deskripsi laporan
          echo "<h2>Deskripsi Laporan</h2>";
          echo "<p style='text-align: center'>$deskripsi</p>";

          if ($keterangan == "Selesai" || $keterangan == "TAK Done" ) {
            echo "<p style='text-align: center; color: green;'>Magang ini telah selesai</p>";
          } else {
              echo "<button class='blue-btn' onclick=\"confirmMagangSelesai($id_laporan)\">Magang Selesai</button>";
          }

          // Script JavaScript untuk konfirmasi magang selesai
          echo "<script>
                  function confirmMagangSelesai(id_laporan) {
                      if (confirm('Apakah Anda yakin mahasiswa ini telah selesai magang?')) {
                          // Jika memilih Ya, tampilkan alert
                          alert('Mahasiswa telah menyelesaikan magang.');

                          // Redirect ke laman selesai.php
                          window.location.href = 'selesai.php?id_laporan=' + id_laporan;
                      } else {
                          // Jika memilih Tidak, tidak ada tindakan
                      }
                  }
              </script>";
      } else {
          echo "Data laporan tidak ditemukan.";
      }

      // Menutup koneksi database
      $conn->close();
  } else {
      echo "Parameter id_laporan tidak tersedia.";
  }
  ?>
  </div>
</body>
</html>