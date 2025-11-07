<!DOCTYPE html>
<html>

<head>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
  <link rel="stylesheet" type="text/css" href="tak.css">
  <title>TAK</title>
</head>

<body>
  <nav>
    <div>
      <h2 align="center"><img src="ITSA.png" width="60" height="60"> Teknik Informatika</h2>

    </div>
    <ul>
      <li><a href="beranda.php">Beranda</a></li>
      <li><a href="Lowongan.php ">Lowongan</a></li>
      <li><a href="TAK.php">TAK</a></li>
      <li><a href="Laporan.php">Laporan</a></li>
      <button type="button" class="btn btn-danger">Logout</button>
    </ul>
  </nav>
  <br>
  <h1 align="center">Pengisian Nilai TAK</h1>
  <br>
</body>
<table id="example" class="table table-striped" style="width:100%">
  <thead>
    <tr>
      <th>No</th>
      <th>Nama Mahasiswa</th>
      <th>Tempat Magang</th>
      <th>Pemberi Magang</th>
      <th>Status</th>
      <th>Beri TAK</th>
    </tr>
  </thead>
  <tbody>
    <?php
    // print_r ($data);
    $i = 1;
    foreach ($data as $row) {
      echo "<tr><td>$i</td>
        <td>" . $row['nim'] . "</td>
        <td>" . $row['nama'] . "</td>
        <td>" . $row['prodi'] .
      "</td>
         <td><a href='index.php?page=edit&nim=" . $row['nim'] . "'
        class='btn btn-info'>Ubah</a>
        <a href='index.php?page=hapus&id=" . $row['nim'] . "'
        class='btn btn-danger' onclick='return confirm (\"Yakin ?\")'>Hapus</a></td>";
      echo "</tr>";
      $i++;
    }
    ?>
  </tbody>
  <tfoot>
    <tr>
      <th>No</th>
      <th>Nama Mahasiswa</th>
      <th>Tempat Magang</th>
      <th>Pemberi Magang</th>
      <th>Status</th>
      <th>Beri TAK</th>
    </tr>
  </tfoot>
</table>
<footer class="footer">
  <div class="content has-text-centered">
    <p>
      <strong>Bulma</strong> by <a href="https://jgthms.com">Jeremy Thomas</a>. The source code is licensed
      <a href="http://opensource.org/licenses/mit-license.php">MIT</a>. The website content
      is licensed <a href="http://creativecommons.org/licenses/by-nc-sa/4.0/">CC BY NC SA 4.0</a>.
    </p>
  </div>
</footer>

</html>