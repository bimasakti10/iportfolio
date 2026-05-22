<!DOCTYPE html>
<html>
<head>
    <title>Tambah Siswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Tambah Data Siswa</h2>

<form action="../proses/tambah_siswa.php" method="POST">

    <label>NIS</label>

    <input type="text"
    name="nis"
    class="form-control mb-3"
    placeholder="Masukkan NIS">

    <label>Nama Siswa</label>

    <input type="text"
    name="namasiswa"
    class="form-control mb-3"
    placeholder="Masukkan Nama">

    <label>Jenis Kelamin</label>

    <select name="jk"
    class="form-control mb-3">

        <option value="Laki-laki">
            Laki-laki
        </option>

        <option value="Perempuan">
            Perempuan
        </option>

    </select>

    <label>Alamat</label>

    <textarea name="alamat"
    class="form-control mb-3"
    placeholder="Masukkan Alamat"></textarea>

    <label>Tanggal Lahir</label>

    <input type="date"
    name="tanggallahir"
    class="form-control mb-3">

    <button class="btn btn-primary">
        Simpan
    </button>

</form>

</body>
</html>