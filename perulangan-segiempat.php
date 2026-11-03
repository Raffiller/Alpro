<?php
// NPM: 260202003 | Nama Mahasiswa: Raffif Oktavian Riyadi | Kelas: TI-1B
echo "<h2>Tampilan bentuk matriks 4 x 5 dalam angka:</h2><hr>";
for ($baris = 4; $baris >= 1; $baris--) {
    for ($kolom = 1; $kolom <= 5; $kolom++) {
        echo $baris . " ";
    }
    echo "<br>";
}

echo "<hr><h2>Tampilan bentuk matriks 5 x 5 dalam angka:</h2><hr>";
for ($baris = 1; $baris <= 5; $baris++) {
    for ($kolom = 1; $kolom <= 5; $kolom++) {
        echo $baris . $kolom . " ";
    }
    echo "<br>";
}
?>