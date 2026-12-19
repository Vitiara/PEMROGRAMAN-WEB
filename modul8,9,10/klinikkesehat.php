<?php
include 'db.php';

// Ambil data lama saat tombol Edit ditekan.
$data_edit = null;
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $hasil = mysqli_query($koneksi, "SELECT * FROM klinikkesehat WHERE id = $id");
    $data_edit = mysqli_fetch_assoc($hasil);
}

// Simpan data baru atau data hasil perubahan.
if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_pasien']);
    $lahir = mysqli_real_escape_string($koneksi, $_POST['tanggal_lahir']);
    $gender = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    $telepon = mysqli_real_escape_string($koneksi, $_POST['nomor_telepon']);
    $keluhan = mysqli_real_escape_string($koneksi, $_POST['keluhan']);
    $tanggal = mysqli_real_escape_string($koneksi, $_POST['tanggal_periksa']);

    if ($_POST['id'] == '') {
        $sql = "INSERT INTO klinikkesehat
            (nama_pasien, tanggal_lahir, jenis_kelamin, nomor_telepon, keluhan, tanggal_periksa)
            VALUES ('$nama', '$lahir', '$gender', '$telepon', '$keluhan', '$tanggal')";
    } else {
        $id = (int) $_POST['id'];
        $sql = "UPDATE klinikkesehat SET
            nama_pasien='$nama', tanggal_lahir='$lahir', jenis_kelamin='$gender',
            nomor_telepon='$telepon', keluhan='$keluhan', tanggal_periksa='$tanggal'
            WHERE id=$id";
    }

    mysqli_query($koneksi, $sql);
    header('Location: klinikkesehat.php');
    exit;
}

// Hapus data yang dipilih.
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM klinikkesehat WHERE id = $id");
    header('Location: klinikkesehat.php');
    exit;
}

$data = mysqli_query($koneksi, 'SELECT * FROM klinikkesehat ORDER BY id DESC');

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
    <title>Data Klinik Sehat</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f1f5f9; color: #243247; }
        .container { max-width: 1100px; margin: 30px auto; padding: 0 18px; }
        .menu a, button, .batal { display: inline-block; margin: 8px 5px 8px 0; padding: 10px 14px; border: 0; border-radius: 4px; background: #16866e; color: white; text-decoration: none; cursor: pointer; }
        .kotak { background: white; margin: 18px 0; padding: 20px; border-radius: 8px; }
        label { display: block; margin: 12px 0 5px; font-weight: bold; }
        input, select, textarea { box-sizing: border-box; width: 100%; padding: 9px; border: 1px solid #cbd5e1; border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 10px; border: 1px solid #dce3e9; text-align: left; }
        th { background: #e8f4f0; }
        @media (max-width: 700px) { .tabel { overflow-x: auto; } table { min-width: 750px; } }
    </style>
</head>
<body>
<div class="container">
    <h1>Formulir Klinik Sehat</h1>
    <p>Tambah dan kelola data pemeriksaan pasien.</p>

    <div class="menu">
        <a href="perpustakaan.php">Perpustakaan</a>
        <a href="servismotor.php">Servis Motor</a>
        <a href="klinikkesehat.php">Klinik Sehat</a>
    </div>

    <div class="kotak">
        <h2><?php echo $data_edit ? 'Ubah Data' : 'Form Input Data'; ?></h2>
        <form method="post">
            <input type="hidden" name="id" value="<?php echo aman($data_edit['id'] ?? ''); ?>">

            <label>Nama Pasien</label>
            <input type="text" name="nama_pasien" required value="<?php echo aman($data_edit['nama_pasien'] ?? ''); ?>">

            <label>Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" required value="<?php echo aman($data_edit['tanggal_lahir'] ?? ''); ?>">

            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" required>
                <option value="">Pilih jenis kelamin</option>
                <option value="Laki-laki" <?php echo ($data_edit['jenis_kelamin'] ?? '') == 'Laki-laki' ? 'selected' : ''; ?>>Laki-laki</option>
                <option value="Perempuan" <?php echo ($data_edit['jenis_kelamin'] ?? '') == 'Perempuan' ? 'selected' : ''; ?>>Perempuan</option>
            </select>

            <label>Nomor Telepon</label>
            <input type="text" name="nomor_telepon" required value="<?php echo aman($data_edit['nomor_telepon'] ?? ''); ?>">

            <label>Keluhan</label>
            <textarea name="keluhan" required><?php echo aman($data_edit['keluhan'] ?? ''); ?></textarea>

            <label>Tanggal Periksa</label>
            <input type="date" name="tanggal_periksa" required value="<?php echo aman($data_edit['tanggal_periksa'] ?? ''); ?>">

            <button type="submit" name="simpan">Simpan</button>
            <?php if ($data_edit) { ?>
                <a class="batal" href="klinikkesehat.php">Batal</a>
            <?php } ?>
        </form>
    </div>

    <div class="kotak tabel">
        <h2>Data Pemeriksaan Pasien</h2>
        <table>
            <tr>
                <th>Nama Pasien</th>
                <th>Tanggal Lahir</th>
                <th>Jenis Kelamin</th>
                <th>Telepon</th>
                <th>Keluhan</th>
                <th>Tanggal Periksa</th>
                <th>Aksi</th>
            </tr>
            <?php while ($baris = mysqli_fetch_assoc($data)) { ?>
                <tr>
                    <td><?php echo aman($baris['nama_pasien']); ?></td>
                    <td><?php echo aman($baris['tanggal_lahir']); ?></td>
                    <td><?php echo aman($baris['jenis_kelamin']); ?></td>
                    <td><?php echo aman($baris['nomor_telepon']); ?></td>
                    <td><?php echo aman($baris['keluhan']); ?></td>
                    <td><?php echo aman($baris['tanggal_periksa']); ?></td>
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
