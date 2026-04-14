<?php
$id = $_GET['id'];
$buku = $_GET['buku'];
date_default_timezone_set('Asia/Jakarta');
$tanggal_kembali = date('Y-m-d h:i:s');
include '../koneksi.php';
$data = mysqli_query($koneksi, "UPDATE transaksi SET status_transaksi='Pengembalian', tanggal_kembali='$tanggal_kembali' WHERE id_transaksi='$id'");
if($data){
    mysqli_query($koneksi, "UPDATE buku SET status='tersedia' WHERE id_buku='$buku'");
    echo "<script>alert('buku berhasil dikembalikan'); window.location.assign('?halaman=data_peminjaman');</script>";
}