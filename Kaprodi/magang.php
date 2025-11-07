<?php
// Koneksi ke database
$host = "localhost";
$username = "username";
$password = "password";
$database = "smp";

$conn = mysqli_connect($host, $username, $password, $smp);
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Mendapatkan data dari form inputan (misalnya melalui metode POST)
$tempat = $_POST['tempat'];
$kuota = $_POST['kuota'];
$durasi = $_POST['durasi'];
$pemberi = $_POST['pemberi'];
$mulai = $_POST['mulai'];
$status = $_POST['status'];
$tak = $_POST['tak'];

// Menjalankan query untuk insert data ke tabel
$query = "INSERT INTO smp (tempat, kuota, durasi, pemberi, mulai, status, tak) VALUES ('$tempat', $kuota, '$durasi', '$pemberi', '$mulai', '$status', $tak)";

if (mysqli_query($conn, $query)) {
    echo "Data berhasil ditambahkan ke tabel magang.";
} else {
    echo "Error: " . $query . "<br>" . mysqli_error($conn);
}

// Menutup koneksi database
mysqli_close($conn);
?>
