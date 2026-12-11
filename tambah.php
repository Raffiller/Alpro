<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: index.php"); exit; }
$pesan = "";
if (isset($_POST['simpan'])) {
    $nama = trim($_POST['nama']);
    if (!file_exists("biodata.txt")) {
        $pesan = "Database belum dibuat. Buat dahulu di halaman utama.";
    } elseif ($nama == "") {
        $pesan = "Nama tidak boleh kosong";
    } else {
        $file = fopen("biodata.txt", "a");     // mode a: menambah di akhir file
        fputs($file, $nama . "\n");
        fclose($file);
        $pesan = "Data berhasil ditambahkan";
    }
}
?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Tambah Data</title></head>
<body>
<h2>Tambah Data Penduduk</h2>
<?php if ($pesan != "") echo "<p><b>$pesan</b></p>"; ?>
<form method="post">
    Nama Penduduk<br><input type="text" name="nama" required><br><br>
    <button type="submit" name="simpan">Simpan</button>
</form>
<p><a href="utama.php">Kembali ke halaman utama</a></p>
</body></html>