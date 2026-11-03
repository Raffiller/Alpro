<?php
$a = 98;
$b = 64;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator Sederhana</title>
</head>
<body>
    <h2>Ini adalah aplikasi kalkulator sederhana</h2>
    <hr>

    <h3>Nilai awal A dan B:</h3>
    <div>Nilai A : <?php echo $a; ?></div>
    <div>Nilai B : <?php echo $b; ?></div>

    <hr>
    <h3>1. Penambahan</h3>
    <div>Hasil A + B = <?php echo $a + $b; ?></div>

    <hr>
    <h3>2. Pengurangan</h3>
    <div>Hasil A - B = <?php echo $a - $b; ?></div>

    <hr>
    <h3>3. Perkalian</h3>
    <div>Hasil A * B = <?php echo $a * $b; ?></div>

    <hr>
    <h3>4. Pembagian</h3>
    <div>Hasil A / B = <?php echo number_format($a / $b, 2); ?></div>
</body>
</html>
