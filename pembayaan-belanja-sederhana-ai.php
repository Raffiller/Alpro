<?php
// filepath: c:\xampp\htdocs\dashboard\kancil\KERKOM.php

$nama_game = "";
$nominal_topup = 0;
$harga = 0;
$subtotal = 0;
$diskon = 0;
$biaya_admin = 2500;
$total_bayar = 0;
$diproses = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama_game = htmlspecialchars(trim($_POST["nama_game"] ?? ""));
    $nominal_topup = filter_input(INPUT_POST, "nominal_topup", FILTER_VALIDATE_INT);
    $harga = filter_input(INPUT_POST, "harga", FILTER_VALIDATE_INT);

    if (
        $nama_game !== "" &&
        $nominal_topup !== false &&
        $harga !== false &&
        $nominal_topup > 0 &&
        $harga > 0
    ) {
        $subtotal = $nominal_topup * $harga;

        // Diskon 5% jika subtotal minimal Rp100.000
        $diskon = $subtotal >= 100000 ? 0.05 * $subtotal : 0;

        $total_bayar = $subtotal - $diskon + $biaya_admin;
        $diproses = true;
    }
}

function rupiah($angka)
{
    return "Rp " . number_format($angka, 0, ",", ".");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Top Up Game</title>
</head>
<body>
    <h2>Program Top Up Game</h2>

    <form method="post">
        <label>Nama Game:</label><br>
        <input type="text" name="nama_game" required><br><br>

        <label>Jumlah Top Up:</label><br>
        <input type="number" name="nominal_topup" min="1" required><br><br>

        <label>Harga Satuan:</label><br>
        <input type="number" name="harga" min="1" required><br><br>

        <button type="submit">Proses Top Up</button>
    </form>

    <?php if ($_SERVER["REQUEST_METHOD"] === "POST" && !$diproses): ?>
        <p style="color: red;">Data top up tidak valid.</p>
    <?php endif; ?>

    <?php if ($diproses): ?>
        <h3>Rincian Top Up</h3>
        <p>Nama game: <?= $nama_game ?></p>
        <p>Jumlah top up: <?= $nominal_topup ?></p>
        <p>Subtotal: <?= rupiah($subtotal) ?></p>
        <p>Diskon: <?= rupiah($diskon) ?></p>
        <p>Biaya admin: <?= rupiah($biaya_admin) ?></p>
        <strong>Total pembayaran: <?= rupiah($total_bayar) ?></strong>
    <?php endif; ?>
</body>
</html>