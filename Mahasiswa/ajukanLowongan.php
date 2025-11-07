<head>
  <title>Ajukan Lowongan</title>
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
      <li><a href="dashboardM.php">Beranda</a></li>
      <li><a href="lowonganM.php ">Lowongan</a></li>
      <li><a href="laporanM.php">Laporan</a></li>

      <button type="button" class="btn btn-danger" onclick="window.location.href = '../login.php';">Logout</button>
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
        </style>
</html>
<div class="box">
<?php
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    // Mengambil ID lowongan dari parameter URL
    $idMagang = $_GET['id'];

    // Memasukkan file koneksi.php
    include 'koneksi.php';

    // Query SQL untuk mengambil data lowongan berdasarkan ID
    $sql = "SELECT M.id_magang, M.judul, M.tempat, M.status, M.kuota, M.tgl_mulai, M.tgl_akhir, M.TAK, D.nama_dosen
            FROM Magang M
            JOIN Dosen D ON M.nip = D.nip
            WHERE M.id_magang = '$idMagang'";
    $result = $conn->query($sql);   

    // Memeriksa apakah lowongan ditemukan
    if ($result->num_rows > 0) {
        // Memperoleh data lowongan dari hasil query
        $row = $result->fetch_assoc();
        $judul = $row['judul'];
        $tempat = $row['tempat'];
        $status = $row['status'];
        $kuota = $row['kuota'];
        $tglMulai = $row['tgl_mulai'];
        $tglAkhir = $row['tgl_akhir'];
        $tak = $row['TAK'];
        $nama_dosen = $row['nama_dosen'];

        // Menampilkan informasi lowongan yang di-OPEN
        echo "<h2>Ajukan Lowongan</h2>";
        echo "<p>Judul: $judul</p>";
        echo "<p>Tempat: $tempat</p>";
        echo "<p>Status: $status</p>";
        echo "<p>Kuota: $kuota</p>";
        echo "<p>Tanggal Mulai: $tglMulai</p>";
        echo "<p>Tanggal Akhir: $tglAkhir</p>";
        echo "<p>Jumlah TAK: $tak</p>";
        echo "<p>Nama Pembuat: $nama_dosen</p>";

        echo "<button onclick=\"confirmAjukan($idMagang)\">Ajukan</button>";

        // Script JavaScript untuk konfirmasi ajukan
        echo "<script>
                function confirmAjukan(idMagang) {
                    if (confirm('Apakah Anda yakin untuk mengajukan Magang?')) {
                        // Jika memilih Ya, redirect ke diaju.php
                        window.location.href = 'diaju.php?id=' + idMagang;
                    } else {
                        // Jika memilih Tidak, tidak ada tindakan
                    }
                }
            </script>";
    }
        
    // Menutup koneksi database
    $conn->close();
} else {
    echo "Akses tidak valid.";
}
?>
  </div>
