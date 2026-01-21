<?php 

include "../koneksi.php";

 ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin | Toko Olahraga</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- Custom CSS -->
    <style type="text/css">
        #wrapper {
    display: flex;
    width: 100%;
        }

        #sidebar-wrapper {
            min-height: 100vh;
            width: 250px;
        }

        #page-content-wrapper {
            width: 100%;
        }

        .list-group-item.active {
            background-color: #007bff !important;
            border-color: #007bff !important;
        }

    </style>
</head>
<body>

<div class="d-flex" id="wrapper">

    <!-- Sidebar -->
    <div class="bg-dark border-right" id="sidebar-wrapper">
        <div class="sidebar-heading text-white text-center py-4">
            <i class="fas fa-dumbbell"></i> <strong>Toko Olahraga</strong>
        </div>
        <?php 
        @$page = $_GET['page'];
        ?>
        <div class="list-group list-group-flush">
            <a href="index.php" class="list-group-item list-group-item-action bg-dark text-white <?php if($page == ""){echo "active";} ?>">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="?page=data_kategori" class="list-group-item list-group-item-action bg-dark text-white <?php if($page == "data_kategori"){echo "active";} ?>">
                <i class="fas fa-box"></i> Produk
            </a>
            <a href="?page=penjualan" class="list-group-item list-group-item-action bg-dark text-white <?php if($page == "penjualan"){echo "active";} ?>">
                <i class="fas fa-shopping-cart"></i> Penjualan
            </a>
            <a href="../" class="list-group-item list-group-item-action bg-dark text-white">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>

    <!-- Page Content -->
    <div id="page-content-wrapper">

        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">

            <ul class="navbar-nav ml-auto mt-2 mt-lg-0">
                <li class="nav-item">
                    <span class="nav-link">Admin</span>
                </li>
            </ul>
        </nav>

        <!-- Content -->
        <div class="container-fluid mt-4">
            <?php 

            switch ($page) {
                case 'data_kategori':
                    include "pages/data_kategori.php";
                    break;

                    case 'tambah_kategori':
                    include "pages/tambah_kategori.php";
                    break;

                    case 'edit_kategori':
                    include "pages/edit_kategori.php";
                    break;

                    case 'hapus_kategori':
                    include "pages/hapus_kategori.php";
                    break;

                    case 'produk':
                    include "pages/produk.php";
                    break;

                    case 'edit_produk':
                    include "pages/edit_produk.php";
                    break;

                    case 'hapus_produk':
                    include "pages/hapus_produk.php";
                    break;

                    case 'tambah_produk':
                    include "pages/tambah_produk.php";
                    break;

                    case 'penjualan':
                    include "pages/penjualan.php";
                    break;

                    case 'struk':
                    include "pages/struk.php";
                    break;
                
                default:
                    include "pages/dashboard.php";
                    break;
            }

             ?>
        </div>
    </div>
</div>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    $("#menu-toggle").click(function(e) {
        e.preventDefault();
        $("#wrapper").toggleClass("toggled");
    });
</script>

</body>
</html>
