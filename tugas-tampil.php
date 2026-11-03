<?php
function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function hitungTotalBelanja(int $jumlah, float $harga, float &$totalBelanja): void
{
    $totalBelanja = $jumlah * $harga;
}

function hitungDiskon(float $totalBelanja, bool $member, float &$persentaseDiskon, float &$diskon): void
{
    $persentaseDiskon = 0;

    if ($member) {
        if ($totalBelanja >= 1000000) {
            $persentaseDiskon = 10;
        } elseif ($totalBelanja >= 500000) {
            $persentaseDiskon = 5;
        } elseif ($totalBelanja > 100000) {
            $persentaseDiskon = 3;
        }
    } elseif ($totalBelanja >= 1000000) {
        $persentaseDiskon = 2;
    }

    $diskon = $totalBelanja * $persentaseDiskon / 100;
}

function hitungTotalBayar(float $totalBelanja, float $diskon, float &$totalBayar): void
{
    $totalBayar = $totalBelanja - $diskon;
}

function tampilkanData(string $label, string $nilai): void
{
    echo '<div class="row"><strong>' . escapeHtml($label) . '</strong><span>' . escapeHtml($nilai) . '</span></div>';
}

$sudahDikirim = $_SERVER['REQUEST_METHOD'] === 'POST';
$noTransaksi = trim($_POST['no_transaksi'] ?? '');
$tanggal = trim($_POST['tanggal'] ?? '');
$namaCustomer = trim($_POST['nama_customer'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$namaBarang = trim($_POST['nama_barang'] ?? '');
$jumlahInput = filter_var($_POST['jumlah'] ?? null, FILTER_VALIDATE_INT);
$hargaInput = filter_var($_POST['harga'] ?? null, FILTER_VALIDATE_FLOAT);
$member = isset($_POST['member']) && $_POST['member'] === '1';
$dataValid = $sudahDikirim
    && $noTransaksi !== ''
    && $tanggal !== ''
    && $namaCustomer !== ''
    && $alamat !== ''
    && $namaBarang !== ''
    && $jumlahInput !== false
    && $jumlahInput > 0
    && $hargaInput !== false
    && $hargaInput >= 0;

$jumlah = 0;
$harga = 0;
$totalBelanja = 0;
$persentaseDiskon = 0;
$diskon = 0;
$totalBayar = 0;

if ($dataValid) {
    $jumlah = (int) $jumlahInput;
    $harga = (float) $hargaInput;

    hitungTotalBelanja($jumlah, $harga, $totalBelanja);
    hitungDiskon($totalBelanja, $member, $persentaseDiskon, $diskon);
    hitungTotalBayar($totalBelanja, $diskon, $totalBayar);
}

function formatRupiah(float $nilai): string
{
    return 'Rp ' . number_format($nilai, 0, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Informasi Data Penjualan</title>
    <style>
        body { max-width: 760px; margin: 32px auto; padding: 0 20px; color: #202a31; font: 16px/1.5 Arial, sans-serif; }
        h1 { font-size: 28px; }
        h2 { margin-top: 26px; font-size: 19px; }
        .row { display: grid; grid-template-columns: minmax(145px, 210px) 1fr; gap: 12px; padding: 5px 0; border-bottom: 1px solid #e0e5e7; }
        .row strong::after { content: ':'; float: right; }
        .total { font-weight: bold; }
        .error { padding: 12px; border-left: 4px solid #a33; background: #fff1f0; }
        a { display: inline-block; margin-top: 22px; color: #176b64; }
        @media (max-width: 480px) { .row { grid-template-columns: 1fr; gap: 0; } .row strong::after { float: none; } }
    </style>
</head>
<body>
    <h1>Informasi Data Penjualan</h1>

    <?php if (!$dataValid): ?>
        <p class="error">Data transaksi belum lengkap atau jumlah/harga tidak valid. Silakan isi kembali form penjualan.</p>
    <?php else: ?>
        <h2>Data Customer</h2>
        <?php
        tampilkanData('No. Transaksi', $noTransaksi);
        tampilkanData('Tgl. Transaksi', $tanggal);
        tampilkanData('Nama Customer', $namaCustomer);
        tampilkanData('Alamat', $alamat);
        tampilkanData('Status', $member ? 'Member' : 'Non Member');
        ?>

        <h2>Data Transaksi</h2>
        <?php
        tampilkanData('Nama Barang', $namaBarang);
        tampilkanData('Jumlah', (string) $jumlah);
        tampilkanData('Harga satuan', formatRupiah($harga));
        tampilkanData('Total Belanja', formatRupiah($totalBelanja));
        tampilkanData('Diskon (' . $persentaseDiskon . '%)', formatRupiah($diskon));
        echo '<div class="row total"><strong>Total Bayar</strong><span>' . escapeHtml(formatRupiah($totalBayar)) . '</span></div>';
        ?>
    <?php endif; ?>

    <a href="tugas-input.php">Kembali ke Form Penjualan</a>
</body>
</html>