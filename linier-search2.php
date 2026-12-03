<?php

    $data = [10, 9, 13, 20, 11, 8, 7];
    $cari = 10;
    $keterangan = "";

    function linier_search($data, $cari) {
        $hasil = "tidak ditemukan";
        $posisi = -1;

        for ($i = 0; $i < count($data); $i++) {
            if ($data[$i] == $cari) {
                $hasil = "ditemukan";
                $posisi = $i;
                break;
            }
        }

        $hasil = [
            "status" => $hasil,
            "posisi" => $posisi
        ];
        return $hasil;
    }

    $searching = linier_search($data, $cari);
    if ($searching["posisi"] >= 0) {
        $keterangan = "Angka $cari <b> ' " . $searching["status"] . "</b>".
            "' dalam array.<br>Ditemukan pada indeks ke-" . $searching["posisi"] . "<br>";
    } else {
        $keterangan = "Angka $cari <b> ' " . $searching["status"] . "</b>".
            "' dalam array.<br>";
    }
    echo $keterangan;
?>