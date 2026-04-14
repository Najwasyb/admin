<h4>data peminjaman</h4>
<a href="?halaman=input_peminjaman" class="btn btn-secondary">
    tambah data peminjaman
</a>
<table class="table table-bordered mt-3">
    <tr class ="fw-bold">
        <td>No</td>
        <td>Nis</td>
        <td>Nama Anggota</td>
        <td>Buku</td>
        <td>Tanggal Peminjaman</td>
        <td>Kelola</td>
    </tr>
    <?php
    include '../koneksi.php';
    $no = 1;
    $query = "SELECT*FROM transaksi,buku,anggota 
    WHERE buku.id_buku=transaksi.id_buku 
    AND anggota.id_anggota=transaksi.id_anggota 
    AND transaksi.status_transaksi='Peminjaman' 
    ORDER BY transaksi.id_transaksi DESC";
    $data = mysqli_query($koneksi, $query);
    foreach($data as $pinjam) { ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $pinjam['nis'] ?></td>
        <td><?= $pinjam['nama_anggota'] ?></td>
        <td><?= $pinjam['judul_buku'] ?></td>
        <td><?= $pinjam['tanggal_pinjam'] ?></td>
        <td>
           <?php
           $pesan = "pengembalian buku oleh $pinjam[nama_anggota] buku $pinjam[judul_buku]";
           $isi = "'$pesan', '$pinjam[id_transaksi]', $pinjam[id_buku]";
           ?>
           <a onclick="pengembalian(<?= $isi ?>)" class="btn btn-success" href="#">pengembalian</a>
           <?php
           $pesan = "anda yakin ingin menghapus data $pinjam[nama_anggota], buku $pinjam[judul_buku]";
           $isi = "'$pesan', $pinjam[id_transaksi], $pinjam[id_buku]";
           ?>
              <a onclick="pengembalian(<?= $isi ?>)" class="btn btn-danger" href="#">hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>
<hr>
<h4>data pengembalian</h4>
<table class="table table-bordered mt-3">
    <tr class ="fw-bold">
        <td>No</td>
        <td>Nis</td>
        <td>Nama Anggota</td>
        <td>Buku</td>
        <td>Tanggal Peminjaman</td>
        <td>Tanggal Pengembalian</td>
        <td>Kelola</td>
    </tr>
    <?php
    include '../koneksi.php';
    $no = 1;
    $query = "SELECT*FROM transaksi, buku, anggota 
    WHERE buku.id_buku=transaksi.id_buku 
    AND anggota.id_anggota=transaksi.id_anggota 
    AND transaksi.status_transaksi='Pengembalian' 
    ORDER BY transaksi.id_transaksi DESC";
    $data = mysqli_query($koneksi, $query);
    foreach($data as $pinjam){ ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $pinjam['nis'] ?></td>
        <td><?= $pinjam['nama_anggota'] ?></td>
        <td><?= $pinjam['judul_buku'] ?></td>
        <td><?= $pinjam['tanggal_pinjam'] ?></td>
        <td><?= $pinjam['tanggal_kembali'] ?></td>
        <td>
           <?php
           $pesan = "anda yakin ingin menghapus data $pinjam[nama_anggota], buku $pinjam[judul_buku]";
           $isi = "'$pesan', $pinjam[id_transaksi], $pinjam[id_buku]";
           ?>
              <a onclick="hapus(<?= $isi ?>)" class="btn btn-danger">hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>
<script>
    function pengembalian(pesan, id_transaksi, id_buku){
        if(confirm(pesan)){
            window.location.href = '?halaman=proses_pengembalian&id='+id_transaksi+'&buku='+id_buku;
        }
    }
    function hapus(pesan,id_transaksi,id_buku){
        if(confirm(pesan)){
            window.location.href = '?halaman=hapus&id='+id_transaksi+'&buku='+id_buku;
        }
    }
</script>