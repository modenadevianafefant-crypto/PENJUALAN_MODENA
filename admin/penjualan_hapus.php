<?php
include '../koneksi.php';

$id = $_GET['id'];

$penjualan = mysqli_query($koneksi,"
    SELECT * FROM penjualan WHERE id_jual='$id'
");
$p = mysqli_fetch_assoc($penjualan);

$barang = mysqli_query($koneksi,"
    SELECT * FROM barang WHERE id_barang='{$p['id_barang']}'
");
$b = mysqli_fetch_assoc($barang);

$stok_baru = $b['stok'] + $p['jumlah'];
mysqli_query($koneksi,"
    UPDATE barang SET stok='$stok_baru'
    WHERE id_barang='{$p['id_barang']}'
");

mysqli_query($koneksi,"
    DELETE FROM penjualan WHERE id_jual='$id'
");

header("location:penjualan.php");
