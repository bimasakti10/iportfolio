<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../login.php");
    exit;
}

if($_SESSION['level'] != 2)
if($_SESSION['level'] != 3){

?>

<!DOCTYPE html>
<html>
<head>

<title>Akses Ditolak</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background: #f4f6f9;
}

.box{
    width: 400px;
    margin: 120px auto;
    background: white;
    padding: 40px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

</style>

</head>
<body>

<div class="box">

<h2 class="text-danger">
    Akses Ditolak
</h2>

<p>
    Halaman ini hanya untuk Operator Kelas.
</p>

<a href="javascript:history.back()"
class="btn btn-success">

    Kembali

</a>

</div>

</body>
</html>

<?php
exit;
}

include "../koneksi.php";

$data = mysqli_query($conn,
"SELECT * FROM kelas");

if(!$data){
    die("Query Error : " . mysqli_error($conn));
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <title>Data Kelas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background: #f4f6f9;
        }

        .sidebar{
            width: 250px;
            height: 100vh;
            background: #198754;
            position: fixed;
            padding-top: 30px;
        }

        .sidebar h3{
            color: white;
            text-align: center;
            margin-bottom: 40px;
        }

        .sidebar a{
            display: block;
            color: white;
            padding: 15px 30px;
            text-decoration: none;
        }

        .sidebar a:hover{
            background: rgba(255,255,255,0.2);
        }

        .content{
            margin-left: 250px;
            padding: 40px;
        }

        .table-box{
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

    </style>

</head>
<body>

<div class="sidebar">

    <h3>ADMIN PANEL</h3>

    <a href="index.php">Dashboard</a>

    <a href="siswa.php">Data Siswa</a>

    <a href="akun.php">Data Akun</a>

    <a href="kelas.php">Data Kelas</a>

    <a href="../logout.php">Logout</a>

</div>

<div class="content">

    <div class="d-flex justify-content-between mb-4">

        <h2>Data Kelas</h2>

        <a href="tambah_kelas.php"
        class="btn btn-success">
            + Tambah Kelas
        </a>

    </div>

    <div class="table-box">

        <table class="table table-bordered table-hover">

            <thead class="table-success">

                <tr>

                    <th>ID Kelas</th>
                    <th>Nama Kelas</th>
                    <th>NIS</th>
                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>

            <?php while($d = mysqli_fetch_array($data)){ ?>

                <tr>

                    <td><?= $d['idkelas']; ?></td>

                    <td><?= $d['namakelas']; ?></td>

                    <td><?= $d['nis']; ?></td>

                    <td>

                        <a href="edit_kelas.php?idkelas=<?= $d['idkelas']; ?>"
                        class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <a href="../proses/hapus_kelas.php?idkelas=<?= $d['idkelas']; ?>"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin hapus data?')">
                            Hapus
                        </a>

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>