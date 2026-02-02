<?php 
include 'header.php';
include '../koneksi.php';
?>

<div class="container">
    <div class="panel">
        <div class="panel-heading">
            <h3 class="panel-title">Data Kendaraan</h3>
            <h3 class="panel-title">Data Barang Penjualan</h3>
        </div>
        <div class="panel-body">

            <a href="barang_tambah.php" class="btn btn-sm btn-primary">Tambah Barang Baru</a>
            <br><br>

            <table class="table table-bordered table-striped">
                <tr>
                  <th>No</th>
                  <th>ID Barang</th>
                  <th>Nama Barang</th>
                  <th>Harga Beli</th>
                  <th>Harga Jual</th>
                  <th>Stok</th>
                  <th>Aksi</th>
                </tr>

            <?php
            $no = 1;
            $data = mysqli_query($koneksi, "SELECT * FROM barang");
            while ($d = mysqli_fetch_array($data)) {
            ?>
            <tr>
               <td><?= $no++; ?></td>
                <td><?= $d['id_barang']; ?></td>
                <td><?= $d['nama_barang']; ?></td>
                <td><?= $d['harga_beli']; ?></td>
                <td><?= $d['harga_jual']; ?></td>
                <td><?= $d['stok']; ?></td>
            <td>
                <a href="barang_edit.php?id=<?php echo $d['id_barang']; ?>" class="btn btn-sm btn-info Edit">Edit</a>
                <a href="barang_hapus.php?id=<?php echo $d['id_barang']; ?>" class="btn btn-sm btn-danger ">Hapus</a>
                </tr>
                <?php 
                } 
                ?>
            </table>

        </div>
    </div>
</div>
