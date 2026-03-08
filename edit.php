<?php

include 'config/koneksi.php';
include 'layout/header.php';

// Ambil data id dari URL
$id = $_GET['id'];

// Ambil data barang di database berdasarkan id
$query = mysqli_query($koneksi, "SELECT * FROM barang WHERE id_barang='$id'");

// Ambil data barang sebagai array
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class='card'>
        <div class='card-header'>
            <h5>Edit Data Barang</h5>
        </div>
        
        <div class='card-body'>
            <form action="proses_edit.php" method="POST" enctype="multipart/form-data">
               <input type="hidden" name="id_barang" value="<?php echo $data['id_barang']; ?>">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kode Barang</label>
                        <input type="text" name="kode_barang" class="form-control"
                        value="<?php echo $data['kode_barang']; ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control"
                        value="<?php echo $data['nama_barang']; ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kategori</label>
                        <input type="text" name="kategori" class="form-control"
                        value="<?php echo $data['kategori']; ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Satuan</label>
                        <input type="text" name="satuan" class="form-control"
                        value="<?php echo $data['satuan']; ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga Beli</label>
                        <input type="number" name="harga_beli" class="form-control"
                        value="<?php echo $data['harga_beli']; ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga Jual</label>
                        <input type="number" name="harga_jual" class="form-control"
                        value="<?php echo $data['harga_jual']; ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="jumlah" class="form-control"
                        value="<?php echo $data['jumlah']; ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Masuk</label>
                        <input type="date" name="tanggal_masuk" class="form-control"
                        value="<?php echo $data['tanggal_masuk']; ?>">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Foto Saat Ini</label>
                        <br>
                        <img src="uploads/<?php echo $data['foto']; ?>" width="100" class="img-thumbnail">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Ganti Foto</label>
                        <input type="file" name="foto" class="form-control">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control"><?php echo $data['keterangan']; ?></textarea>
                    </div>

                    </div>
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="index.php" class="btn btn-secondary">Kembali</a>
                    </div>
                    
                </div>

            </form>

        </div>

    </div>

    
</body>
</html>