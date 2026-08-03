<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>CRUD Data Siswa</title>

    <style>

        body{
            font-family:Arial;
            margin:40px;
            background:#f4f4f4;
        }

        table{
            border-collapse:collapse;
            width:100%;
            background:white;
        }

        table,th,td{
            border:1px solid black;
        }

        th,td{
            padding:10px;
            text-align:center;
        }

        a{
            text-decoration:none;
            padding:6px 12px;
            background:green;
            color:white;
            border-radius:4px;
        }

        .hapus{
            background:red;
        }

    </style>

</head>
<body>

<h2>CRUD DATA SISWA</h2>

<a href="tambah.php">+ Tambah Data</a>

<br><br>

<table>

<tr>

<th>No</th>
<th>NISN</th>
<th>Nama</th>
<th>Kelas</th>
<th>Aksi</th>

</tr>

<?php

$no=1;

$data=mysqli_query($koneksi,"SELECT * FROM siswa");

while($d=mysqli_fetch_array($data)){

?>

<tr>

<td><?= $no++; ?></td>
<td><?= $d['nisn']; ?></td>
<td><?= $d['nama']; ?></td>
<td><?= $d['kelas']; ?></td>

<td>

<a href="edit.php?id=<?= $d['id']; ?>">Edit</a>

<a class="hapus" href="hapus.php?id=<?= $d['id']; ?>" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>

</td>

</tr>

<?php } ?>

</table>

</body>
</html>