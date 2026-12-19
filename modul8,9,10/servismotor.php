<?php
include 'db.php';

// Ambil data lama saat tombol Edit ditekan.
$data_edit = null;
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $hasil = mysqli_query($koneksi, "SELECT * FROM servismotor WHERE id = $id");
    $data_edit = mysqli_fetch_assoc($hasil);
}

// Simpan data baru atau data hasil perubahan.
if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_pelanggan']);
    $telepon = mysqli_real_escape_string($koneksi, $_POST['nomor_telepon']);
    $polisi = mysqli_real_escape_string($koneksi, $_POST['nomor_polisi']);
    $motor = mysqli_real_escape_string($koneksi, $_POST['jenis_motor']);
    $keluhan = mysqli_real_escape_string($koneksi, $_POST['keluhan']);
    $tanggal = mysqli_real_escape_string($koneksi, $_POST['tanggal_servis']);

    if ($_POST['id'] == '') {
        $sql = "INSERT INTO servismotor
            (nama_pelanggan, nomor_telepon, nomor_polisi, jenis_motor, keluhan, tanggal_servis)
            VALUES ('$nama', '$telepon', '$polisi', '$motor', '$keluhan', '$tanggal')";
    } else {
        $id = (int) $_POST['id'];
        $sql = "UPDATE servismotor SET
            nama_pelanggan='$nama', nomor_telepon='$telepon', nomor_polisi='$polisi',
            jenis_motor='$motor', keluhan='$keluhan', tanggal_servis='$tanggal'
            WHERE id=$id";
    }

    mysqli_query($koneksi, $sql);
    header('Location: servismotor.php');
    exit;
}

// Hapus data yang dipilih.
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM servismotor WHERE id = $id");
    header('Location: servismotor.php');
    exit;
}

$data = mysqli_query($koneksi, 'SELECT * FROM servismotor ORDER BY id DESC');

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
    <title>Data Servis Motor</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f1f5f9; color: #243247; }
        .container { max-width: 1100px; margin: 30px auto; padding: 0 18px; }
        .menu a, button, .batal { display: inline-block; margin: 8px 5px 8px 0; padding: 10px 14px; border: 0; border-radius: 4px; background: #16866e; color: white; text-decoration: none; cursor: pointer; }
        .kotak { background: white; margin: 18px 0; padding: 20px; border-radius: 8px; }
        label { display: block; margin: 12px 0 5px; font-weight: bold; }
        input, textarea { box-sizing: border-box; width: 100%; padding: 9px; border: 1px solid #cbd5e1; border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 10px; border: 1px solid #dce3e9; text-align: left; }
        th { background: #e8f4f0; }
        @media (max-width: 700px) { .tabel { overflow-x: auto; } table { min-width: 750px; } }
    </style>
</head>
<body>
<div class="container">
    <h1>Formulir Servis Motor</h1>
    <p>Tambah dan kelola data pelanggan servis.</p>

    <div class="menu">
        <a href="perpustakaan.php">Perpustakaan</a>
        <a href="servismotor.php">Servis Motor</a>
        <a href="klinikkesehat.php">Klinik Sehat</a>
    </div>

    <div class="kotak">
        <h2><?php echo $data_edit ? 'Ubah Data' : 'Form Input Data'; ?></h2>
        <form method="post">
            <input type="hidden" name="id" value="<?php echo aman($data_edit['id'] ?? ''); ?>">

            <label>Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" required value="<?php echo aman($data_edit['nama_pelanggan'] ?? ''); ?>">

            <label>Nomor Telepon</label>
            <input type="text" name="nomor_telepon" required value="<?php echo aman($data_edit['nomor_telepon'] ?? ''); ?>">

            <label>Nomor Polisi</label>
            <input type="text" name="nomor_polisi" required value="<?php echo aman($data_edit['nomor_polisi'] ?? ''); ?>">

            <label>Jenis Motor</label>
            <input type="text" name="jenis_motor" required value="<?php echo aman($data_edit['jenis_motor'] ?? ''); ?>">

            <label>Keluhan / Jenis Servis</label>
            <textarea name="keluhan" required><?php echo aman($data_edit['keluhan'] ?? ''); ?></textarea>

            <label>Tanggal Servis</label>
            <input type="date" name="tanggal_servis" required value="<?php echo aman($data_edit['tanggal_servis'] ?? ''); ?>">

            <button type="submit" name="simpan">Simpan</button>
            <?php if ($data_edit) { ?>
                <a class="batal" href="servismotor.php">Batal</a>
            <?php } ?>
        </form>
    </div>

    <div class="kotak tabel">
        <h2>Data Servis Motor</h2>
        <table>
            <tr>
                <th>Nama Pelanggan</th>
                <th>Telepon</th>
                <th>Nomor Polisi</th>
                <th>Motor</th>
                <th>Keluhan</th>
                <th>Tanggal Servis</th>
                <th>Aksi</th>
            </tr>
            <?php while ($baris = mysqli_fetch_assoc($data)) { ?>
                <tr>
                    <td><?php echo aman($baris['nama_pelanggan']); ?></td>
                    <td><?php echo aman($baris['nomor_telepon']); ?></td>
                    <td><?php echo aman($baris['nomor_polisi']); ?></td>
                    <td><?php echo aman($baris['jenis_motor']); ?></td>
                    <td><?php echo aman($baris['keluhan']); ?></td>
                    <td><?php echo aman($baris['tanggal_servis']); ?></td>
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
