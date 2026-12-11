<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: index.php"); exit; }

function bacaData() {
    $arr = array();
    if (!file_exists("biodata.txt")) return $arr;
    $file = fopen("biodata.txt", "r");
    while (!feof($file)) {
        $baris = trim(fgets($file));
        if ($baris != "") $arr[] = $baris;
    }
    fclose($file);
    return $arr;
}

$data = bacaData();
$id = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : -1;
if (!isset($data[$id])) { echo "Data tidak ditemukan. <a href='utama.php?menu=ubah'>Kembali</a>"; exit; }

if (isset($_POST['ubah'])) {
    $baru = trim($_POST['nama']);
    if ($baru != "") {
        $data[$id] = $baru;
        $file = fopen("biodata.txt", "w");     // mode w: tulis ulang seluruh isi
        foreach ($data as $nama) fputs($file, $nama . "\n");
        fclose($file);
        header("Location: utama.php?menu=ubah");
        exit;
    }
}
?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Ubah Data</title></head>
<body>
<h2>Ubah Data Penduduk</h2>
<form method="post">
    <input type="hidden" name="id" value="<?php echo $id; ?>">
    Nama Penduduk<br>
    <input type="text" name="nama" value="<?php echo htmlspecialchars($data[$id]); ?>" required><br><br>
    <button type="submit" name="ubah">Simpan Perubahan</button>
    </form>
    <p><a href="utama.php?menu=ubah">Batal</a></p>
</body></html>