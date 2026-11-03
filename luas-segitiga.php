<!DOCTYPE html>
<html lang="en">
<head>
    <title>Aplikasi Segitiga</title>
</head>
<body>
    <form method="POST">
        <p><h3>Aplikasi hitung Luas Segitiga</h3></p><hr>
        <p>
            <label>
                Masukan Alas : <br>
                <input type="number" name="alas" oneclick="this.select()"><br>
                Masukan Tinggi : <br>
                <input type="number" name="tinggi" oneclick="this.select()">
            </label><hr>
        </p>
        <p>
            <input type="submit" name="hitung" value="Hitung Luas">
        </p>
        <p>
            <b><h4>Hasil : </h4></b>
        </p>
    </form>

        <?php
            if (isset($_POST['hitung'])) {
                $alas = $_POST['alas'];
                $tinggi = $_POST['tinggi'];
                
                $luas = 0.5 * $alas * $tinggi;
                echo "<p>Luas Segitiga adalah: " . $luas . "</p>";
            }

        ?>
    </body>
</html>