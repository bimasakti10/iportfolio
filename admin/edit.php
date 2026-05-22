<?php

include "../koneksi.php";

$nis = $_GET['nis'];

$data = mysqli_query($conn,
"SELECT * FROM siswa WHERE nis='$nis'");

$d = mysqli_fetch_array($data);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit</title>
</head>
<body>

<h2>Edit Data</h2>

<form action="../proses/edit.php" method="POST">

    <input type="hidden" name="nis_lama"
    value="<?= $d['nis'] ?>">

    NIS :
    <br>
    <input type="text" name="nis"
    value="<?= $d['nis'] ?>">
    <br><br>

    Nama :
    <br>
    <input type="text" name="namasiswa"
    value="<?= $d['namasiswa'] ?>">
    <br><br>

    JK :
    <br>

    <input type="radio" name="jk"
    value="Laki-laki"
    <?php if($d['jk']=="Laki-laki") echo "checked"; ?>>
    Laki-laki

    <input type="radio" name="jk"
    value="Perempuan"
    <?php if($d['jk']=="Perempuan") echo "checked"; ?>>
    Perempuan

    <br><br>

    Alamat :
    <br>
    <textarea name="alamat"><?= $d['alamat'] ?></textarea>
    <br><br>

    Tanggal Lahir :
    <br>
    <input type="date"
    name="tanggallahir"
    value="<?= $d['tanggallahir'] ?>">
    <br><br>

    <button type="submit">Update</button>

</form>

</body>
</html>