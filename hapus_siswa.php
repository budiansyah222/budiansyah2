<?php
include 'koneksi.php';

$id = $_GET['id'];

// Hapus riwayat pelanggaran dulu
mysqli_query($conn, "
DELETE FROM riwayat_pelanggaran 
WHERE siswa_id='$id'
");

// Baru hapus siswa
mysqli_query($conn, "
DELETE FROM siswa 
WHERE id='$id'
");

header("Location:index.php");
exit;
?>