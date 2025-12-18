<!DOCTYPE html>
<html>
<head>
    <title>Hasil Biodata</title>
</head>
<body>

    <h2>Hasil Biodata yang Diinput</h2>
    
    <?php
       if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nama    = htmlspecialchars($_POST['nama']);
        $jurusan = htmlspecialchars($_POST['jurusan']);
        $umur    = htmlspecialchars($_POST['umur']);

        echo "<p><strong>Nama:</strong> $nama</p>";
        echo "<p><strong>Jurusan:</strong> $jurusan</p>";
        echo "<p><strong>Umur:</strong> $umur tahun</p>";
        
        echo "<br><a href='biodata.html'>Kembali ke Formulir</a>";
        
    } else {
        echo "<p>Anda harus mengisi formulir terlebih dahulu.</p>";
        echo "<a href='biodata.html'>Kembali ke Formulir</a>";
    }
    ?>

</body>
</html>