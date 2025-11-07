<!DOCTYPE html>
<html>

<head>
  <title>Input lowongan</title>
  <link rel="stylesheet" type="text/css" href="beranda.css">
  <link rel="stylesheet" type="text/css" href="insert.css">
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
      <li><a href="lowonganK.php ">Lowongan</a></li>
      <li><a href="approval.php">Approval</a></li>
      <li><a href="laporanK.php">Laporan</a></li>

      <button type="button" class="btn btn-danger">Logout</button>
    </ul>
  </nav>

  <div class="container">
    <div class="login form">
      <header>Input Lowongan</header>

      <form action="" method="POST" onsubmit="return confirmSubmit()">

      <div class="left-inputs">
  <label for="judul">Judul:</label>
  <input type="text" id="judul" name="judul" placeholder="Judul" required>

  <label for="tempat">Tempat:</label>
  <input type="text" id="tempat" name="tempat" placeholder="Tempat" required>

  <div class="row">
    <div class="col">
      <label for="tgl_mulai">Mulai Magang:</label>
      <input type="date" id="tgl_mulai" name="tgl_mulai" placeholder="tgl_mulai" required>
    </div>
    <div class="col">
      <label for="tgl_akhir">Akhir Magang:</label>
      <input type="date" id="tgl_akhir" name="tgl_akhir" placeholder="tgl_akhir" required>
    </div>
  </div>

  <label for="kuota">Kuota:</label>
  <input type="number" id="kuota" name="kuota" placeholder="Kuota" required>

  <label for="tak">Jumlah TAK:</label>
  <input type="number" id="tak" name="tak" placeholder="Jumlah TAK" required>

  <input type="submit" value="Submit">

      </form>
    </div>
  </div>

  <script>
    function confirmSubmit() {
      return confirm("Apakah Anda yakin ingin menginputkan lowongan?");
    }
  </script>

</body>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Mengambil data yang diperlukan dari form
    $judul = $_POST['judul'];
    $tempat = $_POST['tempat'];
    $kuota = $_POST['kuota'];
    $tgl_mulai = $_POST['tgl_mulai'];
    $tgl_akhir = $_POST['tgl_akhir'];
    $tak = $_POST['tak'];

    // Memasukkan file koneksi.php
    include 'koneksi.php';

    // Mengakses nilai email yang sedang login
    session_start();
    $email = $_SESSION['email'];

    // Query SQL untuk memeriksa keberadaan pengguna dengan email yang sesuai di tabel Dosen
    $sqlDosen = "SELECT * FROM Dosen WHERE email = '$email'";
    $resultDosen = $conn->query($sqlDosen);

    // Memeriksa apakah pengguna ditemukan di tabel Dosen
    if ($resultDosen->num_rows > 0) {
        $rowDosen = $resultDosen->fetch_assoc();
        $nip_pengguna = $rowDosen['nip'];

        // Query SQL untuk menyimpan data ke tabel Magang dengan NIP sebagai foreign key
        $sql = "INSERT INTO Magang (judul, tempat, status, kuota, tgl_mulai, tgl_akhir, tak, nip)
                VALUES ('$judul', '$tempat', 'Not Approved', '$kuota', '$tgl_mulai', '$tgl_akhir', '$tak', '$nip_pengguna')";

        // Menjalankan query
        if ($conn->query($sql) === TRUE) {
            echo "Data berhasil disimpan ke tabel Magang.";
            header('location: beranda.php');
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    } else {
        echo "Pengguna tidak ditemukan di tabel Dosen.";
    }

    // Menutup koneksi database
    $conn->close();
}
?>

</html>
