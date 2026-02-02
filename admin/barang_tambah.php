<?php include 'header.php'; ?>

<div class="container">
    <div class="panel">
        <div class="panel-heading">
            <h3 class="panel-title">Tambah Barang Baru</h3>
        </div>
        <div class="panel-body">

            <form method="post" action="barang_aksi.php">

                <div class="form-group">
                    <label>ID Barang</label>
                    <input type="text" name="id_barang" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Nama Barang</label>
                    <input type="text" name="nama_barang" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Harga Beli</label>
                    <input type="number" name="harga_beli" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Harga Jual</label>
                    <input type="number" name="harga_jual" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" class="form-control" required>
                </div>

                <input type="submit" value="Simpan" class="btn btn-primary">

            </form>

        </div>
    </div>
</div>
