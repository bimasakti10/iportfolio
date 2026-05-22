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
    <title>Edit Siswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Edit Siswa</h2>

<form action="../proses/edit_siswa.php" method="POST">

    <input type="hidden"
    name="nis_lama"
    value="<?= $d['nis']; ?>">

    <label>NIS</label>

    <input type="text"
    name="nis"
    value="<?= $d['nis']; ?>"
    class="form-control mb-3">

    <label>Nama Siswa</label>

    <input type="text"
    name="namasiswa"
    value="<?= $d['namasiswa']; ?>"
    class="form-control mb-3">

    <label>Jenis Kelamin</label>

    <select name="jk"
    class="form-control mb-3">

        <option value="Laki-laki"
        <?php if($d['jk']=="Laki-laki") echo "selected"; ?>>
            Laki-laki
        </option>

        <option value="Perempuan"
        <?php if($d['jk']=="Perempuan") echo "selected"; ?>>
            Perempuan
        </option>

    </select>

    <label>Alamat</label>

    <textarea name="alamat"
    class="form-control mb-3"><?= $d['alamat']; ?></textarea>

    <label>Tanggal Lahir</label>

    <input type="date"
    name="tanggallahir"
    value="<?= $d['tanggallahir']; ?>"
    class="form-control mb-3">

    <button class="btn btn-warning">
        Update
    </button>

</form>

</body>
</html>