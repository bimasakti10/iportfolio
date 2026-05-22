<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data</title>
</head>
<body>

<h2>Tambah Data Siswa</h2>

<form action="../proses/tambah.php" method="POST">

    NIS :
    <br>
    <input type="text" name="nis">
    <br><br>

    Nama Siswa :
    <br>
    <input type="text" name="namasiswa">
    <br><br>

    Jenis Kelamin :
    <br>

    <input type="radio" name="jk" value="Laki-laki">
    Laki-laki

    <input type="radio" name="jk" value="Perempuan">
    Perempuan

    <br><br>

    Alamat :
    <br>
    <textarea name="alamat"></textarea>
    <br><br>

    Tanggal Lahir :
    <br>
    <input type="date" name="tanggallahir">
    <br><br>

    <button type="submit">Simpan</button>

</form>

</body>
</html>