<?php
// filepath: c:\xampp\htdocs\dashboard\kancil\seleksi-if.php
$keterangan = '';

if (isset($_POST['proses'])) {
    $nama = htmlspecialchars($_POST['nama']);
    $umur = (int) $_POST['usia'];

    if ($umur < 18) {
        $keterangan = "Hai $nama, usia Anda saat ini $umur tahun.<br>Mohon maaf, Anda masih dibawah umur.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Seleksi IF</title>
</head>
<body>
    <h2>Seleksi dengan IF</h2>
    <hr>

    <form method="post">
        Nama Anda:<br>
        <input type="text" name="nama" required><br><br>

        Usia Anda:<br>
        <input type="number" name="usia" min="0" required><br><br>

        <button type="submit" name="proses">Proses</button>
    </form>

    <h3>Keterangan:</h3>
    <i><?= $keterangan ?></i>
</body>
</html>