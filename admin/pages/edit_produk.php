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

// proses update
if (isset($_POST['update'])) {

    $nama_produk = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
    $warna       = mysqli_real_escape_string($koneksi, $_POST['warna']);
    $harga       = mysqli_real_escape_string($koneksi, $_POST['harga']);

    $foto_lama = $produk['foto'];
    $foto_baru = $_FILES['foto']['name'];
    $tmp       = $_FILES['foto']['tmp_name'];

    if ($nama_produk == '' || $warna == '' || $harga == '') {
        echo "<div class='alert alert-warning'>Semua field wajib diisi</div>";
    } else {

        // jika upload foto baru
        if ($foto_baru != '') {
            $nama_foto = time() . '_' . $foto_baru;
            move_uploaded_file($tmp, "../uploads/" . $nama_foto);

            // hapus foto lama
            if ($foto_lama != '' && file_exists("../uploads/" . $foto_lama)) {
                unlink("../uploads/" . $foto_lama);
            }
        } else {
            $nama_foto = $foto_lama;
        }

        $update = mysqli_query($koneksi, "
            UPDATE produk SET
                nama_produk='$nama_produk',
                warna='$warna',
                harga='$harga',
                foto='$nama_foto'
            WHERE id_produk='$id'
        ");

        if ($update) {
            echo "<div class='alert alert-success'>
                    Produk berhasil diperbarui
                  </div>
                  <meta http-equiv='refresh' content='1;url=?page=produk&id_kategori={$produk['id_kategori']}'>";
        } else {
            echo "<div class='alert alert-danger'>Gagal memperbarui produk</div>";
        }
    }
}
?>

<div class="card">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0">Edit Produk</h5>
    </div>

    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">

            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="nama_produk"
                       class="form-control"
                       value="<?= $produk['nama_produk']; ?>" required>
            </div>

            <div class="form-group">
                <label>Warna</label>
                <input type="text" name="warna"
                       class="form-control"
                       value="<?= $produk['warna']; ?>" required>
            </div>

            <div class="form-group">
                <label>Harga</label>
                <input type="number" name="harga"
                       class="form-control"
                       value="<?= $produk['harga']; ?>" required>
            </div>

            <div class="form-group">
                <label>Foto Produk</label><br>
                <?php if ($produk['foto'] != '') { ?>
                    <img src="img/<?= $produk['foto']; ?>" 
                         width="100" class="img-thumbnail mb-2"><br>
                <?php } ?>
                <input type="file" name="foto" class="form-control-file">
                <small class="text-muted">Kosongkan jika tidak diganti</small>
            </div>

            <div class="text-right">
                <a href="?page=produk&id_kategori=<?= $produk['id_kategori']; ?>" 
                   class="btn btn-secondary">
                    Kembali
                </a>
                <button type="submit" name="update" class="btn btn-warning">
                    <i class="fas fa-save"></i> Update
                </button>
            </div>

        </form>
    </div>
</div>

