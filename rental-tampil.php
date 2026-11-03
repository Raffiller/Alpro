<?php
$daftarMobil = [
    'Alphard' => ['produsen' => 'Toyota', 'biaya_sewa' => 1000000],
    'Pajeri' => ['produsen' => 'Mitsubishi', 'biaya_sewa' => 800000],
    'CR-V' => ['produsen' => 'Honda', 'biaya_sewa' => 700000],
    'X-Trail' => ['produsen' => 'Nissan', 'biaya_sewa' => 600000],
    'Terios' => ['produsen' => 'Daihatsu', 'biaya_sewa' => 500000],
];

function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function hitungTotalBiayaSewa(int $lamaPinjam, int $biayaSewaPerHari): int
{
    return $lamaPinjam * $biayaSewaPerHari;
}

function hitungDiskon(int $totalBiayaSewa, bool $member): int
{
    $persentaseDiskon = $member ? 10 : 5;

    return (int) ($totalBiayaSewa * $persentaseDiskon / 100);
}

function hitungTotalBayar(int $totalBiayaSewa, int $diskon): int
{
    return $totalBiayaSewa - $diskon;
}

function tampilkanBaris(string $label, string $nilai): void
{
    printf("%-23s : %s\n", escapeHtml($label), escapeHtml($nilai));
}

function tampilkanInformasiDataPenyewaan(
    string $noTransaksi,
    string $tanggal,
    string $namaCustomer,
    string $jenisIdentitas,
    string $alamat,
    bool $member,
    string $namaMobil,
    string $produsen,
    int $jumlah,
    int $lamaPinjam,
    int $biayaSewaPerHari,
    int $totalBiayaSewa,
    int $diskon,
    int $totalBayar
): void {
    echo "INFORMASI DATA PENYEWAAN\n\n";
    echo "DATA CUSTOMER :\n";
    tampilkanBaris('No. Transaksi', $noTransaksi);
    tampilkanBaris('Tgl. Sewa', $tanggal);
    tampilkanBaris('Nama Customer', $namaCustomer);
    tampilkanBaris('Jenis Identitas', $jenisIdentitas);
    tampilkanBaris('Alamat', $alamat);
    tampilkanBaris('Status', $member ? 'Member' : 'Non Member');

    echo "\nDATA TRANSAKSI SEWA :\n";
    tampilkanBaris('Nama Mobil', $namaMobil);
    tampilkanBaris('Produsen', $produsen);
    tampilkanBaris('Jumlah', (string) $jumlah);
    tampilkanBaris('Lama Pinjam', (string) $lamaPinjam);
    tampilkanBaris('By. Sewa/hari', (string) $biayaSewaPerHari);
    tampilkanBaris('Total Biaya Sewa', (string) $totalBiayaSewa);
    tampilkanBaris('Diskon', (string) $diskon);
    tampilkanBaris('Total Bayar', (string) $totalBayar);
}

$noTransaksi = is_string($_POST['no_transaksi'] ?? null) ? trim($_POST['no_transaksi']) : '';
$tanggal = is_string($_POST['tanggal'] ?? null) ? trim($_POST['tanggal']) : '';
$namaCustomer = is_string($_POST['nama_customer'] ?? null) ? trim($_POST['nama_customer']) : '';
$jenisIdentitas = is_string($_POST['jenis_identitas'] ?? null) ? trim($_POST['jenis_identitas']) : '';
$alamat = is_string($_POST['alamat'] ?? null) ? trim($_POST['alamat']) : '';
$namaMobil = is_string($_POST['nama_mobil'] ?? null) ? trim($_POST['nama_mobil']) : '';
$jumlahInput = filter_var($_POST['jumlah'] ?? null, FILTER_VALIDATE_INT);
$lamaPinjamInput = filter_var($_POST['lama_pinjam'] ?? null, FILTER_VALIDATE_INT);
$member = isset($_POST['member']) && $_POST['member'] === '1';

$tanggalValid = DateTimeImmutable::createFromFormat('!Y-m-d', $tanggal);
$dataValid = $_SERVER['REQUEST_METHOD'] === 'POST'
    && $noTransaksi !== ''
    && $tanggalValid !== false
    && $tanggalValid->format('Y-m-d') === $tanggal
    && $namaCustomer !== ''
    && in_array($jenisIdentitas, ['KTP', 'SIM'], true)
    && $alamat !== ''
    && isset($daftarMobil[$namaMobil])
    && $jumlahInput !== false
    && $jumlahInput > 0
    && $lamaPinjamInput !== false
    && $lamaPinjamInput > 0;

$jumlah = 0;
$lamaPinjam = 0;
$mobil = ['produsen' => '', 'biaya_sewa' => 0];
$totalBiayaSewa = 0;
$diskon = 0;
$totalBayar = 0;

if ($dataValid) {
    $jumlah = (int) $jumlahInput;
    $lamaPinjam = (int) $lamaPinjamInput;
    $mobil = $daftarMobil[$namaMobil];
    $totalBiayaSewa = hitungTotalBiayaSewa($lamaPinjam, $mobil['biaya_sewa']);
    $diskon = hitungDiskon($totalBiayaSewa, $member);
    $totalBayar = hitungTotalBayar($totalBiayaSewa, $diskon);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Informasi Data Penyewaan</title>
</head>
<body>
    <?php if (!$dataValid): ?>
        <h2>Informasi Data Penyewaan</h2>
        <p>Data penyewaan belum lengkap atau tidak valid. Silakan isi kembali form penyewaan.</p>
    <?php else: ?>
        <pre><?php tampilkanInformasiDataPenyewaan(
            $noTransaksi,
            $tanggal,
            $namaCustomer,
            $jenisIdentitas,
            $alamat,
            $member,
            $namaMobil,
            $mobil['produsen'],
            $jumlah,
            $lamaPinjam,
            $mobil['biaya_sewa'],
            $totalBiayaSewa,
            $diskon,
            $totalBayar
        ); ?></pre>
    <?php endif; ?>

    <a href="rental-input.php">Kembali ke Form Penyewaan</a>
</body>
</html>
