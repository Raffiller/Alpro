<?php
$a = 10;
$b = 15;

echo "Algoritma program tukar Nilai 2 Variabel<br><hr>";

echo "Nilai variabel sebelum pertukaran:<br>";
echo "Variabel A : $a<br>";
echo "Variabel B : $b<br><br>";

$temp = $a;
$a = $b;
$b = $temp;

echo "NNilai variabel setelah pertukaran:<br>";
echo "Variabel A : $a<br>";
echo "Variabel B : $b<br>";
?>