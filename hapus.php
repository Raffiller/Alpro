<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: index.php"); exit; }

$data = array();
if (file_exists("biodata.txt")) {
    $file = fopen("biodata.txt", "r");
    while (!feof($file)) {
        $baris = trim(fgets($file));
        if ($baris != "") $data[] = $baris;
    }
    fclose($file);
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : -1;
if (isset($data[$id])) {
    unset($data[$id]);
    $file = fopen("biodata.txt", "w");
    foreach ($data as $nama) fputs($file, $nama . "\n");
    fclose($file);
}
header("Location: utama.php?menu=ubah");
exit;