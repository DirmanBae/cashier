<?php
session_start();

if (isset($_GET['id'])) {
    unset($_SESSION['keranjang'][$_GET['id']]);
}

header("Location: ?page=keranjang");
exit;