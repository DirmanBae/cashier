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
    LIMIT 100
";

$query = mysqli_query($koneksi, $sqlProduk);

if ($query === false) {
    echo "<div class='alert alert-danger'>
            Query produk gagal: " . mysqli_error($koneksi) . "
          </div>";
    exit;
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0"><?= htmlspecialchars($kategori['nama_kategori']); ?></h4>
        <small class="text-muted">
            Tipe: <?= htmlspecialchars($kategori['tipe']); ?>
        </small>
    </div>

    <a href="?page=tambah_produk&id_kategori=<?= $id_kategori; ?>" 
       class="btn btn-sm btn-success">
        <i class="fas fa-plus"></i> Tambah Produk
    </a>
</div>

<table class="table table-bordered table-hover">
    <thead class="thead-dark">
        <tr class="text-center">
            <th width="50">No</th>
            <th>Nama Produk</th>
            <th width="120">Foto</th>
            <th width="120">Harga</th>
            <th width="180">Opsi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (mysqli_num_rows($query) > 0): ?>
            <?php $no = 1; ?>
            <?php while ($p = mysqli_fetch_assoc($query)): ?>
                <tr>
                    <td class="text-center"><?= $no++; ?></td>
                    <td>
                        <strong><?= htmlspecialchars($p['nama_produk']); ?></strong><br>
                        <small class="text-muted">
                            Warna: <?= htmlspecialchars($p['keterangan']); ?>
                        </small>
                    </td>
                    <td class="text-center">
                        <?php if (!empty($p['foto'])): ?>
                            <img src="../uploads/<?= htmlspecialchars($p['foto']); ?>" 
                                 width="80" class="img-thumbnail">
                        <?php else: ?>
                            <span class="text-muted">No Image</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        Rp <?= number_format($p['harga'], 0, ',', '.'); ?>
                    </td>
                    <td class="text-center">
                        <a href="?page=edit_produk&id=<?= (int)$p['id_produk']; ?>" 
                           class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>

                        <a href="?page=hapus_produk&id=<?= (int)$p['id_produk']; ?>" 
                           onclick="return confirm('Yakin hapus produk ini?')"
                           class="btn btn-sm btn-danger">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" class="text-center text-muted">
                    Produk pada kategori ini belum tersedia
                </td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<a href="?page=data_kategori" class="btn btn-secondary btn-sm">
    <i class="fas fa-arrow-left"></i> Kembali ke Kategori
</a>
