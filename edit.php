<?php
require_once 'config/database.php';

$pesan = '';
$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM barang WHERE id = :id");
$stmt->execute([':id' => $id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama     = trim($_POST['nama_barang'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $jumlah   = trim($_POST['jumlah'] ?? '');
    $harga    = trim($_POST['harga'] ?? '');
    $lokasi   = trim($_POST['lokasi'] ?? '');

    if (!empty($nama) && !empty($kategori) && !empty($harga)) {

        $stmt = $pdo->prepare("
            UPDATE barang 
            SET nama_barang = :nama,
                kategori   = :kategori,
                jumlah     = :jumlah,
                harga      = :harga,
                lokasi     = :lokasi
            WHERE id = :id
        ");

        $stmt->execute([
            ':nama'     => $nama,
            ':kategori' => $kategori,
            ':jumlah'   => $jumlah,
            ':harga'    => $harga,
            ':lokasi'   => $lokasi,
            ':id'       => $id
        ]);

        header("Location: index.php");
        exit;

    } else {
        $pesan = "Semua kolom wajib diisi!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Edit Barang</h3>

    <?php if ($pesan): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($pesan) ?></div>
<?php endif; ?>

    <a href="index.php" class="btn btn-secondary">Kembali</a>
</div>

<form method="POST">

    <div class="mb-3">
        <label>Nama Barang</label>
        <input type="text" name="nama_barang" value="<?= htmlspecialchars($data['nama_barang']) ?> "class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Kategori</label>
        <input type="text" name="kategori" value="<?= htmlspecialchars($data['kategori']) ?> " class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Jumlah</label>
        <input type="number" name="jumlah" value="<?= htmlspecialchars($data['jumlah']) ?>" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="harga" value="<?= htmlspecialchars($data['harga']) ?> "class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Lokasi</label>
        <input type="text" name="lokasi" value="<?= htmlspecialchars($data['lokasi']) ?> " class="form-control" required>
    </div>

    <button type="submit" name="submit" class="btn btn-warning">Update</button>

</form>

</body>
</html>