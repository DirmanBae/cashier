<?php 
if (!isset($_GET['id_kategori'])) {
    echo "<div class='alert alert-danger'>Kategori tidak ditemukan</div>";
    exit;
}

$id_kategori = $_GET['id_kategori'];
 ?>
<div class="card">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0">Tambah Produk</h5>
    </div>

    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">

            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="nama_produk"
                       class="form-control"
                       placeholder="Contoh: Mizuno Momentum 3"
                       required>
            </div>

            <div class="form-group">
                <label>Harga</label>
                <input type="number" name="harga"
                       class="form-control"
                       placeholder="Contoh: 850000"
                       required>
            </div>

            <div class="form-group">
                <label>Foto Produk</label>
                <input type="file" name="foto"
                       class="form-control-file"
                       accept="image/*">
            </div>

            <div class="form-group">
                <label>keterangan</label>
                <input type="text" name="keterangan"
                       class="form-control"
                       placeholder="size 36 - 45"
                       required>
            </div>

            <div class="text-right">
                <a href="?page=produk&id_kategori=<?= $id_kategori ?>" 
                   class="btn btn-secondary">
                    Kembali
                </a>
                <button type="submit" name="simpan" class="btn btn-success">
                    <i class="fas fa-save"></i> Simpan
                </button>
            </div>

        </form>
    </div>
</div>
<?php


if (isset($_POST['simpan'])) {
    $nama_produk = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
    $harga       = mysqli_real_escape_string($koneksi, $_POST['harga']);
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);

    // upload foto
    $foto = $_FILES['foto']['name'];
    $tmp  = $_FILES['foto']['tmp_name'];

    if ($nama_produk == '' || $keterangan == '' || $harga == '') {
        echo "<div class='alert alert-warning'>Semua field wajib diisi</div>";
    } else {
        if ($foto != '') {
            $nama_foto = time() . '_' . $foto;
            move_uploaded_file($tmp, "../uploads/" . $nama_foto);
        } else {
            $nama_foto = '';
        }

        $simpan = mysqli_query($koneksi, "
            INSERT INTO produk (id_kategori, nama_produk, harga, foto, keterangan)
            VALUES ('$id_kategori', '$nama_produk', '$harga', '$nama_foto', '$keterangan')
        ");

        if ($simpan) {
            echo "<div class='alert alert-success'>
                    Produk berhasil ditambahkan
                  </div>
                  <meta http-equiv='refresh' content='1;url=?page=produk&id_kategori=$id_kategori'>";
        } else {
            echo "<div class='alert alert-danger'>Gagal menyimpan produk</div>";
        }
    }
}
?>
