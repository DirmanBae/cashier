<?php
session_start();

if (!isset($_GET['id_produk']) || !is_numeric($_GET['id_produk'])) {
    header("Location: ?page=data_kategori");
    exit;
}

$id_produk = (int) $_GET['id_produk'];

// ambil data produk
$q = mysqli_query(
    $koneksi,
    "SELECT id_produk, nama_produk, keterangan, harga 
     FROM produk 
     WHERE id_produk = $id_produk 
     LIMIT 1"
);

if (mysqli_num_rows($q) === 0) {
    header("Location: ?page=data_kategori");
    exit;
}

$p = mysqli_fetch_assoc($q);

// tambah ke session keranjang
if (!isset($_SESSION['keranjang'][$id_produk])) {
    $_SESSION['keranjang'][$id_produk] = [
        'nama_produk' => $p['nama_produk'],
        'keterangan'       => $p['keterangan'],
        'harga'       => $p['harga'],
        'qty'         => 1
    ];
} else {
    $_SESSION['keranjang'][$id_produk]['qty']++;
}

// redirect ke halaman keranjang
header("Location: ?page=keranjang");
exit;
