<?php

include "../koneksi.php";

$idakun = $_POST['idakun'];

$nama = $_POST['nama'];
$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];
$level = $_POST['level'];

mysqli_query($conn,

"UPDATE akun SET

nama='$nama',
username='$username',
email='$email',
password='$password',
level='$level'

WHERE idakun='$idakun'"

);

header("Location: ../admin/akun.php");

?>