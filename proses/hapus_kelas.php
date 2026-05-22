<?php

include "../koneksi.php";

$idkelas = $_GET['idkelas'];

mysqli_query($conn,

"DELETE FROM kelas
WHERE idkelas='$idkelas'"

);

header("Location: ../admin/kelas.php");

?>