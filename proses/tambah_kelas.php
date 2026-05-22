<?php

include "../koneksi.php";

$namakelas = $_POST['namakelas'];
$nis = $_POST['nis'];

mysqli_query($conn,

"INSERT INTO kelas
(namakelas, nis)

VALUES

('$namakelas','$nis')"

);

header("Location: ../admin/kelas.php");

?>