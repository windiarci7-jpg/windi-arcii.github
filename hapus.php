<?php
// hapus.php

// biasanya ambil id dari URL
// contoh: hapus.php?id=1
$id = $_GET['id'] ?? null;

if ($id) {
    // nanti di sini logika hapus database
    // contoh:
    // mysqli_query($conn, "DELETE FROM produk WHERE id='$id'");
}

// kembali ke halaman utama
header("Location: index.php");
exit;
