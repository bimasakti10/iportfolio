<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background: #f4f6f9;
        }

        .sidebar{
            width: 250px;
            height: 100vh;
            background: #0d6efd;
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
            transition: 0.3s;
        }

        .sidebar a:hover{
            background: rgba(255,255,255,0.2);
        }

        .content{
            margin-left: 250px;
            padding: 40px;
        }

        .card-box{
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

    </style>

</head>
<body>

<div class="sidebar">

    <h3>ADMIN PANEL</h3>

    <a href="siswa.php">Data Siswa</a>

    <a href="akun.php">Data Akun</a>

    <a href="kelas.php">Data Kelas</a>

    <a href="../logout.php">Logout</a>

</div>

<div class="content">

    <h2 class="mb-4">
        Dashboard Admin
    </h2>

    <div class="row">

        <div class="col-md-4">

            <div class="card card-box p-4">

                <h1>Data Siswa</h1>

                <a href="siswa.php"
                class="btn btn-primary mt-3">
                    Buka
                </a>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card card-box p-4">

                <h1>Data Akun</h1>

                <a href="akun.php"
                class="btn btn-success mt-3">
                    Buka
                </a>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card card-box p-4">

                <h1>Data Kelas</h1>

                <a href="kelas.php"
                class="btn btn-dark mt-3">
                    Buka
                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>