<?php
$larik = array("satu", "dua", "tiga", "empat");
$data = array(5, "enam", 7.5, "delapan");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tipe Data Bentukan</title>
</head>
<body>
    <h3>Ini contoh array dengan tipe homogen</h3>
    <hr>
    <?php foreach ($larik as $indeks => $nilai): ?>
        <div>larik[<?php echo $indeks; ?>] = <?php echo $nilai; ?></div>
    <?php endforeach; ?>

    <p><b>Struktur Array larik:</b></p>
    <pre><?php print_r($larik); ?></pre>

    <hr>

    <h3>Ini contoh array dengan tipe heterogen</h3>
    <hr>
    <?php foreach ($data as $indeks => $nilai): ?>
        <div>data[<?php echo $indeks; ?>] = <?php echo $nilai; ?></div>
    <?php endforeach; ?>

    <p><b>Struktur Array data:</b></p>
    <pre><?php print_r($data); ?></pre>

    <hr>
</body>
</html>
