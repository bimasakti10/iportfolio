<?php

session_start();

include "koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($conn,

"SELECT * FROM akun

WHERE username='$username'
AND password='$password'"

);

$cek = mysqli_num_rows($query);

if($cek > 0){

    $data = mysqli_fetch_array($query);

    $_SESSION['login'] = true;

    $_SESSION['level'] = $data['level'];

    $_SESSION['username'] = $data['username'];

    /*
    |-----------------------------------
    | CEK LEVEL USER
    |-----------------------------------
    */

    if($data['level'] == 1){

        header("Location: admin/siswa.php");

    }elseif($data['level'] == 2){

        header("Location: admin/kelas.php");

    }elseif($data['level'] == 3){

        header("Location: admin/akun.php");

    }

}else{

    echo "
    <script>
        alert('Username atau Password Salah');
        window.location='login.php';
    </script>
    ";

}

?>