<?php
session_start();
$keranjang = $_SESSION['keranjang'] ?? [];
?>

<h4 class="mb-3">
    <i class="fas fa-shopping-cart"></i> Keranjang Belanja
</h4>

<table class="table table-bordered table-hover">
    <thead class="thead-dark">
        <tr class="text-center">
            <th>No</th>
            <th>Produk</th>
            <th>Harga</th>
            <th width="80">Qty</th>
            <th>Subtotal</th>
            <th width="120">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (count($keranjang) > 0): ?>
            <?php $no = 1; $total = 0; ?>
            <?php foreach ($keranjang as $id => $item): ?>
                <?php $subtotal = $item['harga'] * $item['qty']; ?>
                <?php $total += $subtotal; ?>
                <tr>
                    <td class="text-center"><?= $no++; ?></td>
                    <td>
                        <strong><?= htmlspecialchars($item['nama_produk']); ?></strong><br>
                        <small class="text-muted">Warna: <?= htmlspecialchars($item['keterangan']); ?></small>
                    </td>
                    <td>Rp <?= number_format($item['harga'],0,',','.'); ?></td>
                    <td class="text-center"><?= $item['qty']; ?></td>
                    <td>Rp <?= number_format($subtotal,0,',','.'); ?></td>
                    <td class="text-center">
                        <a href="?page=keranjang_hapus&id=<?= $id; ?>" 
                           class="btn btn-sm btn-danger">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <tr class="font-weight-bold">
                <td colspan="4" class="text-right">Total</td>
                <td colspan="2">Rp <?= number_format($total,0,',','.'); ?></td>
            </tr>
        <?php else: ?>
            <tr>
                <td colspan="6" class="text-center text-muted">
                    Keranjang masih kosong
                </td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<div class="d-flex justify-content-between">
    <a href="?page=data_kategori" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Pilih Produk
    </a>

    <?php if (count($keranjang) > 0): ?>
        <a href="?page=checkout" class="btn btn-success">
            <i class="fas fa-cash-register"></i> Checkout
        </a>
    <?php endif; ?>
</div>
