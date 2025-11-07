<!DOCTYPE html>
<html>
<head>
    <title>Pemberian TAK</title>
</head>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
  <link rel="stylesheet" type="text/css" href="beranda.css">
  <link rel="stylesheet" type="text/css" href="table.css">
</head>

<body>
  <nav>
    <div>
      <h2 align="center"><img src="ITSA.png" width="60" height="60"> Teknik Informatika</h2>

    </div>
    <ul>
      <li><a href="beranda.php">Beranda</a></li>
      <li><a href="Lowongan.php ">Lowongan</a></li>
      <li><a href="Laporan.php">Laporan</a></li>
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
    margin: 20px auto;
    padding: 20px;
    background-color: #fff;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    border-radius: 4px;
    text-align: center; /* Centerkan konten pada container */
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

input[type="submit"] {
    background-color: #007bff;
    color: #fff;
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
  }

  input[type="submit"]:hover {
    background-color: #0056b3;
  }
        </style>
        <div class=box>

    <h2>Pemberian TAK</h2>

    <?php
    // Memeriksa apakah ada data yang dikirim melalui metode GET
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        // Memasukkan file koneksi.php
        include 'koneksi.php';

        // Mendapatkan id_penugasan dari parameter URL
        $idPenugasan = $_GET['id_penugasan'];

        // Mengambil data penugasan berdasarkan id_penugasan
        $sqlPenugasan = "SELECT P.id_penugasan, M.judul, M.tempat, D.nama_dosen, P.tgl_post, P.keterangan, P.tak
                         FROM Penugasan P
                         JOIN Magang M ON P.id_magang = M.id_magang
                         JOIN Dosen D ON M.nip = D.nip
                         WHERE P.id_penugasan = $idPenugasan";
        $resultPenugasan = $conn->query($sqlPenugasan);

        // Memeriksa apakah data penugasan ditemukan
        if ($resultPenugasan->num_rows > 0) {
            $rowPenugasan = $resultPenugasan->fetch_assoc();
            $idPenugasan = $rowPenugasan['id_penugasan'];
            $judul = $rowPenugasan['judul'];
            $tempat = $rowPenugasan['tempat'];
            $namaDosen = $rowPenugasan['nama_dosen'];
            $tglPost = $rowPenugasan['tgl_post'];
            $keterangan = $rowPenugasan['keterangan'];
            $tak = $rowPenugasan['tak'];

            // Menampilkan detail penugasan
            echo "<p><strong>Judul Lowongan:</strong> $judul</p>";
            echo "<p><strong>Tempat Lowongan:</strong> $tempat</p>";
            echo "<p><strong>Nama Dosen:</strong> $namaDosen</p>";
            echo "<p><strong>Tanggal Post:</strong> $tglPost</p>";
            echo "<p><strong>Keterangan:</strong> $keterangan</p>";

            // Memeriksa apakah TAK sudah diberikan
            if ($keterangan == 'TAK Done') {
                echo "<p><strong>Status:</strong> TAK sudah diberikan</p>";
                echo "<p><strong>Jumlah TAK:</strong> $tak</p>";
            } else {
                // Tampilkan formulir pemberian TAK
                echo "<form action='' method='POST'>";
                echo "<input type='hidden' name='id_penugasan' value='$idPenugasan'>";
                echo "<label for='tak'>Jumlah TAK</label>";
                echo "<br>";
                echo "<input type='number' id='tak' name='tak' required>";
                echo "<br>";
                echo "<br>";

                echo "<input type='submit' value='Submit'>";
                echo "</form>";
            }
        } else {
            echo "Data penugasan tidak ditemukan.";
        }

        // Menutup koneksi database
        $conn->close();
    }

    // Memeriksa apakah ada data yang dikirim melalui metode POST
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Memasukkan file koneksi.php
        include 'koneksi.php';

        // Mendapatkan nilai inputan TAK dan id_penugasan
        $tak = $_POST['tak'];
        $idPenugasan = $_POST['id_penugasan'];

        // Memeriksa apakah inputan TAK memiliki nilai
        if (!empty($tak)) {
            // Mengupdate kolom tak pada tabel Penugasan
            $sqlUpdateTak = "UPDATE Penugasan SET tak = $tak, keterangan = 'TAK Done' WHERE id_penugasan = $idPenugasan";
            if ($conn->query($sqlUpdateTak) === TRUE) {
                echo "Jumlah TAK berhasil diperbarui.";

                // Mengupdate kolom jum_tak pada tabel Mahasiswa
                $sqlUpdateJumTak = "UPDATE Mahasiswa SET jum_tak = jum_tak + $tak WHERE nim IN (SELECT nim FROM Penugasan WHERE id_penugasan = $idPenugasan)";
                if ($conn->query($sqlUpdateJumTak) === TRUE) {
                    echo "Jumlah TAK pada Mahasiswa berhasil diperbarui.";
                } else {
                    echo "Terjadi kesalahan: " . $conn->error;
                }
            } else {
                echo "Terjadi kesalahan: " . $conn->error;
            }
        } else {
            echo "Mohon isi inputan TAK.";
        }

        // Menutup koneksi database
        $conn->close();
        header('Location: Lowongan.php');
        exit();
    }
    ?>
    </div>

</body>
</html>
