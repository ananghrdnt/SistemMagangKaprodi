<?php
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id_penugasan'])) {
    // Mengambil ID penugasan dari parameter URL
    $idPenugasan = $_GET['id_penugasan'];

    // Memasukkan file koneksi.php
    include 'koneksi.php';

    // Query SQL untuk mengambil data penugasan berdasarkan ID penugasan
    $sql = "SELECT P.id_penugasan, M.judul, M.tempat, D.nama_dosen, M.TAK, P.tgl_post, P.keterangan
            FROM Penugasan P
            JOIN Magang M ON P.id_magang = M.id_magang
            JOIN Dosen D ON M.nip = D.nip
            WHERE P.id_penugasan = '$idPenugasan'";
    $result = $conn->query($sql);

    // Memeriksa apakah penugasan ditemukan
    if ($result->num_rows > 0) {
        // Memperoleh data penugasan dari hasil query
        $row = $result->fetch_assoc();
        $idPenugasan = $row['id_penugasan'];
        $judul = $row['judul'];
        $tempat = $row['tempat'];
        $nama_dosen = $row['nama_dosen'];
        $tak = $row['TAK'];
        $tglPost = $row['tgl_post'];
        $keterangan = $row['keterangan'];

        // Menampilkan informasi penugasan yang akan di-print
        echo "<h2>Detail Penugasan</h2>";
        echo "<p>ID Penugasan: $idPenugasan</p>";
        echo "<p>Judul: $judul</p>";
        echo "<p>Tempat: $tempat</p>";
        echo "<p>Nama Dosen: $nama_dosen</p>";
        echo "<p>Jumlah TAK: $tak</p>";
        echo "<p>Tanggal Post: $tglPost</p>";
        echo "<p>Keterangan: $keterangan</p>";

        // Tombol Print
        echo "<button onclick='window.print()'>Print</button>";
    }

    // Menutup koneksi database
    $conn->close();
} else {
    echo "Akses tidak valid.";
}
?>
