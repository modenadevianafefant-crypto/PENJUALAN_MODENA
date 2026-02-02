<?php
include '../koneksi.php';

$id_barang = $_POST['id_barang']; // ARRAY
$jumlah    = $_POST['jumlah'];    // ARRAY
$tgl_jual  = $_POST['tgl_jual'];
$user_id   = $_POST['user_id'];

for ($i = 0; $i < count($id_barang); $i++) {

    // ambil per baris
    $id  = $id_barang[$i];
    $qty = (int)$jumlah[$i];

    // 🔴 SKIP BARIS KOSONG
    if ($id == '' || $qty <= 0) {
        continue;
    }

    // ambil data barang
    $q = mysqli_query($koneksi, "
        SELECT harga_jual, stok 
        FROM barang 
        WHERE id_barang='$id'
    ");
    $b = mysqli_fetch_assoc($q);

    // validasi stok
    if ($qty > $b['stok']) {
        echo "<script>
            alert('Stok barang tidak mencukupi!');
            window.location='penjualan_tambah.php';
        </script>";
        exit;
    }

    $total_harga = $b['harga_jual'] * $qty;

    // insert penjualan
    mysqli_query($koneksi, "
        INSERT INTO penjualan (id_barang, user_id, total_harga, tgl_jual)
        VALUES ('$id', '$user_id', '$total_harga', '$tgl_jual')
    ");

    // update stok
    $stok_baru = $b['stok'] - $qty;
    mysqli_query($koneksi, "
        UPDATE barang SET stok='$stok_baru'
        WHERE id_barang='$id'
    ");
}

header("location:penjualan.php");
