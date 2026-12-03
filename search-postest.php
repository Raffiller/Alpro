<?php
/*
 * NIM   : 260202003
 * NAMA  : Raffif Oktavian Riyadi
 * KELAS : TI-1B
 */

$data = [3, 5, 9, 13, 20, 22, 23, 30, 41];

$cari = isset($_POST['cari']) ? (int)$_POST['cari'] : null;

function binary_search($data, $cari) {
    $status = "tidak ditemukan";
    $indeks = -1;
    $langkah = 0;

    $bawah = 0;
    $atas = count($data) - 1;

    while ($indeks == -1 && $bawah <= $atas) {
        $langkah++;
        $tengah = floor(($bawah + $atas) / 2);

        if ($data[$tengah] == $cari) {
            $indeks = $tengah;
            $status = "ditemukan";
        } elseif ($data[$tengah] < $cari) {
            $bawah = $tengah + 1;
        } else {
            $atas = $tengah - 1;
        }
    }

    return [
        "status"  => $status,
        "posisi"  => $indeks,
        "langkah" => $langkah
    ];
}

$hasil = binary_search($data, $cari);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Binary Search</title>
</head>
<body>
    <h3>Informasi Pencarian :</h3>
    <?php
    if ($hasil["posisi"] >= 0) {
        echo "Angka $cari <b>'" . $hasil["status"] . "'</b> dalam array.<br>";
        echo "Ditemukan pada indeks ke-" . $hasil["posisi"] . "<br>";
    } else {
        echo "Angka $cari <b>'" . $hasil["status"] . "'</b> dalam array.<br>";
    }
    echo "Proses pencarian sebanyak " . $hasil["langkah"] . " langkah<br><br>";
    ?>
    <a href="input-search.php">Kembali ke Form</a>
</body>
</html>