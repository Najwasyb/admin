<?php
include '../koneksi.php';
$id = $_GET['id'];
$query = "DELETE FROM anggota WHERE id_anggota='$id'";
$data = mysqli_query($koneksi, "DELETE FROM anggota WHERE id_anggota='$id'");
header("Location:?halaman=data_anggota");