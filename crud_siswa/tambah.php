<?php
include "koneksi.php";

if(isset($_POST['simpan'])){

$nisn=$_POST['nisn'];
$nama=$_POST['nama'];
$kelas=$_POST['kelas'];

mysqli_query($koneksi,"INSERT INTO siswa VALUES(NULL,'$nisn','$nama','$kelas')");

header("location:index.php");

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Data</title>
</head>

<body>

<h2>Tambah Data</h2>

<form method="POST">

NISN

<br>

<input type="text" name="nisn">

<br><br>

Nama

<br>

<input type="text" name="nama">

<br><br>

Kelas

<br>

<input type="text" name="kelas">

<br><br>

<input type="submit" name="simpan" value="Simpan">

</form>

</body>
</html>