<?php

// Batasi data agar tidak berat
$sql = "SELECT id_kategori, nama_kategori, tipe 
        FROM kategori 
        ORDER BY nama_kategori ASC 
        LIMIT 100";

$query = mysqli_query($koneksi, $sql);

// Jika query gagal
if ($query === false) {
    echo "<div class='alert alert-danger'>
            Query gagal: " . mysqli_error($koneksi) . "
          </div>";
    exit;
}
?>


<table class="table table-bordered table-hover">
    <thead class="thead-dark">
        <tr class="text-center">
            <th width="50">No</th>
            <th>Nama Kategori</th>
            <th width="150">Tipe</th>
            <th width="200">Opsi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (mysqli_num_rows($query) > 0): ?>
            <?php $no = 1; ?>
            <?php while ($k = mysqli_fetch_assoc($query)): ?>
                <tr>
                    <td class="text-center"><?= $no++; ?></td>
                    <td><strong><?= htmlspecialchars($k['nama_kategori']); ?></strong></td>
                    <td class="text-center">
                        <span class="badge badge-info">
                            <?= htmlspecialchars($k['tipe']); ?>
                        </span>
                    </td>
                    <td class="text-center">
                        <!-- lihat produk -->
                        <a href="?page=produk&id_kategori=<?= (int)$k['id_kategori']; ?>" 
                           class="btn btn-sm btn-primary">
                            <i class="fas fa-eye"></i> Lihat
                        </a>

                        <!-- edit -->
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="4" class="text-center text-muted">
                    Data kategori belum tersedia
                </td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
