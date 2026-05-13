<?php
include 'koneksi.php';

$nis = $_POST['nis'];
$nama = $_POST['nama'];
$kelas = $_POST['kelas'];

mysqli_query($conn,"
INSERT INTO siswa(nis,nama,kelas)
VALUES('$nis','$nama','$kelas')
");

header("Location:index.php");
?>