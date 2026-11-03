<?php
// filepath: c:\xampp\htdocs\dashboard\kancil\nilai-makul.php
$keterangan = '';

if (isset($_POST['proses'])) {
    $nama = htmlspecialchars($_POST['nama']);
    $jenisKelamin = strtoupper($_POST['jenis_kelamin']);
    $matkul = htmlspecialchars($_POST['matkul']);

    $lain = (float) $_POST['lain'];
    $uts = (float) $_POST['uts'];
    $uas = (float) $_POST['uas'];

    $total = ($lain * 0.40) + ($uts * 0.30) + ($uas * 0.40);

    if ($total >= 80) {
        $grade = 'A';
    } elseif ($total >= 70) {
        $grade = 'AB';
    } elseif ($total >= 60) {
        $grade = 'B';
    } elseif ($total >= 50) {
        $grade = 'BC';
    } elseif ($total >= 40) {
        $grade = 'C';
    } elseif ($total >= 30) {
        $grade = 'D';
    } else {
        $grade = 'E';
    }

    $sebutan = ($jenisKelamin === 'L') ? 'Mas' : 'Mba';

    $keterangan = "$sebutan $nama, nilai matkul $matkul Anda sebesar: "
        . number_format($total, 1) . "<br>Dengan nilai huruf: <b>$grade</b>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Penilaian</title>
</head>
<body>
    <h2>Aplikasi Penilaian</h2>
    <hr>

    <form method="post">
        Nama Anda:<br>
        <input type="text" name="nama" required><br>

        Jenis kelamin [L/P]:<br>
        <input type="text" name="jenis_kelamin" maxlength="1" required><br>

        Nama Matkul:<br>
        <input type="text" name="matkul" required><br>

        Nilai Lain-lain:<br>
        <input type="number" name="lain" min="0" max="100" required><br>

        Nilai UTS:<br>
        <input type="number" name="uts" min="0" max="100" required><br>

        Nilai UAS:<br>
        <input type="number" name="uas" min="0" max="100" required><br><br>

        <button type="submit" name="proses">Proses</button>
    </form>

    <h3>Keterangan:</h3>
    <i><?= $keterangan ?></i>
</body>
</html>