<?php
$koneksi = mysqli_connect("localhost","root","","crud_siswa");

if(!$koneksi){
    die("Koneksi Gagal : ".mysqli_connect_error());
}
?>