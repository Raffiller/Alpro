<?php
// filepath: c:\xampp\htdocs\dashboard\kancil\seleksi-switch.php
$bunyi = '';

if (isset($_POST['proses'])) {
    $sila = (int) $_POST['sila'];

    switch ($sila) {
        case 1:
            $bunyi = '1. Ketuhanan Yang Maha Esa';
            break;
        case 2:
            $bunyi = '2. Kemanusiaan yang Adil dan Beradab';
            break;
        case 3:
            $bunyi = '3. Persatuan Indonesia';
            break;
        case 4:
            $bunyi = '4. Kerakyatan yang Dipimpin oleh Hikmat Kebijaksanaan dalam Permusyawaratan Perwakilan';
            break;
        case 5:
            $bunyi = '5. Keadilan Sosial bagi Seluruh Rakyat Indonesia';
            break;
        default:
            $bunyi = 'Nomor sila tidak valid.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Seleksi SWITCH</title>
</head>
<body>
    <h2>Seleksi dengan SWITCH</h2>
    <hr>

    <h3>PANCASILA</h3>
    <ol>
        <li>Ketuhanan Yang Maha Esa</li>
        <li>Kemanusiaan yang Adil dan Beradab</li>
        <li>Persatuan Indonesia</li>
        <li>Kerakyatan yang Dipimpin oleh Hikmat Kebijaksanaan dalam Permusyawaratan Perwakilan</li>
        <li>Keadilan Sosial bagi Seluruh Rakyat Indonesia</li>
    </ol>

    <hr>

    <form method="post">
        Masukkan nomor sila:
        <input type="number" name="sila" min="1" max="5" required>
        <button type="submit" name="proses">Bunyi Sila</button>
    </form>

    <h3>Keterangan:</h3>
    <i><?= htmlspecialchars($bunyi) ?></i>
</body>
</html>