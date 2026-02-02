<?php
include 'header.php';
include '../koneksi.php';
?>

<div class="container">

    <div class="alert alert-info text-center">
        <h4 style="margin-bottom:0;">
            <b>Selamat Datang!</b> Di Sistem Kasir
        </h4>
    </div>


    <div class="panel panel-default">
        <div class="panel-heading">
            <h4>Riwayat Penjualan Terakhir</h4>
        </div>
        <div class="panel-body">
            <table class="table table-bordered table-striped">
                <tr>
                    <th>No</th>
                    <th>ID Jual</th>
                    <th>Tanggal</th>
                    <th>Kasir</th>
                    <th>Barang</th>
                    <th>Total</th>
                </tr>

                <?php
                $data = mysqli_query($koneksi,"SELECT * FROM penjualan JOIN user ON penjualan.user_id = user.user_id
                    JOIN barang ON penjualan.id_barang = barang.id_barang ORDER BY id_jual DESC LIMIT 10");

                $no = 1;
                while ($d = mysqli_fetch_assoc($data)) {
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $d['id_jual']; ?></td>
                    <td><?= $d['tgl_jual']; ?></td>
                    <td><?= $d['user_nama']; ?></td>
                    <td><?= $d['nama_barang']; ?></td>
                    <td>Rp.<?= number_format($d['total_harga']); ?></td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>

</div>