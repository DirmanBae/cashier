<?php
$id = (int) $_GET['id'];

$jual = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT * FROM penjualan WHERE id_penjualan=$id")
);

$detail = mysqli_query(
    $koneksi, "SELECT * FROM penjualan_detail WHERE id_penjualan=$id"
);
?>

<h4 class="text-center mb-3">STRUK PEMBAYARAN</h4>

<p>
Tanggal: <?= $jual['tanggal']; ?><br>
Kasir: <?= htmlspecialchars($jual['kasir']); ?>
</p>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Produk</th>
            <th>Qty</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($d = mysqli_fetch_assoc($detail)): ?>
        <tr>
            <td><?= $d['nama_produk']; ?> (<?= $d['warna']; ?>)</td>
            <td><?= $d['qty']; ?></td>
            <td>Rp <?= number_format($d['subtotal'],0,',','.'); ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<p>
<strong>Total:</strong> Rp <?= number_format($jual['total'],0,',','.'); ?><br>
<strong>Bayar:</strong> Rp <?= number_format($jual['bayar'],0,',','.'); ?><br>
<strong>Kembali:</strong> Rp <?= number_format($jual['kembalian'],0,',','.'); ?>
</p>

<a href="?page=data_kategori" class="btn btn-primary">
    Transaksi Baru
</a>

<button onclick="window.print()" class="btn btn-secondary">
    Cetak
</button>
