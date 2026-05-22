<?php

include "../koneksi.php";

$nama = $_POST['nama'];
$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];
$level = $_POST['level'];

mysqli_query($conn,

"INSERT INTO akun
(nama, username, email, password, level)

VALUES

('$nama','$username','$email','$password','$level')"

);

header("Location: ../admin/akun.php");

?>