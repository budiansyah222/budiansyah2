<?php
include 'koneksi.php';

$siswa = $_POST['siswa'];
$pelanggaran = $_POST['pelanggaran'];

$tanggal = date('Y-m-d');

$data = mysqli_query($conn,"
SELECT * FROM jenis_pelanggaran
WHERE id='$pelanggaran'
");

$d = mysqli_fetch_array($data);

$poin = $d['pengurangan_poin'];

mysqli_query($conn,"
INSERT INTO riwayat_pelanggaran
(siswa_id,pelanggaran_id,tanggal)
VALUES
('$siswa','$pelanggaran','$tanggal')
");

mysqli_query($conn,"
UPDATE siswa
SET poin = poin - $poin
WHERE id='$siswa'
");

header("Location:index.php");
?>