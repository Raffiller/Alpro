<?php
    $data = [80, 22, 17, 7, 46, 32, 5, 75];
    $temp;
    $arr = "";

    echo "<p><b>Array sebelum proses sorting (<i>Selection Sort</i>).</b></p>";
    for ($i = 0; $i < count($data); $i++) {
        if ($i < count($data) - 1) {
            $arr = $arr . $data[$i] . ", ";
        } else {
            $arr = $arr . $data[$i];
        }
    }
    echo "Data = [ " . $arr . "]<br>";

    // Logika proses Selection Sort (Seleksi Maksimum)
    for ($i = count($data) - 1; $i >= 0; $i--) {
        $indekMaks = 0;
        for ($j = 0; $j <= $i; $j++) {
            if ($data[$j] > $data[$indekMaks]) {
                $indekMaks = $j;
            }
        }
        $temp = $data[$indekMaks];
        $data[$indekMaks] = $data[$i];
        $data[$i] = $temp;
    }

    echo "<br><hr>";
    $arr = "";
    echo "<p><b>Array setelah proses sorting (<i>Selection Sort</i>).</b></p>";
    for ($i = 0; $i < count($data); $i++) {
        if ($i < count($data) - 1) {
            $arr = $arr . $data[$i] . ", ";
        } else {
            $arr = $arr . $data[$i];
        }
    }
    echo "Data = [ " . $arr . "]<br>";
?>
