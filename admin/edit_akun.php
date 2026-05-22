<?php

include "../koneksi.php";

$idakun = $_GET['idakun'];

$data = mysqli_query($conn,
"SELECT * FROM akun WHERE idakun='$idakun'");

$d = mysqli_fetch_array($data);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Akun</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Edit Akun</h2>

<form action="../proses/edit_akun.php" method="POST">

    <input type="hidden"
    name="idakun"
    value="<?= $d['idakun']; ?>">

    <label>Nama</label>

    <input type="text"
    name="nama"
    value="<?= $d['nama']; ?>"
    class="form-control mb-3">

    <label>Username</label>

    <input type="text"
    name="username"
    value="<?= $d['username']; ?>"
    class="form-control mb-3">

    <label>Email</label>

    <input type="email"
    name="email"
    value="<?= $d['email']; ?>"
    class="form-control mb-3">

    <label>Password</label>

    <input type="text"
    name="password"
    value="<?= $d['password']; ?>"
    class="form-control mb-3">

    <label>Level</label>

   <input type="text"
name="level"
value="<?= $d['level']; ?>"
class="form-control mb-3"
placeholder="1 = siswa, 2 = kelas, 3 = admin">

    <button class="btn btn-primary">
        Update
    </button>

</form>

</body>
</html>