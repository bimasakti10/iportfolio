<?php

include "../koneksi.php";

$idkelas = $_GET['idkelas'];

$data = mysqli_query($conn,
"SELECT * FROM kelas WHERE idkelas='$idkelas'");

$d = mysqli_fetch_array($data);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Kelas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Edit Kelas</h2>

<form action="../proses/edit_kelas.php" method="POST">

    <input type="hidden"
    name="idkelas"
    value="<?= $d['idkelas']; ?>">

    <label>Nama Kelas</label>

    <input type="text"
    name="namakelas"
    value="<?= $d['namakelas']; ?>"
    class="form-control mb-3">

    <label>NIS</label>

    <input type="text"
    name="nis"
    value="<?= $d['nis']; ?>"
    class="form-control mb-3">

    <button class="btn btn-success">
        Update
    </button>

</form>

</body>
</html>