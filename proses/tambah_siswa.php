<?php

include "../koneksi.php";

$nis = $_POST['nis'];
$namasiswa = $_POST['namasiswa'];
$jk = $_POST['jk'];
$alamat = $_POST['alamat'];
$tanggallahir = $_POST['tanggallahir'];

mysqli_query($conn,

"INSERT INTO siswa
(nis, namasiswa, jk, alamat, tanggallahir)

VALUES

('$nis','$namasiswa','$jk','$alamat','$tanggallahir')"

);

header("Location: ../admin/siswa.php");

?>