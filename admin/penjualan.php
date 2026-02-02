<?php
include 'header.php';
include '../koneksi.php';
?>

<div class="container">
    <div class="panel">
      <div class="panel-heading">
        <h4>Data Penjualan</h4>
    </div>
    <div class="panel-body">
    <br><br>

    <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Invoice</th>
                        <th>Tanggal</th>
                        <th>User</th>
                        <th>Barang</th>
                        <th>Total Harga</th>
                        <th width="20%">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $data = mysqli_query($koneksi,"
                        SELECT * FROM penjualan
                        JOIN user ON penjualan.user_id = user.user_id
                        JOIN barang ON penjualan.id_barang = barang.id_barang
                        ORDER BY id_jual DESC
                    ");
                    $no = 1;
                    while($d = mysqli_fetch_assoc($data)){
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td>INV-<?= $d['id_jual']; ?></td>
                        <td><?= $d['tgl_jual']; ?></td>
                        <td><?= $d['username']; ?></td>
                        <td><?= $d['nama_barang']; ?></td>
                        <td>Rp <?= number_format($d['total_harga']); ?></td>
                        <td>
                        <a href="penjualan_invoice.php?id=<?php echo $d['id_jual']; ?>" target="_blank" class="btn btn-sm btn-warning">Invoice</a>
                        <a href="penjualan_hapus.php?id=<?php echo $d['id_jual']; ?>" class="btn btn-sm btn-danger ">Hapus</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>

        </div>
    </div>
</div>