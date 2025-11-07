<!DOCTYPE html>
<html>
<head>
    <title>Form Login</title>
    <link rel="stylesheet" type="text/css" href="login.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
</head>
<body>
    <h1 align="center">Login</h1>

    <form action="" method="post">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required><br>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br>

        <button type="submit">Login</button>
    </form>
</body>
</html>

<?php

// Koneksi ke database
$host = "localhost";
$username = "root";
$password = "";
$database = "sismapro";

$conn = mysqli_connect($host, $username, $password, $database);
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
<?php
    
// Memeriksa apakah ada data yang dikirimkan melalui metode POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Mengambil data yang diperlukan dari form login
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Query SQL untuk memeriksa keberadaan pengguna dengan email dan password yang sesuai di tabel Dosen
    $sqlDosen = "SELECT * FROM Dosen WHERE email = '$email' AND password = '$password'";
    $resultDosen = $conn->query($sqlDosen);

    // Query SQL untuk memeriksa keberadaan pengguna dengan email dan password yang sesuai di tabel Mahasiswa
    $sqlMahasiswa = "SELECT * FROM Mahasiswa WHERE email = '$email' AND password = '$password'";
    $resultMahasiswa = $conn->query($sqlMahasiswa);

    // Memeriksa apakah pengguna ditemukan di tabel Dosen
    if ($resultDosen->num_rows > 0) {
        $row = $resultDosen->fetch_assoc();
        $role = $row['role'];
        session_start();
        $_SESSION['email'] = $email;
        // Memeriksa peran (role) pengguna
        if ($role === 'Kaprodi') {
            // Pengguna dengan peran (role) Kaprodi, redirect ke berandaK.php di dalam direktori "Kaprodi"
            header('Location: Kaprodi/dashboardK.php');
            exit();
        } else {
            // Pengguna dengan peran (role) lain, redirect ke direktori atau path beranda.php yang sesuai
            header('Location: Dosen/beranda.php');
            exit();
        }
    }
    // Memeriksa apakah pengguna ditemukan di tabel Mahasiswa
    elseif ($resultMahasiswa->num_rows > 0) {
        session_start();
        $_SESSION['email'] = $email;
        // Pengguna ditemukan di tabel Mahasiswa, redirect ke dashboardM.php di dalam direktori "Mahasiswa"
        header('Location: Mahasiswa/dashboardM.php');
        exit();
    } else {
        echo "Email atau password salah.";
    }
}

// Menutup koneksi database
$conn->close();
?>


