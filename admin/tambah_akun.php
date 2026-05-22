<!DOCTYPE html>
<html>
<head>
    <title>Tambah Akun</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Tambah Akun</h2>

<form action="../proses/tambah_akun.php" method="POST">

    <input type="text"
    name="nama"
    class="form-control mb-3"
    placeholder="Nama">

    <input type="text"
    name="username"
    class="form-control mb-3"
    placeholder="Username">

    <input type="email"
    name="email"
    class="form-control mb-3"
    placeholder="Email">

    <input type="password"
    name="password"
    class="form-control mb-3"
    placeholder="Password">

    <input type="level"
    name="level"
    class="form-control mb-3"
    placeholder="level">

    <button class="btn btn-primary">
        Simpan
    </button>

</form>

</body>
</html>
