<?php
include 'db.php';

// Ambil data lama saat tombol Edit ditekan.
$data_edit = null;
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $hasil = mysqli_query($koneksi, "SELECT * FROM perpustakaan WHERE id = $id");
    $data_edit = mysqli_fetch_assoc($hasil);
}

// Simpan data baru atau data hasil perubahan.
if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_peminjam']);
    $kelas = mysqli_real_escape_string($koneksi, $_POST['kelas']);
    $buku = mysqli_real_escape_string($koneksi, $_POST['judul_buku']);
    $pinjam = mysqli_real_escape_string($koneksi, $_POST['tanggal_pinjam']);
    $kembali = mysqli_real_escape_string($koneksi, $_POST['tanggal_kembali']);

    if ($_POST['id'] == '') {
        $sql = "INSERT INTO perpustakaan
            (nama_peminjam, kelas, judul_buku, tanggal_pinjam, tanggal_kembali)
            VALUES ('$nama', '$kelas', '$buku', '$pinjam', '$kembali')";
    } else {
        $id = (int) $_POST['id'];
        $sql = "UPDATE perpustakaan SET
            nama_peminjam='$nama', kelas='$kelas', judul_buku='$buku',
            tanggal_pinjam='$pinjam', tanggal_kembali='$kembali'
            WHERE id=$id";
    }

    mysqli_query($koneksi, $sql);
    header('Location: perpustakaan.php');
    exit;
}

// Hapus data yang dipilih.
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM perpustakaan WHERE id = $id");
    header('Location: perpustakaan.php');
    exit;
}

$data = mysqli_query($koneksi, 'SELECT * FROM perpustakaan ORDER BY id DESC');

function aman($teks)
{
    return htmlspecialchars($teks ?? '', ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Perpustakaan</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f1f5f9; color: #243247; }
        .container { max-width: 1000px; margin: 30px auto; padding: 0 18px; }
        .menu a, button, .batal { display: inline-block; margin: 8px 5px 8px 0; padding: 10px 14px; border: 0; border-radius: 4px; background: #16866e; color: white; text-decoration: none; cursor: pointer; }
        .kotak { background: white; margin: 18px 0; padding: 20px; border-radius: 8px; }
        label { display: block; margin: 12px 0 5px; font-weight: bold; }
        input { box-sizing: border-box; width: 100%; padding: 9px; border: 1px solid #cbd5e1; border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 10px; border: 1px solid #dce3e9; text-align: left; }
        th { background: #e8f4f0; }
        @media (max-width: 700px) { .tabel { overflow-x: auto; } table { min-width: 650px; } }
    </style>
</head>
<body>
<div class="container">
    <h1>Formulir Perpustakaan</h1>
    <p>Tambah dan kelola data peminjaman buku.</p>

    <div class="menu">
        <a href="perpustakaan.php">Perpustakaan</a>
        <a href="servismotor.php">Servis Motor</a>
        <a href="klinikkesehat.php">Klinik Sehat</a>
    </div>

    <div class="kotak">
        <h2><?php echo $data_edit ? 'Ubah Data' : 'Form Input Data'; ?></h2>
        <form method="post">
            <input type="hidden" name="id" value="<?php echo aman($data_edit['id'] ?? ''); ?>">

            <label>Nama Peminjam</label>
            <input type="text" name="nama_peminjam" required value="<?php echo aman($data_edit['nama_peminjam'] ?? ''); ?>">

            <label>Kelas</label>
            <input type="text" name="kelas" required value="<?php echo aman($data_edit['kelas'] ?? ''); ?>">

            <label>Judul Buku</label>
            <input type="text" name="judul_buku" required value="<?php echo aman($data_edit['judul_buku'] ?? ''); ?>">

            <label>Tanggal Pinjam</label>
            <input type="date" name="tanggal_pinjam" required value="<?php echo aman($data_edit['tanggal_pinjam'] ?? ''); ?>">

            <label>Tanggal Kembali</label>
            <input type="date" name="tanggal_kembali" required value="<?php echo aman($data_edit['tanggal_kembali'] ?? ''); ?>">

            <button type="submit" name="simpan">Simpan</button>
            <?php if ($data_edit) { ?>
                <a class="batal" href="perpustakaan.php">Batal</a>
            <?php } ?>
        </form>
    </div>

    <div class="kotak tabel">
        <h2>Data Peminjaman Buku</h2>
        <table>
            <tr>
                <th>Nama Peminjam</th>
                <th>Kelas</th>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Aksi</th>
            </tr>
            <?php while ($baris = mysqli_fetch_assoc($data)) { ?>
                <tr>
                    <td><?php echo aman($baris['nama_peminjam']); ?></td>
                    <td><?php echo aman($baris['kelas']); ?></td>
                    <td><?php echo aman($baris['judul_buku']); ?></td>
                    <td><?php echo aman($baris['tanggal_pinjam']); ?></td>
                    <td><?php echo aman($baris['tanggal_kembali']); ?></td>
                    <td>
                        <a href="?edit=<?php echo (int) $baris['id']; ?>">Edit</a>
                        <a href="?hapus=<?php echo (int) $baris['id']; ?>" onclick="return confirm('Yakin ingin menghapus data?')">Hapus</a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</div>
</body>
</html>
