<?php 
include '../koneksi.php';

$id      = $_POST['id_barang'];
$nama    = $_POST['nama_barang'];
$harga   = $_POST['harga_beli'];
$jual    = $_POST['harga_jual'];
$stok    = $_POST['stok'];


if ($id == "" || $nama == "" || $harga == "" || $jual == "" || $stok == "") {
    echo "<script>alert('Data tidak boleh kosong!'); window.location='barang.php';</script>";
    exit;
}

mysqli_query($koneksi, "
    UPDATE barang SET
        nama_barang = '$nama',
        harga_beli  = '$harga',
        harga_jual  = '$jual',
        stok        = '$stok'
    WHERE id_barang = '$id'
");

header("location:barang.php");
?>
