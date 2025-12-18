<?php 
//koneksi
$db = mysqli_connect("localhost", "root", "", "dbgreeny");  

// ambil semua produk
function getALLMatcha() {
    global $db;
    // query 
    $query = "SELECT * FROM minuman";
    $result = mysqli_query($db, $query);
    $row = [];
    while( $row = mysqli_fetch_assoc($result) ) {
        $rows[] = $row;
    }
    return $rows;

}

?>