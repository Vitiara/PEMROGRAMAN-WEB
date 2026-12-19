<!doctype html>
<html>
  <head>
    <title>
      Membuat Database dan Menampilkan Data dari Database dengan PHP
    </title>
    <link rel="stylesheet" type="text/css" href="style.css" />
  </head>
  <body>
    <div class="judul">
      <h1>Membuat koneksi dengan PHP dan MySQL</h1>
      <h2>Menampilkan data dari database</h2>
      <h3>www.unipma.ac.id</h3>
    </div>

    <br />
    <br />

    <h3>Data Mahasiswa</h3>
    <table border="1" class="table">
      <tr>
        <th>NPM</th>
        <th>Nama</th>
        <th>Alamat</th>
        <th>Kelas</th>
      </tr>

      <?php include "koneksi.php"; $query_mysql = mysqli_query($koneksi, "SELECT
      * FROM mahasiswa") or die(mysqli_error($koneksi)); $nomor = 1; while($data
      = mysqli_fetch_array($query_mysql)){ ?>
      <tr>
        <td><?php echo $data['npm']; ?></td>
        <td><?php echo $data['nama']; ?></td>
        <td><?php echo $data['alamat']; ?></td>
        <td><?php echo $data['kelas']; ?></td>
      </tr>
      <?php } ?>
    </table>
  </body>
</html>
