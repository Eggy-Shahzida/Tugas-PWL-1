<?php
include 'config/koneksi.php';
include 'layout/header.php';



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="card p-0 p-md-4">

<div class="card-header">
<h5>Tambah Data Barang</h5>
</div>

<div class="card-body">

<form action="proses_tambah.php" method="POST" enctype="multipart/form-data">

<div class="row">

<div class="col-md-6 mb-3">
<label class="form-label">Kode Barang</label>
<input type="text" name="kode_barang" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Nama Barang</label>
<input type="text" name="nama_barang" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Kategori</label>
<input type="text" name="kategori" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Satuan</label>
<input type="text" name="satuan" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Harga Beli</label>
<input type="number" name="harga_beli" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Harga Jual</label>
<input type="number" name="harga_jual" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Jumlah</label>
<input type="number" name="jumlah" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Tanggal Masuk</label>
<input type="date" name="tanggal_masuk" class="form-control">
</div>

<div class="col-md-12 mb-3">
<label class="form-label">Foto Barang</label>
<input type="file" name="foto" class="form-control" required>
</div>

<div class="col-md-12 mb-3">
<label class="form-label">Keterangan</label>
<textarea name="keterangan" class="form-control"></textarea>
</div>

</div>

<button type="submit" class="btn btn-primary">Simpan</button>
<a href="index.php" class="btn btn-secondary">Kembali</a>

</form>

</div>
</div>

<?php
include 'layout/footer.php';
?>
</body>
</html>