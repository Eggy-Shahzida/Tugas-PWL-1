<?php
include 'config/koneksi.php';
include 'layout/header.php';

$query = mysqli_query($koneksi, "SELECT * FROM barang");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Data Barang</h3>
            <a href="tambah.php" class="btn btn-primary">Tambah Barang</a>

        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Stok</th>
                        <th>Harga</th>
                        <th>Foto</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while ($data = mysqli_fetch_assoc($query)) {
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $data['kode_barang'] ?></td>
                        <td><?= $data['nama_barang'] ?></td>
                        <td><?= $data['jumlah'] ?></td>
                        <td><?= $data['harga_jual'] ?></td>
                        <td><img src="uploads/<?= $data['foto'] ?>" alt="<?= $data['nama_barang'] ?>" width="100"></td>
                        <td>
                            <a href="edit.php?id=<?= $data['id_barang'] ?>" class="btn btn-warning">Edit</a>
                            <a href="hapus.php?id=<?= $data['id_barang'] ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>

        </div>


    </div>
    <?php include 'layout/footer.php'; ?>
</body>
</html>