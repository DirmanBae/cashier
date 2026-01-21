<div class="card">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0">Tambah Kategori</h5>
    </div>

    <div class="card-body">
        <form method="post">
            <div class="form-group">
                <label>Nama Kategori</label>
                <input type="text" name="nama_kategori" 
                       class="form-control"
                       placeholder="Contoh: Mizuno Momentum 3"
                       required>
            </div>

            <div class="form-group">
                <label>Tipe Produk</label>
                <select name="tipe" class="form-control" required>
                    <option value="">-- Pilih Tipe --</option>
                    <option value="Sepatu">Sepatu</option>
                    <option value="Jersey">Jersey</option>
                    <option value="Aksesoris">Aksesoris</option>
                </select>
            </div>

            <div class="text-right">
                <a href="?page=data_kategori" class="btn btn-secondary">
                    Kembali
                </a>
                <button type="submit" name="simpan" class="btn btn-success">
                    <i class="fas fa-save"></i> Simpan
                </button>
            </div>
            <?php
				
				if (isset($_POST['simpan'])) {
				    $nama_kategori = mysqli_real_escape_string($koneksi, $_POST['nama_kategori']);
				    $tipe          = mysqli_real_escape_string($koneksi, $_POST['tipe']);

				    // validasi
				    if ($nama_kategori == '' || $tipe == '') {
				        echo "<div class='alert alert-warning'>Semua field wajib diisi</div>";
				    } else {
				        $simpan = mysqli_query(
				            $koneksi,
				            "INSERT INTO kategori (nama_kategori, tipe)
				             VALUES ('$nama_kategori', '$tipe')"
				        );

				        if ($simpan) {
				            echo "<div class='alert alert-success'>
				                    Data kategori berhasil disimpan
				                  </div>
				                  <meta http-equiv='refresh' content='1;url=?page=data_kategori'>";
				        } else {
				            echo "<div class='alert alert-danger'>Gagal menyimpan data</div>";
				        }
				    }
				}
				?>

        </form>
    </div>
</div>
