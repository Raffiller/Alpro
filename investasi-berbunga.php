<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Menghitung Total Investasi</title>
</head>
<body>

    <h2>Menghitung Total Investasi</h2>
    <hr>

    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">

        <label>Nama Investor :</label><br>
        <input type="text" name="nama" value="<?php echo htmlspecialchars($_POST['nama'] ?? ''); ?>"><br><br>

        <label>Modal Investasi :</label><br>
        <input type="number" name="modal" value="<?php echo htmlspecialchars($_POST['modal'] ?? '0'); ?>"><br><br>

        <label>Tanggal Investasi :</label><br>
        <input type="date" name="tanggal_inves" value="<?php echo htmlspecialchars($_POST['tanggal_inves'] ?? ''); ?>"><br><br>

        <label>Tanggal Ambil Investasi :</label><br>
        <input type="date" name="tanggal_ambil" value="<?php echo htmlspecialchars($_POST['tanggal_ambil'] ?? ''); ?>"><br><br>

        <hr>

        <button type="submit" name="hitung">Hitung</button>

    </form>

    <?php
    if (isset($_POST['hitung'])) {
        $nama  = htmlspecialchars($_POST['nama'] ?? '');
        $modal = (float) ($_POST['modal'] ?? 0);

        $tanggal_inves = $_POST['tanggal_inves'] ?? '';
        $tanggal_ambil = $_POST['tanggal_ambil'] ?? '';

        if ($tanggal_inves === '' || $tanggal_ambil === '') {
            echo '<hr><p style="color:red;">Tanggal Investasi dan Tanggal Ambil Investasi wajib diisi.</p>';
        } else {
            $tgl_inves = new DateTime($tanggal_inves);
            $tgl_ambil = new DateTime($tanggal_ambil);
            $selisih   = $tgl_inves->diff($tgl_ambil);

            // Lama investasi dalam satuan bulan
            $lama = ($selisih->y * 12) + $selisih->m;

            // Bunga majemuk (compound interest) 1% per bulan
            $rate       = 0.01;
            $bunga      = $modal * $rate;
            $total      = $modal * pow(1 + $rate, $lama);
            $keuntungan = $total - $modal;
    ?>

    <hr>
    <b>Hasil perhitungan :</b>
    <pre>
Nama Investor         : <?php echo $nama; ?>
Lama investasi        : <?php echo $lama; ?> bulan
Bunga tiap bulan 1%   : <?php echo number_format($bunga, 0, ',', ''); ?>
Keuntungan            : <?php echo number_format($keuntungan, 0, ',', ''); ?>
Total perolehan uang  : <?php echo number_format($total, 0, ',', ''); ?>
    </pre>

    <?php
        }
    }
    ?>

</body>
</html>