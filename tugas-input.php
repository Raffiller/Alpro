<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Penjualan</title>
    <style>
        body { max-width: 760px; margin: 32px auto; padding: 0 20px; color: #202a31; font: 16px/1.5 Arial, sans-serif; }
        h1 { font-size: 28px; }
        h2 { margin-top: 28px; font-size: 19px; }
        fieldset { margin: 18px 0; padding: 18px; border: 1px solid #b9c3c8; }
        label { display: block; margin-top: 12px; }
        input[type="text"], input[type="date"], input[type="number"], textarea { box-sizing: border-box; width: min(100%, 440px); padding: 8px; font: inherit; }
        textarea { min-height: 88px; resize: vertical; }
        .check { display: flex; align-items: center; gap: 8px; }
        button { padding: 9px 18px; border: 0; background: #176b64; color: white; font: inherit; cursor: pointer; }
        button:hover { background: #10554f; }
    </style>
</head>
<body>
    <h1>Form Penjualan</h1>
    <form method="post" action="tugas-tampil.php">
        <fieldset>
            <legend><strong>Data Customer</strong></legend>

            <label for="no_transaksi">No. Transaksi</label>
            <input type="text" id="no_transaksi" name="no_transaksi" maxlength="30" required>

            <label for="tanggal">Tanggal</label>
            <input type="date" id="tanggal" name="tanggal" value="<?= date('Y-m-d') ?>" required>

            <label for="nama_customer">Nama Customer</label>
            <input type="text" id="nama_customer" name="nama_customer" maxlength="100" required>

            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" maxlength="300" required></textarea>

            <label class="check">
                <input type="checkbox" name="member" value="1">
                Member
            </label>
        </fieldset>

        <fieldset>
            <legend><strong>Data Transaksi</strong></legend>

            <label for="nama_barang">Nama Barang</label>
            <input type="text" id="nama_barang" name="nama_barang" maxlength="100" required>

            <label for="jumlah">Jumlah</label>
            <input type="number" id="jumlah" name="jumlah" min="1" step="1" required>

            <label for="harga">Harga satuan (Rp.)</label>
            <input type="number" id="harga" name="harga" min="0" step="1" required>
        </fieldset>

        <button type="submit">Proses Penjualan</button>
    </form>
</body>
</html>