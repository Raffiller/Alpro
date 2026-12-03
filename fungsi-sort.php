<?php
    $data = [80, 22, 17, 7, 46, 32, 5, 75];
    $temp;
    $arr = "";

    echo "<p><b>Array sebelum proses sorting dengan fungsi <i>sort()</i>.</b></p>";
    for ($i = 0; $i < count($data); $i++) {
        if ($i < count($data) - 1) {
            $arr = $arr . $data[$i] . ", ";
        } else {
            $arr = $arr . $data[$i];
        }
    }
    echo "Data = [ " . $arr . "]<br>";

    // Pemanggilan fungsi sort()
    sort($data);

    echo "<br><hr>";
    $arr = "";
    echo "<p><b>Array setelah proses sorting dengan fungsi <i>sort()</i>.</b></p>";
    for ($i = 0; $i < count($data); $i++) {
        if ($i < count($data) - 1) {
            $arr = $arr . $data[$i] . ", ";
        } else {
            $arr = $arr . $data[$i];
        }
    }
    echo "Data = [ " . $arr . "]<br>";
?>
