<h4> Tambah Data Buku </h4>
<form method="post" action="" class="mt-3">
    <input type="text" name="judul buku" class="form-control mb-2" placeholder="judul buku" required>
    <input type="text" name="pengarang" class="form-control mb-2" placeholder="pengarang" required>
    <input type="text" name="penerbit" class="form-control mb-2" placeholder="penerbit" required>
    <input maxlength="4" type="number" name="tahun_terbit"  class="form-control mb-2" placeholder="tahun terbit" required>
    <button type="submit" name="tombol" class="btn btn-primary">SIMPAN</button>
</form>
<?php
if(isset($_POST['tombol'])){

    $judul_buku   = $_POST['judul_buku'];
    $pengarang    = $_POST['pengarang'];
    $penerbit     = $_POST['penerbit'];
    $tahun_terbit = $_POST['tahun_terbit'];
    $status       = "tersedia";

    include '../koneksi.php';

    $query = "INSERT INTO buku (judul_buku, pengarang, penerbit, tahun_terbit, status) 
              VALUES ('$judul_buku', '$pengarang', '$penerbit', '$tahun_terbit', '$status')";

    $data = mysqli_query($koneksi, $query);

    if($data){
        echo "<script>alert('data tersimpan'); window.location.assign('?halaman=data_buku');</script>";
    } else {
        echo "<script>alert('data gagal tersimpan'); window.location.assign('?halaman=input_buku');</script>";
    }

}
?>