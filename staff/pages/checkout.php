<?php
session_start();
$keranjang = $_SESSION['keranjang'] ?? [];

if (count($keranjang) == 0) {
    echo "<div class='alert alert-warning'>Keranjang kosong</div>";
    exit;
}

$total = 0;
foreach ($keranjang as $item) {
    $total += $item['harga'] * $item['qty'];
}
?>

<h4 class="mb-3">
    <i class="fas fa-cash-register"></i> Checkout
</h4>

<form method="post" action="?page=checkout_proses">
    <div class="form-group">
        <label>Total Belanja</label>
        <input type="text" class="form-control" value="Rp <?= number_format($total,0,',','.'); ?>" readonly>
        <input type="hidden" name="total" value="<?= $total; ?>">
    </div>

    <div class="form-group">
        <label>Bayar</label>
        <input type="number" name="bayar" class="form-control" required autofocus>
    </div>

    <div class="form-group">
        <label>Nama Kasir</label>
        <input type="text" name="kasir" class="form-control" required>
    </div>

    <button class="btn btn-success">
        <i class="fas fa-check"></i> Proses Transaksi
    </button>

    <a href="?page=keranjang" class="btn btn-secondary">
        Kembali
    </a>
</form>
