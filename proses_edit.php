<?php

include 'config/koneksi.php';

// mengambil data dari form
$id_barang = $_POST['id_barang'];
$kode_barang = $_POST['kode_barang'];
$nama_barang = $_POST['nama_barang'];
$kategori = $_POST['kategori'];
$satuan = $_POST['satuan'];
$harga_beli = $_POST['harga_beli'];
$harga_jual = $_POST['harga_jual'];
$jumlah = $_POST['jumlah'];
$tanggal_masuk = $_POST['tanggal_masuk'];
$keterangan = $_POST['keterangan'];

// mengambil informasi foto lama
$nama_file = $_FILES['foto']['name'];
$lokasi_file = $_FILES['foto']['tmp_name'];

// cek apakah ada file foto yang diupload
if (!empty($nama_file)) {

    // jika ada file foto yang diupload, maka proses update dengan foto baru

    // membuat nama file baru untuk menghindari konflik nama file
    $nama_file_baru = time() . '_' . $nama_file;
    // menentukan lokasi penyimpanan file
    $tujuan_file = 'uploads/' . $nama_file_baru;
    // memindahkan file ke lokasi penyimpanan
    move_uploaded_file($lokasi_file, $tujuan_file);

    // update data dengan foto baru
    $query = "UPDATE barang SET kode_barang='$kode_barang', nama_barang='$nama_barang', kategori='$kategori', satuan='$satuan', harga_beli='$harga_beli', harga_jual='$harga_jual', jumlah='$jumlah', tanggal_masuk='$tanggal_masuk', foto='$nama_file_baru', keterangan='$keterangan' WHERE id_barang='$id_barang'";

} else {

    // jika tidak ada file foto yang diupload, maka proses update tanpa mengubah foto
    $query = "UPDATE barang SET kode_barang='$kode_barang', nama_barang='$nama_barang', kategori='$kategori', satuan='$satuan', harga_beli='$harga_beli', harga_jual='$harga_jual', jumlah='$jumlah', tanggal_masuk='$tanggal_masuk', keterangan='$keterangan' WHERE id_barang='$id_barang'";
}

// menjalankan query update
$result = mysqli_query($koneksi, $query);

if ($result) {
    // redirect ke halaman index.php setelah berhasil update data
    header("Location: index.php");
    exit();
} else {
    echo "Error: " . mysqli_error($koneksi);
}

?>