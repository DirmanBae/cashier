<?php
session_start();
if (!isset($_POST['bayar']) || !isset($_SESSION['keranjang'])) {
    header("Location: ?page=keranjang");
    exit;
}

$total = (int) $_POST['total'];
$bayar = (int) $_POST['bayar'];
$kasir = mysqli_real_escape_string($koneksi, $_POST['kasir']);

if ($bayar < $total) {
    echo "<div class='alert alert-danger'>Uang bayar kurang</div>";
    exit;
}

$kembalian = $bayar - $total;

// simpan ke tabel penjualan
mysqli_query(
    $koneksi,
    "INSERT INTO penjualan (tanggal, total, bayar, kembalian, kasir)
     VALUES (NOW(), $total, $bayar, $kembalian, '$kasir')"
);

$id_penjualan = mysqli_insert_id($koneksi);

// simpan detail
foreach ($_SESSION['keranjang'] as $id_produk => $item) {
    $nama = mysqli_real_escape_string($koneksi, $item['nama_produk']);
    $warna = mysqli_real_escape_string($koneksi, $item['warna']);
    $harga = $item['harga'];
    $qty = $item['qty'];
    $subtotal = $harga * $qty;

    mysqli_query(
        $koneksi,
        "INSERT INTO penjualan_detail 
        (id_penjualan, id_produk, nama_produk, warna, harga, qty, subtotal)
        VALUES 
        ($id_penjualan, $id_produk, '$nama', '$warna', $harga, $qty, $subtotal)"
    );
}

// kosongkan keranjang
unset($_SESSION['keranjang']);

// redirect ke struk
header("Location: ?page=struk&id=$id_penjualan");
exit;
