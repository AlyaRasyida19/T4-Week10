<?php 
require_once 'config/database.php';

$stmt = $pdo->query("SELECT * FROM barang ORDER BY id DESC");
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

$no = 1;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Inventaris Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Daftar Inventaris Barang</h3>
    <a href="create.php" class="btn btn-secondary">Tambah Barang</a>
</div>

<table class="table table-bordered">
<tr>
    <th>No</th>
    <th>Nama Barang</th>
    <th>Kategori</th>
    <th>Jumlah</th>
    <th>Harga</th>
    <th>Lokasi</th>
    <th>created_at</th>
    <th>Aksi</th>
</tr>

<?php if (empty($data)): ?>
<tr>
    <td colspan="8" class="text-center">Data tidak ada</td>
</tr>
<?php else: ?>
    <?php foreach ($data as $row): ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row['nama_barang']) ?></td>
        <td><?= htmlspecialchars($row['kategori']) ?></td>
        <td><?= $row['jumlah'] ?></td>
        <td>Rp <?= number_format($row['harga'],0,',','.') ?></td>
        <td><?= htmlspecialchars($row['lokasi']) ?></td>
        <td><?= $row['created_at'] ?></td>
        <td>
            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data?')">Hapus</a>
        </td>
    </tr>
    <?php endforeach; ?>
<?php endif; ?>

</table>

</body>
</html>