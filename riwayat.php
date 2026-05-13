<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Riwayat</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<div class="card">
<h2>Riwayat Pelanggaran</h2>

<table>
<tr>
    <th>Nama</th>
    <th>Pelanggaran</th>
    <th>Poin</th>
    <th>Tanggal</th>
</tr>

<?php
$query = mysqli_query($conn,"
SELECT *
FROM riwayat_pelanggaran
JOIN siswa ON siswa.id=riwayat_pelanggaran.siswa_id
JOIN jenis_pelanggaran 
ON jenis_pelanggaran.id=riwayat_pelanggaran.pelanggaran_id
");

while($d = mysqli_fetch_array($query)){
?>

<tr>
    <td><?= $d['nama']; ?></td>
    <td><?= $d['nama_pelanggaran']; ?></td>
    <td>-<?= $d['pengurangan_poin']; ?></td>
    <td><?= $d['tanggal']; ?></td>
</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>