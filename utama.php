<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: index.php"); exit; }
if (isset($_GET['logout'])) { session_destroy(); header("Location: index.php"); exit; }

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

$menu = isset($_GET['menu']) ? $_GET['menu'] : "";
?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Halaman Utama</title></head>
<body>
<h2>Administrasi Data Penduduk Desa</h2>
<p>Login sebagai: <b><?php echo htmlspecialchars($_SESSION['user']); ?></b></p>
<p>
    <a href="utama.php?menu=buat">1. Buat Database</a><br>
    <a href="tambah.php">2. Tambah Data</a><br>
    <a href="utama.php?menu=ubah">3. Ubah/Hapus</a><br>
    <a href="utama.php?menu=cari">4. Cari Data</a><br>
    <a href="utama.php?menu=tampil">5. Tampil Semua</a><br>
    <a href="utama.php?logout=1">Logout</a>
</p>
<hr>
<?php
if ($menu == "buat") {
    // 1. Membuat database (file) penduduk
    if (!file_exists("biodata.txt")) {
        $file = fopen("biodata.txt", "w");
        fclose($file);
        echo "Berhasil membuat File baru (biodata.txt)";
    } else {
        echo "File sudah ada";
    }
} elseif ($menu == "tampil" || $menu == "ubah" || $menu == "cari") {
    $aksi = ($menu == "ubah" || $menu == "cari");   // tampil = hanya lihat, tanpa Ubah/Hapus
    $kata = "";
    if ($menu == "cari") {
        $kata = isset($_GET['kata']) ? trim($_GET['kata']) : "";
        echo "<form method='get'><input type='hidden' name='menu' value='cari'>
              Nama: <input type='text' name='kata' value='" . htmlspecialchars($kata) . "'>
              <button type='submit'>Cari</button></form><br>";
    }
    if (!file_exists("biodata.txt")) {
        echo "Database belum dibuat. Pilih menu <b>Buat Database</b> dahulu.";
    } else {
        if ($menu == "cari") $judul = "HASIL PENCARIAN";
        elseif ($menu == "ubah") $judul = "UBAH / HAPUS DATA PENDUDUK";
        else $judul = "DATA SELURUH PENDUDUK";
        echo "<b>$judul</b><br><br>";

        echo "<table border='1' cellpadding='5' cellspacing='0'><tr><th>No</th><th>Nama</th>";
        if ($aksi) echo "<th>Aksi</th>";
        echo "</tr>";

        $ada = false;
        $semua = bacaData();                       // index asli dipakai untuk ubah/hapus
        foreach ($semua as $i => $nama) {
            if ($menu == "cari" && ($kata == "" || stripos($nama, $kata) !== 0)) continue;
            $ada = true;
            echo "<tr><td>" . ($i + 1) . "</td><td>" . htmlspecialchars($nama) . "</td>";
            if ($aksi) {
                echo "<td><a href='ubah.php?id=$i'>Ubah</a> |
                      <a href='hapus.php?id=$i' onclick=\"return confirm('Hapus data ini?')\">Hapus</a></td>";
            }
            echo "</tr>";
        }
        if (!$ada) echo "<tr><td colspan='" . ($aksi ? 3 : 2) . "'>Data tidak ditemukan / kosong</td></tr>";
        echo "</table>";
    }
} else {
    echo "Silakan pilih menu di atas.";
}
?>
</body></html>