<?php
// validasi id
if (!isset($_GET['id'])) {
    echo "<div class='alert alert-danger'>ID kategori tidak ditemukan</div>";
    exit;
}

$id = $_GET['id'];

// cek apakah kategori masih memiliki produk
$cek = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total 
     FROM produk 
     WHERE id_kategori='$id'"
);

$data = mysqli_fetch_assoc($cek);

if ($data['total'] > 0) {
    echo "<div class='alert alert-warning'>
            Kategori tidak dapat dihapus karena masih memiliki produk.
          </div>
          <a href='?page=data_kategori' class='btn btn-secondary btn-sm mt-2'>
            Kembali
          </a>";
    exit;
}

// hapus kategori
$hapus = mysqli_query(
    $koneksi,
    "DELETE FROM kategori WHERE id_kategori='$id'"
);

if ($hapus) {
    echo "<div class='alert alert-success'>
            Kategori berhasil dihapus
          </div>
          <meta http-equiv='refresh' content='1;url=?page=data_kategori'>";
} else {
    echo "<div class='alert alert-danger'>
            Gagal menghapus kategori
          </div>";
}
?>
