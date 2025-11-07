<!DOCTYPE html>
<html>

<head>
  <title>Input lowongan</title>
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

  // Query SQL untuk mengambil data lowongan dengan status "Approved" dan tidak memiliki keterangan penugasan "TAK Done" sama dengan atau lebih dari kuota
  $sql = "SELECT M.id_magang, M.judul, M.tempat, M.status, M.kuota, M.tgl_mulai, M.tgl_akhir, M.TAK, D.nama_dosen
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
  $result = $conn->query($sql);

  // Memeriksa apakah ada data lowongan yang ditemukan
  if ($result->num_rows > 0) {
    echo "<h2>Daftar Lowongan</h2>";
    echo "<table>";
    echo "<tr><th>Judul</th><th>Tempat</th><th>Status</th><th>Kuota</th><th>Tanggal Mulai</th><th>Tanggal Akhir</th><th>Jumlah TAK</th><th>Pembuat</th><th>Aksi</th></tr>";

    // Menampilkan data lowongan ke dalam tabel
    while ($row = $result->fetch_assoc()) {
      echo "<tr>";
      echo "<td>" . $row['judul'] . "</td>";
      echo "<td>" . $row['tempat'] . "</td>";
      echo "<td>" . $row['status'] . "</td>";
      echo "<td>" . $row['kuota'] . "</td>";
      echo "<td>" . $row['tgl_mulai'] . "</td>";
      echo "<td>" . $row['tgl_akhir'] . "</td>";
      echo "<td>" . $row['TAK'] . "</td>";
      echo "<td>" . $row['nama_dosen'] . "</td>";

      // Memeriksa apakah kuota lowongan magang sudah penuh
      if ($row['kuota'] <= 0) {
        echo "<td>Penuh</td>";
      } else {
        echo "<td><a href='ajukanLowongan.php?id=" . $row['id_magang'] . "'>OPEN</a></td>";
      }

      echo "</tr>";
    }

    echo "</table>";
  } else {
    echo "Tidak ada lowongan yang tersedia.";
  }

  // Menutup koneksi database
  $conn->close();
  ?>
</body>

</html>
