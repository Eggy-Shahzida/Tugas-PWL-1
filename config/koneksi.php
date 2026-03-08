<?php
// Koneksi ke database
$host = "localhost";
$username = "root";
$password = "";
$database = "dbk_inventaris_barang";

// Membuat koneksi ke database
$koneksi = mysqli_connect($host, $username, $password, $database);

// Cek koneksi
if (!$koneksi){
    die("koneksi database gagal:". mysqli_connect_error());
}
?>