<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Aplikasi Pelanggaran</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<div class="card">
    <h1>Aplikasi Pelanggaran Siswa</h1>
</div>

<div class="card">
    <h2>Tambah Siswa</h2>

    <form action="tambah_siswa.php" method="POST">
        <input type="text" name="nis" placeholder="NIS" required>
        <input type="text" name="nama" placeholder="Nama Siswa" required>
        <input type="text" name="kelas" placeholder="Kelas" required>

        <button type="submit">Tambah</button>
    </form>
</div>

<div class="card">
    <h2>Input Pelanggaran</h2>

    <form action="proses_pelanggaran.php" method="POST">

        <select name="siswa">
            <?php
            $siswa = mysqli_query($conn,"SELECT * FROM siswa");

            while($s = mysqli_fetch_array($siswa)){
            ?>
            <option value="<?= $s['id']; ?>">
                <?= $s['nama']; ?> - Poin: <?= $s['poin']; ?>
            </option>
            <?php } ?>
        </select>

        <select name="pelanggaran">
            <?php
            $pel = mysqli_query($conn,"SELECT * FROM jenis_pelanggaran");

            while($p = mysqli_fetch_array($pel)){
            ?>
            <option value="<?= $p['id']; ?>">
                <?= $p['nama_pelanggaran']; ?> 
                (-<?= $p['pengurangan_poin']; ?>)
            </option>
            <?php } ?>
        </select>

        <button type="submit">Simpan</button>
    </form>
</div>

<div class="card">
    <h2>Data Siswa</h2>

    <table>
        <tr>
            <th>NIS</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Poin</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php
        $data = mysqli_query($conn,"SELECT * FROM siswa");

        while($d = mysqli_fetch_array($data)){

            if($d['poin'] >= 80){
                $status = "Baik";
            }elseif($d['poin'] >= 60){
                $status = "Peringatan";
            }else{
                $status = "Bermasalah";
            }
        ?>

        <tr>
            <td><?= $d['nis']; ?></td>
            <td><?= $d['nama']; ?></td>
            <td><?= $d['kelas']; ?></td>
            <td><?= $d['poin']; ?></td>
            <td><?= $status; ?></td>
            <td>
                <a href="hapus_siswa.php?id=<?= $d['id']; ?>">
                    Hapus
                </a>
            </td>
        </tr>

        <?php } ?>
    </table>
</div>

</div>

</body>
</html>