<!DOCTYPE html>
<html>

<head>
    <title>Laporan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="Laporan.css">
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
    <div class="container">

<?php
// Memasukkan file koneksi.php
include 'koneksi.php';

// Memulai session dan memeriksa apakah pengguna sudah login
session_start();
if (isset($_SESSION['email'])) {
    $email = $_SESSION['email'];

    // Query SQL untuk mendapatkan informasi pembuat lowongan berdasarkan email yang sedang login
    $sqlPembuat = "SELECT nip FROM Dosen WHERE email = '$email'";
    $resultPembuat = $conn->query($sqlPembuat);

    // Memeriksa apakah pembuat lowongan ditemukan
    if ($resultPembuat->num_rows > 0) {
        $rowPembuat = $resultPembuat->fetch_assoc();
        $nipPembuat = $rowPembuat['nip'];

        // Query SQL untuk mengambil data laporan_progres hanya untuk pembuat lowongan yang sedang login
        $sqlLaporan = "SELECT LP.id_laporan, M.judul, M.tempat, MH.nim, MH.nama_mahasiswa, LP.deskripsi, LP.tgl_lapor, P.keterangan
                       FROM laporan_progres LP
                       JOIN Penugasan P ON LP.id_penugasan = P.id_penugasan
                       JOIN Magang M ON P.id_magang = M.id_magang
                       JOIN Mahasiswa MH ON LP.nim = MH.nim
                       JOIN Dosen D ON M.nip = D.nip
                       WHERE D.nip = '$nipPembuat'";
        $resultLaporan = $conn->query($sqlLaporan);

        // Memeriksa apakah ada data laporan_progres yang ditemukan
        if ($resultLaporan) {
            $row_count = $resultLaporan->num_rows;

            if ($row_count > 0) {
                echo "<h1 class='centered data-heading'>Data Laporan Progress</h1>";
                echo "<table>";
                echo "<tr><th>Judul Magang</th><th>Tempat Magang</th><th>NIM Mahasiswa</th><th>Nama Mahasiswa</th><th>Tanggal Lapor</th><th>Aksi</th></tr>";

                // Menampilkan data laporan_progres dalam tabel
                while ($row = $resultLaporan->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['judul'] . "</td>";
                    echo "<td>" . $row['tempat'] . "</td>";
                    echo "<td>" . $row['nim'] . "</td>";
                    echo "<td>" . $row['nama_mahasiswa'] . "</td>";
                    echo "<td>" . $row['tgl_lapor'] . "</td>";

                    if ($row['keterangan'] == 'Diterima') {
                        echo "<td><a class='blue-button' href='deskripsiLaporan.php?id_laporan=" . $row['id_laporan'] . "'>Deskripsi Laporan</a></td>";
                    } elseif ($row['keterangan'] == 'Selesai' || $row['keterangan'] == 'TAK Done') {
                        echo "<td><a class='blue-button' href='deskripsiLaporan.php?id_laporan=" . $row['id_laporan'] . "'>Selesai</a></td>";
                    }

                    echo "</tr>";
                }

                echo "</table>";
            } else {
                echo "Tidak ada data laporan progres yang ditemukan.";
            }
        } else {
            echo "Query error: " . $conn->error;
        }
    } else {
        echo "Pembuat lowongan tidak ditemukan.";
    }
} else {
    echo "Pengguna tidak terotentikasi.";
}

// Menutup koneksi database
$conn->close();
?>
</div>
</body>

</html>