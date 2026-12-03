<?php
// Nama: Raffif Oktavian Riyadi, Kelas: TI-1B, NIM: 260202003
function hitungTotal(array $dataMatrik): float {
    $total = 0;
    $jumlahBaris = count($dataMatrik);

    for ($baris = 0; $baris < $jumlahBaris; $baris++) {
        $jumlahKolom = count($dataMatrik[$baris]);
        for ($kolom = 0; $kolom < $jumlahKolom; $kolom++) {
            $total += (float)$dataMatrik[$baris][$kolom];
        }
    }
    return $total;
}

function hitungRataRata(array $dataMatrik): float {
    $total = hitungTotal($dataMatrik);
    $jumlahElemen = 0;
    $jumlahBaris = count($dataMatrik);

    for ($baris = 0; $baris < $jumlahBaris; $baris++) {
        $jumlahKolom = count($dataMatrik[$baris]);
        for ($kolom = 0; $jumlahKolom > $kolom; $kolom++) {
            $jumlahElemen++;
        }
    }

    if ($jumlahElemen === 0) {
        return 0;
    }

    return $total / $jumlahElemen;
}

$matrik = [];
if (isset($_POST['hitung']) && isset($_POST['matrik'])) {
    $matrik = $_POST['matrik'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Input Matriks 5x6</title>
</head>
<body>

    <h3>Input Data Matriks 5x6:</h3>
    <form method="POST" action="">
        <table border="1" cellpadding="5" cellspacing="0">
            <?php
            for ($i = 0; $i < 5; $i++) {
                echo "<tr>";
                for ($j = 0; $j < 6; $j++) {
                    $nilai = isset($matrik[$i][$j]) ? $matrik[$i][$j] : '';
                    echo "<td>";
                    echo "<input type='number' step='any' name='matrik[$i][$j]' value='$nilai' style='width: 60px; text-align: center;' required>";
                    echo "</td>";
                }
                echo "</tr>";
            }
            ?>
        </table>
        <br>
        <button type="submit" name="hitung">Hitung</button>
        <a href=""><button type="button">Reset</button></a>
    </form>

    <?php
    if (isset($_POST['hitung']) && !empty($matrik)) {
        echo "<hr>";
        
        $nilaiTotal = hitungTotal($matrik);
        $nilaiRataRata = hitungRataRata($matrik);

        echo "<b>Nilai Total:</b> " . $nilaiTotal . "<br>";
        echo "<b>Nilai Rata-rata:</b> " . number_format($nilaiRataRata, 2);
    }
    ?>

</body>
</html>