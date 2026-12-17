<?php
require_once "../controller/book.php";
$bookController = new Book();

$isEdit = false;
$data = [
    'id' => '',
    'cover' => '',
    'title' => '',
    'author' => '',
    'edition' => '',
    'stock' => ''
];

if (isset($_GET['id'])) {
    $isEdit = true;
    $bookData = $bookController->getBookById((int) $_GET['id']);
    if ($bookData) {
        $data = $bookData;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $isEdit ? 'Edit Buku' : 'Tambah Buku' ?> - Perpustakaan</title>
  <style>
    * { box-sizing: border-box; }
    body {
      font-family: Arial, sans-serif;
      background-color: #f0f6ff;
      color: #1e293b;
      margin: 0;
      padding: 40px 20px;
    }
    .form-container {
      max-width: 550px;
      margin: auto;
      background: #ffffff;
      padding: 30px;
      border-radius: 8px;
      border: 1px solid #dbeafe;
      box-shadow: 0 4px 12px rgba(29, 78, 216, 0.06);
    }
    h2 {
      margin-top: 0;
      margin-bottom: 20px;
      color: #1d4ed8;
    }
    .form-group { margin-bottom: 16px; }
    label {
      display: block;
      margin-bottom: 6px;
      font-size: 14px;
      font-weight: bold;
      color: #1e3a8a;
    }
    input[type="text"], input[type="number"] {
      width: 100%;
      padding: 10px;
      border: 1px solid #bfdbfe;
      border-radius: 5px;
      font-size: 14px;
      background-color: #ffffff;
      color: #1e293b;
    }
    input[type="text"]:focus, input[type="number"]:focus {
      outline: none;
      border-color: #2563eb;
      box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }
    .btn-submit {
      background-color: #2563eb;
      color: #ffffff;
      border: none;
      padding: 10px 18px;
      border-radius: 5px;
      cursor: pointer;
      font-size: 14px;
      font-weight: 600;
    }
    .btn-submit:hover { background-color: #1d4ed8; }
    .btn-batal {
      display: inline-block;
      margin-left: 10px;
      color: #2563eb;
      text-decoration: none;
      font-size: 14px;
    }
    .btn-batal:hover { text-decoration: underline; }
  </style>
</head>
<body>

  <div class="form-container">
    <h2><?= $isEdit ? 'Edit Data Buku' : 'Tambah Buku Baru' ?></h2>

    <form action="process.php" method="post">
      <input type="hidden" name="action" value="<?= $isEdit ? 'update' : 'create' ?>">
      <input type="hidden" name="id" value="<?= htmlspecialchars($data['id']) ?>">

      <div class="form-group">
        <label>Kode / Label Sampul</label>
        <input type="text" name="cover" placeholder="Contoh: BK-001 atau Sampul Biru" value="<?= htmlspecialchars($data['cover']) ?>" required>
      </div>

      <div class="form-group">
        <label>Judul Buku</label>
        <input type="text" name="title" value="<?= htmlspecialchars($data['title']) ?>" required>
      </div>

      <div class="form-group">
        <label>Penulis</label>
        <input type="text" name="author" value="<?= htmlspecialchars($data['author']) ?>" required>
      </div>

      <div class="form-group">
        <label>Edisi Buku</label>
        <input type="text" name="edition" placeholder="Contoh: Edisi ke-1 / Cetakan 2026" value="<?= htmlspecialchars($data['edition']) ?>" required>
      </div>

      <div class="form-group">
        <label>Jumlah Stok</label>
        <input type="number" name="stock" min="0" value="<?= htmlspecialchars($data['stock']) ?>" required>
      </div>

      <button type="submit" class="btn-submit"><?= $isEdit ? 'Simpan Perubahan' : 'Tambah Buku' ?></button>
      <a href="../index.php" class="btn-batal">Batal</a>
    </form>
  </div>

</body>
</html>