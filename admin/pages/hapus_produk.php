<?php
// validasi id produk
if (!isset($_GET['id'])) {
    echo "<div class='alert alert-danger'>ID produk tidak ditemukan</div>";
    exit;
}

$id = $_GET['id'];

// ambil data produk
$data = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk='$id'");
$produk = mysqli_fetch_assoc($data);

if (!$produk) {
    echo "<div class='alert alert-danger'>Data produk tidak ditemukan</div>";
    exit;
}

// hapus foto jika ada
if ($produk['foto'] != '' && file_exists("img/" . $produk['foto'])) {
    unlink("img/" . $produk['foto']);
}

// hapus produk
$hapus = mysqli_query(
    $koneksi,
    "DELETE FROM produk WHERE id_produk='$id'"
);

if ($hapus) {
    echo "<div class='alert alert-success'>
            Produk berhasil dihapus
          </div>
          <meta http-equiv='refresh' content='1;url=?page=produk&id_kategori={$produk['id_kategori']}'>";
} else {
    echo "<div class='alert alert-danger'>
            Gagal menghapus produk
          </div>";
}
?>
