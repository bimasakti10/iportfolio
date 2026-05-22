<?php

include "../koneksi.php";

$idakun = $_GET['idakun'];

mysqli_query($conn,

"DELETE FROM akun
WHERE idakun='$idakun'"

);

header("Location: ../admin/akun.php");

?>