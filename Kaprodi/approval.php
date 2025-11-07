<!DOCTYPE html>
<html>

<head>
  <title>Approval</title>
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

</body>

<style>
    /* Your existing CSS styles */

    /* Style for Terima button (green) */
    .btn-terima {
      background-color: #4CAF50;
      color: white;
      padding: 8px 12px;
      text-decoration: none;
      border-radius: 4px;
    }

    /* Style for Reject button (red) */
    .btn-reject {
      background-color: #f44336;
      color: white;
      padding: 8px 12px;
      text-decoration: none;
      border-radius: 4px;
    }

    /* Style for Delete button (red) */
    .btn-delete {
      background-color: #f44336;
      color: white;
      padding: 8px 12px;
      text-decoration: none;
      border-radius: 4px;
    }
  </style>
<div class="container">


<?php
// Memasukkan file koneksi.php
include 'koneksi.php';

// Query SQL untuk mengambil data lowongan beserta nama pembuat dari tabel Magang dan Dosen
$sql = "SELECT M.id_magang, M.judul, M.tempat, M.status, M.kuota, M.tgl_mulai, M.tgl_akhir, M.TAK, D.nama_dosen
FROM Magang M
JOIN Dosen D ON M.nip = D.nip
WHERE M.status = 'Not Approved'";
$result = $conn->query($sql);

// Memeriksa apakah ada data lowongan yang ditemukan
if ($result) {
    $row_count = $result->num_rows;

    if ($row_count > 0) {
        echo "<h2>Daftar Lowongan</h2>";
        echo "<table>";
        echo "<tr><th>Judul</th><th>Tempat</th><th>Status</th><th>Kuota</th><th>Tanggal Mulai</th><th>Tanggal Akhir</th><th>Jumlah TAK</th><th>Nama Dosen</th><th>Aksi</th></tr>";

        // Menampilkan data lowongan dengan status "Approved" ke dalam tabel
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
            echo "<td>";

            // Mengecek status lowongan, jika "Approved" maka tidak menampilkan tombol "Approve"
            if ($row['status'] != 'Approved') {
                echo "<a class='btn-terima' href='approve.php?id=" . $row['id_magang'] . "' onclick='return confirmApproval()'>Approve</a> | ";
                echo "<a class='btn-reject' href='reject.php?id=" . $row['id_magang'] . "' onclick='return confirmRejection()'>Reject</a>";

            }
            if ($row['status'] == 'Approved') {
              echo "<a href='reject.php?id=" . $row['id_magang'] . "' onclick='return confirmRejection()'>Delete</a>";

          }
            echo "</td>";
            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "Tidak ada lowongan dengan status 'Approved' yang tersedia.";
    }
} else {
    echo "Query error: " . $conn->error;
}


// ... (previous code) ...

// Query SQL untuk mengambil data lowongan dengan status "Approved" dari tabel Magang dan Dosen
$sqlApproved = "SELECT M.id_magang, M.judul, M.tempat, M.status, M.kuota, M.tgl_mulai, M.tgl_akhir, M.TAK, D.nama_dosen
                FROM Magang M
                JOIN Dosen D ON M.nip = D.nip
                WHERE M.status = 'Approved'";
$resultApproved = $conn->query($sqlApproved);

// Memeriksa apakah ada data lowongan dengan status "Approved" yang ditemukan
if ($resultApproved) {
    $row_count_approved = $resultApproved->num_rows;

    if ($row_count_approved > 0) {
        echo "<h2>Daftar Lowongan yang Diterima</h2>";
        echo "<table>";
        echo "<tr><th>Judul</th><th>Tempat</th><th>Status</th><th>Kuota</th><th>Tanggal Mulai</th><th>Tanggal Akhir</th><th>Jumlah TAK</th><th>Nama Dosen</th><th>Aksi</th></tr>";

        // Menampilkan data lowongan dengan status "Approved" ke dalam tabel
        while ($row_approved = $resultApproved->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row_approved['judul'] . "</td>";
            echo "<td>" . $row_approved['tempat'] . "</td>";
            echo "<td>" . $row_approved['status'] . "</td>";
            echo "<td>" . $row_approved['kuota'] . "</td>";
            echo "<td>" . $row_approved['tgl_mulai'] . "</td>";
            echo "<td>" . $row_approved['tgl_akhir'] . "</td>";
            echo "<td>" . $row_approved['TAK'] . "</td>";
            echo "<td>" . $row_approved['nama_dosen'] . "</td>";
            echo "<td><a class='btn-reject' href='reject.php?id=" . $row_approved['id_magang'] . "' onclick='return confirmRejection()'>Delete</a></td>";
            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "Tidak ada lowongan dengan status 'Approved' yang tersedia.";
    }
} else {
    echo "Query error: " . $conn->error;
}

// Menutup koneksi database
$conn->close();
?>

x`

<script>
function confirmApproval() {
  return confirm("Apakah Anda yakin ingin menyetujui lowongan ini?");
}

function confirmRejection() {
  return confirm("Apakah Anda yakin ingin menolak lowongan ini?");
}


</script>

</div>
</html>
