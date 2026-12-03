<?php

    $data = [10, 9, 13, 20, 11, 8, 7];

    $cari = 11;
    $hasil = "tidak ditemukan";
    $keterangan = "";
    $posisi = -1;

    for ($i = 0; $i < count($data); $i++) {
        if ($data[$i] == $cari) {
            $hasil = "ditemukan";
            $posisi = $i;
            break;
        }
    }

    if ($hasil == "ditemukan") {
        $keterangan = "Angka $cari ditemukan pada indeks ke-$posisi";
            "Ditemukan pada indeks ke-" . $posisi . "<br>";
    } else {
        $keterangan = "Angka $cari tidak ditemukan dalam array";
    }
    echo $keterangan . "<br>";
?>