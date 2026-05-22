<?php

include "../koneksi.php";

$nis_lama = $_POST['nis_lama'];

$nis = $_POST['nis'];
$namasiswa = $_POST['namasiswa'];
$jk = $_POST['jk'];
$alamat = $_POST['alamat'];
$tanggallahir = $_POST['tanggallahir'];

mysqli_query($conn,

"UPDATE siswa SET

nis='$nis',
namasiswa='$namasiswa',
jk='$jk',
alamat='$alamat',
tanggallahir='$tanggallahir'

WHERE nis='$nis_lama'"

);

header("Location: ../admin/siswa.php");

?>