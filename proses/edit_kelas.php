<?php

include "../koneksi.php";

$idkelas = $_POST['idkelas'];

$namakelas = $_POST['namakelas'];
$nis = $_POST['nis'];

mysqli_query($conn,

"UPDATE kelas SET

namakelas='$namakelas',
nis='$nis'

WHERE idkelas='$idkelas'"

);

header("Location: ../admin/kelas.php");

?>