<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Penyewaan</title>
</head>
<body>
    <h2>Form Penyewaan</h2>
    <hr>

    <form method="post" action="rental-tampil.php">
        <h3>Data Customer:</h3>

        <label for="no_transaksi">No. Sewa:</label><br>
        <input type="text" id="no_transaksi" name="no_transaksi" maxlength="30" required><br>

        <label for="tanggal">Tanggal Sewa:</label><br>
        <input type="date" id="tanggal" name="tanggal" value="<?= htmlspecialchars(date('Y-m-d'), ENT_QUOTES, 'UTF-8') ?>" required><br>

        <label for="nama_customer">Nama Customer:</label><br>
        <input type="text" id="nama_customer" name="nama_customer" maxlength="100" required><br>

        <label for="jenis_identitas">Jenis Identitas:</label><br>
        <select id="jenis_identitas" name="jenis_identitas" required>
            <option value="KTP">KTP</option>
            <option value="SIM">SIM</option>
        </select><br>

        <label for="alamat">Alamat:</label><br>
        <textarea id="alamat" name="alamat" maxlength="600" required></textarea><br>
        <style>
            textarea {
                width: 300px;
                height: 100px;
            }       

        <label>
            <input type="checkbox" name="member" value="1">
            Member
        </label>

        <hr>
        <h3>Data Transaksi Sewa:</h3>

        <label for="nama_mobil">Nama Mobil:</label><br>
        <select id="nama_mobil" name="nama_mobil" required>
            <option value="Alphard">Alphard</option>
            <option value="Pajeri">Pajeri</option>
            <option value="CR-V">CR-V</option>
            <option value="X-Trail">X-Trail</option>
            <option value="Terios">Terios</option>
        </select><br>

        <label for="jumlah">Jumlah:</label><br>
        <input type="number" id="jumlah" name="jumlah" min="1" step="1" required><br>

        <label for="lama_pinjam">Lama Pinjam:</label><br>
        <input type="number" id="lama_pinjam" name="lama_pinjam" min="1" step="1" required>
        hari<br>

        <hr>
        <button type="submit">Proses</button>
    </form>
</body>
</html>
