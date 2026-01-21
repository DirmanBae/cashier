<?php 
if (!isset($_GET['id'])) {
    echo "<div class='alert alert-danger'>ID kategori tidak ditemukan</div>";
    exit;
}

$id = $_GET['id'];

$data = mysqli_query($koneksi, "SELECT * FROM kategori WHERE id_kategori='$id'");
$kategori = mysqli_fetch_assoc($data);

if (!$kategori) {
    echo "<div class='alert alert-danger'>Data kategori tidak ditemukan</div>";
    exit;
}

 ?>
<div class="card">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0">Edit Kategori</h5>
    </div>

    <div class="card-body">
        <form method="POST">

            <div class="form-group">
                <label>Nama Kategori</label>
                <input type="text" name="nama_kategori"
                       class="form-control"
                       value="<?= $kategori['nama_kategori']; ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Tipe Produk</label>
                <select name="tipe" class="form-control" required>
                    <option value="">-- Pilih Tipe --</option>
                    <option value="Sepatu" <?= ($kategori['tipe']=='Sepatu')?'selected':''; ?>>
                        Sepatu
                    </option>
                    <option value="Jersey" <?= ($kategori['tipe']=='Jersey')?'selected':''; ?>>
                        Jersey
                    </option>
                    <option value="Aksesoris" <?= ($kategori['tipe']=='Aksesoris')?'selected':''; ?>>
                        Aksesoris
                    </option>
                </select>
            </div>

            <div class="text-right">
                <a href="?page=kategori" class="btn btn-secondary">
                    Kembali
                </a>
                <button type="submit" name="update" class="btn btn-warning">
                    <i class="fas fa-save"></i> Update
                </button>
            </div>

            <?php
// validasi id

// ambil data kategori


// proses update
if (isset($_POST['update'])) {
    $nama_kategori = mysqli_real_escape_string($koneksi, $_POST['nama_kategori']);
    $tipe          = mysqli_real_escape_string($koneksi, $_POST['tipe']);

    if ($nama_kategori == '' || $tipe == '') {
        echo "<div class='alert alert-warning'>Semua field wajib diisi</div>";
    } else {
        $update = mysqli_query(
            $koneksi,
            "UPDATE kategori 
             SET nama_kategori='$nama_kategori', tipe='$tipe'
             WHERE id_kategori='$id'"
        );

        if ($update) {
            echo "<div class='alert alert-success'>
                    Data kategori berhasil diperbarui
                  </div>
                  <meta http-equiv='refresh' content='1;url=?page=data_kategori'>";
        } else {
            echo "<div class='alert alert-danger'>Gagal memperbarui data</div>";
        }
    }
}
?>


        </form>
    </div>
</div>
