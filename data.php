
<!-- =========================
FILE: data.php
========================= -->
<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Data Siswa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
<h2 class="text-center">Data Pendaftar</h2>

<table class="table table-bordered table-striped mt-3">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>NISN</th>
    <th>Jurusan</th>
    <th>Alamat</th>
</tr>

<?php
$no=1;
$data = $conn->query("SELECT * FROM siswa");
while($d = $data->fetch_assoc()){
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['nama'] ?></td>
    <td><?= $d['nisn'] ?></td>
    <td><?= $d['jurusan'] ?></td>
    <td><?= $d['alamat'] ?></td>
</tr>
<?php } ?>

</table>
</div>

</body>
</html>