<?php
if (!isset($_POST['data']) || !is_array($_POST['data']) || count($_POST['data']) !== 10) {
    echo "<p>Data belum diinputkan dengan lengkap (harus 10 angka).</p>";
    echo '<a href="form-buble-sort.php">Kembali ke Form</a>';
    exit;
}

$data = [];
foreach ($_POST['data'] as $nilai) {
    $data[] = is_numeric($nilai) ? $nilai + 0 : 0;
}

// Array sebelum sorting
$arrSebelum = "";
for ($i = 0; $i < count($data); $i++) {
    if ($i < count($data) - 1) {
        $arrSebelum .= $data[$i] . ", ";
    } else {
        $arrSebelum .= $data[$i];
    }
}

// Logika proses Bubble Sort
for ($i = 0; $i < count($data); $i++) {
    for ($j = count($data) - 1; $j > $i; $j--) {
        if ($data[$j] < $data[$j - 1]) {
            $temp = $data[$j];
            $data[$j] = $data[$j - 1];
            $data[$j - 1] = $temp;
        }
    }
}

// Array setelah sorting
$arrSetelah = "";
for ($i = 0; $i < count($data); $i++) {
    if ($i < count($data) - 1) {
        $arrSetelah .= $data[$i] . ", ";
    } else {
        $arrSetelah .= $data[$i];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Bubble Sort</title>
</head>
<body>
    <h2>HALAMAN HASIL SORTING</h2>
    <hr>

    <p><b>Array sebelum proses sorting (<i>Buble Sort</i>).</b></p>
    <p>Data = [ <?= htmlspecialchars($arrSebelum, ENT_QUOTES, 'UTF-8') ?>]</p>

    <hr>

    <p><b>Array setelah proses sorting (<i>Buble Sort</i>).</b></p>
    <p>Data = [ <?= htmlspecialchars($arrSetelah, ENT_QUOTES, 'UTF-8') ?>]</p>

    <p><a href="form-buble-sort.php">Kembali ke Form</a></p>
</body>
</html>
