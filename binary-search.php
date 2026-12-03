<?php

    $data = [20, 13, 11, 10, 8, 7, 3];
    $cari = 10;
    $keterangan = "";

    function binary_search($data, $cari) {
        $low = 0;
        $high = count($data) - 1;
        $hasil = "tidak ditemukan";
        $posisi = -1;

        while ($low <= $high) {
            $mid = intval(($low + $high) / 2);
            if ($data[$mid] == $cari) {
                $hasil = "ditemukan";
                $posisi = $mid;
                break;
            } elseif ($data[$mid] < $cari) {
                $low = $mid + 1;
            } else {
                $high = $mid - 1;
            }
        }

        $hasil = [
            "status" => $hasil,
            "posisi" => $posisi
        ];
        return $hasil;
    }

    $searching = binary_search($data, $cari);
    if ($searching["posisi"] >= 0) {
        $keterangan = "Angka $cari <b> ' " . $searching["status"] . "</b>".
            "' dalam array.<br>Ditemukan pada indeks ke-" . $searching["posisi"] . "<br>";
    } else {
        $keterangan = "Angka $cari <b> ' " . $searching["status"] . "</b>".
            "' dalam array.<br>";
    }
    echo $keterangan;
?>