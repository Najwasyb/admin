<?php
include '../koneksi.php';
$id = $_GET['id'];
$query_anggota = mysqli_query($koneksi, "SELECT*FROM anggota WHERE id_anggota='$id'");
$anggota = mysqli_fetch_array($query_anggota);
?>
<h4> Edit Data Anggota </h4>
<form method="post" action="" class="mt-3">
    <input name="nis" type="text" class="form-control mb-2" value="<?= $anggota['nis'] ?>" required>
    <input name="nama_anggota" type="text" class="form-control mb-2" value="<?= $anggota['nama_anggota'] ?>" required>
    <input name="username" type="text" class="form-control mb-2" value="<?= $anggota['username'] ?>" required>
    <input name="password" type="password" class="form-control mb-2" value="<?= $anggota['password'] ?>" required>
    <input name="kelas" type="text" class="form-control mb-2" value="<?= $anggota['kelas'] ?>" required>
    <button type="submit" name="tombol" class="btn btn-primary">SIMPAN</button>
</form>
<?php
if(isset($_POST['tombol'])){

    $nis           = $_POST['nis'];
    $nama_anggota  = $_POST['nama_anggota'];
    $username      = $_POST['username'];
    $password      = $_POST['password'];
    $kelas         = $_POST['kelas'];

    include '../koneksi.php';

    $query = "UPDATE anggota SET nis='$nis', nama_anggota='$nama_anggota', username='$username', password='$password', kelas='$kelas' WHERE id_anggota='$id'";

    $data = mysqli_query($koneksi, $query);

    if($data){
        echo "<script>alert('data tersimpan'); window.location.assign('?halaman=data_anggota');</script>";
    } else {
        echo "<script>alert('data gagal tersimpan'); window.location.assign('?halaman=input_anggota');</script>";
    }

}