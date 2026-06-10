<!DOCTYPE html>
<html>
<head>
    <title>Form Input PHP</title>
</head>
<body>

    <form action="" method="POST">
        <label>Nama:</label><br>
        <input type="text" name="nama"><br>
        <label>Alamat:</label><br>
        <input type="text" name="alamat"><br><br>
        <input type="submit" name="submit" value="Submit">
    </form>

    <hr>

    <?php
    if (isset($_POST['submit'])) {
        $nama = $_POST['nama'];
        $alamat = $_POST['alamat'];

        echo "<h3>Hasil Output:</h3>";
        echo "Nama: " . $nama . "<br>";
        echo "Alamat: " . $alamat;
    }
    ?>

</body>
</html>