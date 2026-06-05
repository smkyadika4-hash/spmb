<!-- =========================
FILE: daftar.php
========================= -->
<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Form Pendaftaran</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2 class="text-center">Form Pendaftaran</h2>

    <form method="POST" class="card p-4">
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>NISN</label>
            <input type="text" name="nisn" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Jurusan</label>
            <select name="jurusan" class="form-control">
                <option>Akuntansi</option>
                <option>MPLB</option>
                <option>TKJ</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control"></textarea>
        </div>

        <button type="submit" name="simpan" class="btn btn-primary">Daftar</button>
    </form>

<?php
if(isset($_POST['simpan'])){
    $nama = $_POST['nama'];
    $nisn = $_POST['nisn'];
    $jurusan = $_POST['jurusan'];
    $alamat = $_POST['alamat'];

    $sql = "INSERT INTO siswa (nama, nisn, jurusan, alamat) VALUES ('$nama','$nisn','$jurusan','$alamat')";

    if($conn->query($sql)){
        echo '<div class="alert alert-success mt-3">Pendaftaran berhasil</div>';
    } else {
        echo '<div class="alert alert-danger mt-3">Error</div>';
    }
}
?>

</div>
</body>
</html>
