<?php
/* =======================
   VALIDASI PARAMETER
======================= */
if (!isset($_GET['id_kategori']) || !is_numeric($_GET['id_kategori'])) {
    echo "<div class='alert alert-danger'>Kategori tidak valid</div>";
    exit;
}

$id_kategori = (int) $_GET['id_kategori'];

/* =======================
   AMBIL DATA KATEGORI
======================= */
$qKategori = mysqli_query(
    $koneksi,
    "SELECT nama_kategori, tipe 
     FROM kategori 
     WHERE id_kategori = $id_kategori 
     LIMIT 1"
);

if (mysqli_num_rows($qKategori) === 0) {
    echo "<div class='alert alert-danger'>Kategori tidak ditemukan</div>";
    exit;
}

$kategori = mysqli_fetch_assoc($qKategori);

/* =======================
   AMBIL DATA PRODUK
======================= */
$sqlProduk = "
    SELECT id_produk, nama_produk, harga, foto, keterangan
    FROM produk
    WHERE id_kategori = $id_kategori
    ORDER BY id_produk DESC
";

$query = mysqli_query($koneksi, $sqlProduk);

if ($query === false) {
    echo "<div class='alert alert-danger'>
            Query produk gagal: " . mysqli_error($koneksi) . "
          </div>";
    exit;
}
?>

<!-- =======================
     HEADER KATEGORI
======================= -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0"><?= htmlspecialchars($kategori['nama_kategori']); ?></h4>
        <small class="text-muted">
            Tipe: <?= htmlspecialchars($kategori['tipe']); ?>
        </small>
    </div>
</div>

<!-- =======================
     DAFTAR PRODUK (CARD)
======================= -->
<div class="row">
    <?php if (mysqli_num_rows($query) > 0): ?>
        <?php while ($p = mysqli_fetch_assoc($query)): ?>
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="card h-100 shadow-sm">

                    <!-- FOTO PRODUK -->
                    <?php if (!empty($p['foto'])): ?>
                        <img src="../uploads/<?= htmlspecialchars($p['foto']); ?>"
                             class="card-img-top"
                             style="height: 180px; object-fit: cover;">
                    <?php else: ?>
                        <img src="../assets/no-image.png"
                             class="card-img-top"
                             style="height: 180px; object-fit: cover;">
                    <?php endif; ?>

                    <div class="card-body d-flex flex-column">

                        <!-- NAMA PRODUK -->
                        <h6 class="card-title mb-1">
                            <?= htmlspecialchars($p['nama_produk']); ?>
                        </h6>

                        <!-- KETERANGAN -->
                        <small class="text-muted mb-2">
                            <?= htmlspecialchars($p['keterangan']); ?>
                        </small>

                        <!-- HARGA -->
                        <h6 class="text-success mb-3">
                            Rp <?= number_format($p['harga'], 0, ',', '.'); ?>
                        </h6>

                        <!-- TOMBOL KERANJANG -->
                        <a href="?page=keranjang_tambah&id_produk=<?= (int)$p['id_produk']; ?>"
                           class="btn btn-sm btn-success mt-auto btn-block">
                            <i class="fas fa-shopping-cart"></i> Tambah ke Keranjang
                        </a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-warning text-center">
                Produk pada kategori ini belum tersedia
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- =======================
     TOMBOL KEMBALI
======================= -->
<a href="?page=data_kategori" class="btn btn-secondary btn-sm mt-3">
    <i class="fas fa-arrow-left"></i> Kembali ke Kategori
</a>

<!-- =======================
     STYLE TAMBAHAN (OPSIONAL)
======================= -->
<style>
.card {
    border-radius: 10px;
}

.card:hover {
    transform: translateY(-10px);
    transition: 0.3s ease;
}
</style>
