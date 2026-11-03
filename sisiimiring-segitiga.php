<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Aplikasi Segitiga</title>
    </head>
    <body>
        <form method="POST">
            <p><h3>Aplikasi hitung Sisi Miring Segitiga</h3></p><hr>
            <p>
                <label>
                    Masukan Sisi Tegak : <br>
                    <input type="number" name="sisi_tegak" placeholder="Masukan angka" onclick="this.select()"><br>
                    Masukan Alas : <br>
                    <input type="number" name="alas" placeholder="Masukan angka" onclick="this.select()"><br>
                    Masukan Keliling : <br>
                    <input type="number" name="keliling" placeholder="Masukan angka" onclick="this.select()">
                </label><hr>
            </p>
            <p>
                <input type="submit" name="hitung" value="Hitung Sisi Miring">
            </p>
            <p>
                <b><h4>Hasil : </h4></b>
            </p>
        </form>

        <?php
            if (isset($_POST['hitung'])) {
                $tegak =(float)$_POST['sisi_tegak'];
                $alas = (float)$_POST['alas'];
                $keliling = (float)$_POST['keliling'];
                
                $sisi_miring = $keliling - ($tegak + $alas);
                echo "Sisi Miring Segitiga dengan sisi tegak " . $tegak . ", alas " . $alas . ", dan keliling " . $keliling . " adalah: " . $sisi_miring. "<br>";
            }
        ?>
    </body>
</html>