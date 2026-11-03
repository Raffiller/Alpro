<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Aplikasi Sewa Warnet</title>
    </head>
    <body>
        <h3>Aplikasi Sewa Warnet</h3><hr>
        <form method="POST">
            <p>
                <label>Waktu Mulai (hh:mm)</label><br>
                <input type="number" name="jam1" value="0" style="width: 40px" min="0" max="24"
                onclick="this.select()">
                <input type="number" name="menit1" value="0" style="width: 40px" min="0" max="59"
                onclick="this.select()"><br>

                <label>Waktu Selesai (hh:mm)</label><br>
                <input type="number" name="jam2" value="0" style="width: 40px" min="0" max="24"
                onclick="this.select()">
                <input type="number" name="menit2" value="0" style="width: 40px" min="0" max="59"
                onclick="this.select()">
            </p><hr>
            <input type="submit" name="hitung" value="Hitung">
        </form>

        <?php
        if (isset($_POST['hitung'])) {
            $jam_mulai = $_POST['jam1'];
            $menit_mulai = $_POST['menit1'];
            $jam_selesai = $_POST['jam2'];
            $menit_selesai = $_POST['menit2'];


            $tarif=150;
            $lama= (($jam_selesai*60)+$menit_selesai)-(($jam_mulai*60)+$menit_mulai);
            $biaya= $lama * $tarif;
            echo "<b><h4>Hasil Perhitungan : </h4></b>";
            echo "Biaya Sewa Warnet : Rp. $biaya <br>";

            printf("Waktu sewa warnet: %0.2d jam, %0.2d menit", $lama/60, $lama%60);
        }
        ?>
    </body>
</html>