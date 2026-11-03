<?php
// NPM: 260202003 | Nama Mahasiswa: Raffif Oktavian Riyadi | Kelas: TI-1B
$rows = 8;

echo "<h2>Tampilan bentuk segitiga siku-siku dalam angka:</h2><hr>";
for ($i = 1; $i <= $rows; $i++) {
    for ($j = 1; $j <= $i; $j++) {
        echo $j . " ";
    }
    echo "<br>";
}

echo "<hr><h2>Tampilan bentuk segitiga sama kaki dalam angka:</h2><hr>";
for ($i = 1; $i <= $rows; $i++) {
    for ($j = 1; $j <= $i; $j++) {
        echo $j . " ";
    }
    echo "<br>";
}
for ($i = $rows; $i >= 1; $i--) {
    for ($j = 1; $j <= $i; $j++) {
        echo $j . " ";
    }
    echo "<br>";
}
?>