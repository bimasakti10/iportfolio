<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kelas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Tambah Kelas</h2>

<form action="../proses/tambah_kelas.php" method="POST">

    <input type="text"
    name="namakelas"
    class="form-control mb-3"
    placeholder="Nama Kelas">

    <input type="text"
    name="nis"
    class="form-control mb-3"
    placeholder="NIS">

    <button class="btn btn-success">
        Simpan
    </button>

</form>

</body>
</html>