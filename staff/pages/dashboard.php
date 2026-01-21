<?php 
$q_produk = mysqli_query($koneksi, "SELECT * FROM produk");
$producs = mysqli_num_rows($q_produk);
$qmerk = mysqli_query($koneksi, "SELECT * FROM kategori");
$merk = mysqli_num_rows($qmerk);
 ?>
<!-- Cards -->
            <div class="row">
                <div class="col-md-3">
                    <div class="card text-white bg-primary mb-3">
                        <div class="card-body">
                            <h5>Total Produk</h5>
                            <h3><?php echo $producs; ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-success mb-3">
                        <div class="card-body">
                            <h5>Jumlah Merk</h5>
                            <h3><?php echo $merk; ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-warning mb-3">
                        <div class="card-body">
                            <h5>Pelanggan</h5>
                            <h3>50</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-danger mb-3">
                        <div class="card-body">
                            <h5>Pendapatan</h5>
                            <h3>Rp 12 jt</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="card mt-4">
                <div class="card-header bg-dark text-white">
                    Produk Terbaru
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-hover">
                        <thead class="thead-dark">
                            <tr>
                                <th>No</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Sepatu Futsal</td>
                                <td>Sepatu</td>
                                <td>Rp 450.000</td>
                                <td>
                                    <button class="btn btn-sm btn-warning">Edit</button>
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Jersey Bola</td>
                                <td>Pakaian</td>
                                <td>Rp 150.000</td>
                                <td>
                                    <button class="btn btn-sm btn-warning">Edit</button>
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>