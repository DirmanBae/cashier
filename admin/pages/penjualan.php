<?php
// filter tanggal
$tanggal = $_GET['tanggal'] ?? date('Y-m-d');

$query = mysqli_query(
    $koneksi,
    "SELECT * FROM penjualan 
     WHERE DATE(tanggal) = '$tanggal'
     ORDER BY tanggal DESC"
);

// hitung total
$total_penjualan = 0;
$jumlah_transaksi = mysqli_num_rows($query);

mysqli_data_seek($query, 0);
while ($row = mysqli_fetch_assoc($query)) {
    $total_penjualan += $row['total'];
}

mysqli_data_seek($query, 0);
?>

<h4 class="mb-4">
    <i class="fas fa-chart-line"></i> Laporan Penjualan
</h4>

<!-- FILTER TANGGAL -->
<form method="get" class="form-inline mb-3">
    <input type="hidden" name="page" value="laporan_penjualan">

    <label class="mr-2">Tanggal</label>
    <input type="date" name="tanggal" value="<?= $tanggal; ?>" class="form-control mr-2">

    <button class="btn btn-primary">
        <i class="fas fa-filter"></i> Tampilkan
    </button>
</form>

<!-- RINGKASAN -->
<div class="row mb-3">
    <div class="col-md-4">
        <div class="card border-primary">
            <div class="card-body">
                <h6>Total Transaksi</h6>
                <h4><?= $jumlah_transaksi; ?></h4>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-success">
            <div class="card-body">
                <h6>Total Pendapatan</h6>
                <h4>Rp <?= number_format($total_penjualan,0,',','.'); ?></h4>
            </div>
        </div>
    </div>
</div>

<!-- TABEL LAPORAN -->
<table class="table table-bordered table-hover">
    <thead class="thead-dark">
        <tr class="text-center">
            <th>No</th>
            <th>Tanggal</th>
            <th>Kasir</th>
            <th>Total</th>
            <th>Bayar</th>
            <th>Kembali</th>
            <th width="100">Detail</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($jumlah_transaksi > 0): ?>
            <?php $no = 1; ?>
            <?php while ($p = mysqli_fetch_assoc($query)): ?>
                <tr>
                    <td class="text-center"><?= $no++; ?></td>
                    <td><?= date('d-m-Y H:i', strtotime($p['tanggal'])); ?></td>
                    <td><?= htmlspecialchars($p['kasir']); ?></td>
                    <td>Rp <?= number_format($p['total'],0,',','.'); ?></td>
                    <td>Rp <?= number_format($p['bayar'],0,',','.'); ?></td>
                    <td>Rp <?= number_format($p['kembalian'],0,',','.'); ?></td>
                    <td class="text-center">
                        <a href="?page=struk&id=<?= $p['id_penjualan']; ?>" 
                           class="btn btn-sm btn-info">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="7" class="text-center text-muted">
                    Tidak ada transaksi pada tanggal ini
                </td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
