<?php
include 'header.php';
include '../koneksi.php';
?>

<div class="container">
    <div class="panel panel-default">
        <div class="panel-heading">
            <h4>Tambah Penjualan</h4>
        </div>

        <div class="panel-body">
            <form method="post" action="penjualan_aksi.php">

                <!-- KASIR & TANGGAL -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Kasir</label>
                            <select name="user_id" class="form-control" required>
                                <option value="">-- Pilih Kasir --</option>
                                <?php
                                $user = mysqli_query($koneksi,"SELECT * FROM user");
                                while($u = mysqli_fetch_assoc($user)){
                                ?>
                                <option value="<?= $u['user_id']; ?>">
                                    <?= $u['username']; ?>
                                </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Tanggal Jual</label>
                            <input type="date" name="tgl_jual"
                                   class="form-control"
                                   value="<?= date('Y-m-d'); ?>" required>
                        </div>
                    </div>
                </div>

                <hr>

                <!-- BARANG -->
                <div id="barang-wrapper">

                    <div class="row barang-item">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label>Barang</label>
                                <select name="id_barang[]" class="form-control" required>
                                    <option value="">-- Pilih Barang --</option>
                                    <?php
                                    $barang = mysqli_query($koneksi,"SELECT * FROM barang");
                                    while($b = mysqli_fetch_assoc($barang)){
                                    ?>
                                    <option value="<?= $b['id_barang']; ?>">
                                        <?= $b['nama_barang']; ?>
                                        (Rp <?= number_format($b['harga_jual']); ?> |
                                        Stok: <?= $b['stok']; ?>)
                                    </option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Jumlah</label>
                                <input type="number" name="jumlah[]" class="form-control" min="1" required>
                            </div>
                        </div>
                    </div>

                </div>

                <button type="button" class="btn btn-success" onclick="tambahBarang()">
                    + Tambah Barang
                </button>

                <hr>

                <!-- TOMBOL -->
                <div class="text-right">
                    <button type="submit" class="btn btn-primary">
                        <i class="glyphicon glyphicon-save"></i> Simpan
                    </button>
                    <a href="penjualan.php" class="btn btn-default">
                        Kembali
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>

<!-- SCRIPT -->
<script>
function tambahBarang() {
    let html = document.querySelector('.barang-item').outerHTML;
    document.getElementById('barang-wrapper')
        .insertAdjacentHTML('beforeend', html);
}
</script>