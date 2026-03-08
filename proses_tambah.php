<?php

include 'config/koneksi.php';

// Ambil data dari form
$kode_barang = $_POST['kode_barang'];
$nama_barang = $_POST['nama_barang'];
$kategori = $_POST['kategori'];
$satuan = $_POST['satuan'];
$harga_beli = $_POST['harga_jual'];
$harga_jual = $_POST['harga_jual'];
$jumlah = $_POST['jumlah'];
$tanggal_masuk = $_POST['tanggal_masuk'];
$keterangan = $_POST['keterangan'];

// ambil data foto
$foto = $_FILES['foto'];
$nama_file = $foto['name'];
$lokasi_file = $_FILES['foto']['tmp_name'];
$ukuran_file = $foto['size'];
$error_file = $foto['error'];

// membuat nama file baru untuk menghindari konflik nama file
$nama_file_baru = time() . '_' . $nama_file;

// menentukan lokasi penyimpanan file
$tujuan_file = 'uploads/' . $nama_file_baru;

// memindahkan file ke lokasi penyimpanan
$upload = move_uploaded_file($lokasi_file, $tujuan_file);

if ($upload) {
    // Simpan data ke database
    $query = "INSERT INTO barang (kode_barang, nama_barang, kategori, satuan, harga_beli, harga_jual, jumlah, tanggal_masuk, foto, keterangan) VALUES ('$kode_barang', '$nama_barang', '$kategori', '$satuan', '$harga_beli', '$harga_jual', '$jumlah', '$tanggal_masuk', '$nama_file_baru', '$keterangan')";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        // Redirect ke halaman index.php setelah berhasil menyimpan data
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
    
}


?>