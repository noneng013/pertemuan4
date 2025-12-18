<!DOCTYPE html>
<html>
<head>
    <title>Hasil Perhitungan Luas</title>
</head>
<body>

    <h2>Hasil Perhitungan</h2>
    
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $panjang = (float) $_POST['panjang'];
        $lebar   = (float) $_POST['lebar'];
        $luas = $panjang * $lebar;
        echo "<h3>Deskripsi Perhitungan:</h3>";
        echo "<p>Perhitungan ini menggunakan operator perkalian (`*`) untuk mencari **Luas Persegi Panjang**.</p>";
        echo "<p>Rumus yang digunakan adalah: **Panjang &times; Lebar**.</p>";
        
        echo "<h3>Detail Hasil:</h3>";
        echo "<p>Panjang yang diinput: <strong>$panjang</strong></p>";
        echo "<p>Lebar yang diinput: <strong>$lebar</strong></p>";
        echo "<p>Hasil Luas: <strong>$panjang &times; $lebar = $luas</strong></p>";
        
        echo "<br><a href='form_luas.html'>Kembali ke Formulir</a>";
        
    } else {
        echo "<p>Anda harus mengisi formulir terlebih dahulu.</p>";
        echo "<a href='form_luas.html'>Kembali ke Formulir</a>";
    }
    ?>

</body>
</html>