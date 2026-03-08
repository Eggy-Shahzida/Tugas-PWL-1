<?php

include 'config/koneksi.php';

/*
1. Mengambil id dari URL
*/

$id = $_GET['id'];

/*
2. Mengambil data barang untuk mengetahui nama file foto
*/

$query = mysqli_query($koneksi, "SELECT * FROM barang WHERE id_barang='$id'");
$data = mysqli_fetch_assoc($query);

/*
3. Menghapus file foto dari folder uploads
*/

$foto = $data['foto'];

if ($foto != "") {

    $path = "uploads/" . $foto;

    if (file_exists($path)) {

        unlink($path);

    }

}

/*
4. Menghapus data dari database
*/

$hapus = mysqli_query($koneksi, "DELETE FROM barang WHERE id_barang='$id'");

/*
5. Mengecek apakah berhasil
*/

if ($hapus) {

    header("Location: index.php");

} else {

    echo "Data gagal dihapus";

}