<head>
  <title>Detail Lowongan</title>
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

        // Check if the id_penugasan is provided in the URL
        if (isset($_GET['id_penugasan'])) {
            $id_penugasan = $_GET['id_penugasan'];

            // Query to retrieve the Laporan data for the specific id_penugasan and join with Penugasan and Dosen table
            $sqlLaporan = "SELECT LP.deskripsi, D.nama_dosen, LP.tgl_lapor
                           FROM Laporan_progres LP
                           JOIN Penugasan P ON LP.id_penugasan = P.id_penugasan
                           JOIN Dosen D ON P.nip = D.nip
                           WHERE LP.id_penugasan = '$id_penugasan'";
            $resultLaporan = $conn->query($sqlLaporan);
?>
<div class=box>
    <?php
            // Check if the query executed successfully
            if ($resultLaporan) {
                // Check if there is Laporan data found
                if ($resultLaporan->num_rows > 0) {
                    $rowLaporan = $resultLaporan->fetch_assoc();

                    echo "<h2>Detail Laporan</h2>";
                    echo "<p><strong>Nama Dosen:</strong> " . $rowLaporan['nama_dosen'] . "</p>";
                    echo "<p><strong>Tanggal Post:</strong> " . $rowLaporan['tgl_lapor'] . "</p>";
                    ?>
                    <br>
                    <br>
                    <?php
                    echo "<p style='text-align: center;'><strong>Deskripsi</strong> </p>";
                    echo "<p style='text-align: center;'>" . $rowLaporan['deskripsi'] . "</p>";
                } else {
                    echo "Laporan tidak ditemukan.";
                }
            } else {
                echo "Query error: " . $conn->error;
            }
        } else {
            echo "ID Penugasan tidak diberikan.";
        }
    } else {
        echo "Data Mahasiswa tidak ditemukan.";
    }
} else {
    echo "Pengguna tidak terotentikasi.";
}
?>
</div>
<?php
// Close the database connection
$conn->close();
?>