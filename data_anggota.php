<h4>data anggota</h4>
<a href="?halaman=input_anggota" class="btn btn-secondary">
    tambah data anggota
</a>
<table class="table table-bordered mt-3">
    <tr class ="fw-bold">
        <td>No</td>
        <td>Nis</td>
        <td>Nama Anggota</td>
        <td>Username</td>
        <td>Password</td>
        <td>kelas</td>
        <td>Kelola</td>
    </tr>
    <?php
    include '../koneksi.php';
    $no = 1;
    $query = "SELECT*FROM anggota ORDER BY id_anggota DESC";
    $data = mysqli_query($koneksi, $query);
    foreach($data as $anggota) { ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $anggota['nis'] ?></td>
        <td><?= $anggota['nama_anggota'] ?></td>
        <td><?= $anggota['username'] ?></td>
        <td><?= $anggota['password'] ?></td>
        <td><?= $anggota['kelas'] ?></td>
        <td>
            <a class="btn btn-warning" href="?halaman=edit_anggota&id=<?= $anggota['id_anggota'] ?>">edit</a>
            <a class="btn btn-danger" onclick="return confirm('Yakin data dihapus')" href="?halaman=hapus_anggota&id=<?= $anggota['id_anggota'] ?>"> hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>