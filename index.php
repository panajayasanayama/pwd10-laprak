<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Buku - Perpustakaan</title>

  <style>
    * {
      box-sizing: border-box;
    }

    body {
      font-family: Arial, sans-serif;
      background-color: #f0f6ff;
      color: #1e293b;
      margin: 0;
      padding: 40px 20px;
    }

    .container {
      max-width: 1100px;
      margin: auto;
    }

    .header {
      background-color: #ffffff;
      border: 1px solid #dbeafe;
      border-radius: 8px;
      padding: 24px;
      margin-bottom: 25px;
      box-shadow: 0 4px 12px rgba(29, 78, 216, 0.06);
    }

    .header-top {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
      flex-wrap: wrap;
    }

    .user-bar {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 14px;
      color: #334155;
    }

    .logout {
      display: inline-block;
      background-color: #fee2e2;
      color: #b91c1c;
      text-decoration: none;
      padding: 8px 14px;
      border-radius: 5px;
      font-size: 13px;
      font-weight: 600;
    }

    .logout:hover {
      background-color: #fecaca;
    }

    h1 {
      margin-top: 0;
      margin-bottom: 10px;
      font-size: 28px;
      color: #1d4ed8;
    }

    .header p {
      color: #475569;
      font-size: 14px;
      line-height: 1.6;
      margin-top: 0;
    }

    .tambah {
      display: inline-block;
      background-color: #2563eb;
      color: #ffffff;
      text-decoration: none;
      padding: 10px 16px;
      border-radius: 5px;
      font-size: 14px;
      font-weight: 600;
      margin-top: 8px;
    }

    .tambah:hover {
      background-color: #1d4ed8;
    }

    .table-container {
      background-color: #ffffff;
      border: 1px solid #dbeafe;
      border-radius: 8px;
      overflow-x: auto;
      box-shadow: 0 4px 12px rgba(29, 78, 216, 0.06);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      min-width: 750px;
    }

    th {
      background-color: #eff6ff;
      font-size: 14px;
      font-weight: 600;
      color: #1e3a8a;
    }

    th,
    td {
      padding: 14px;
      border-bottom: 1px solid #e2e8f0;
      text-align: center;
    }

    td {
      font-size: 14px;
    }

    tr:hover td {
      background-color: #f8fbff;
    }

    tr:last-child td {
      border-bottom: none;
    }

    .badge-sampul {
      display: inline-block;
      background-color: #eff6ff;
      color: #1d4ed8;
      border: 1px solid #bfdbfe;
      padding: 4px 10px;
      border-radius: 999px;
      font-size: 12px;
      font-weight: 600;
    }

    .aksi {
      white-space: nowrap;
    }

    button {
      padding: 7px 11px;
      border: none;
      border-radius: 4px;
      font-size: 13px;
      cursor: pointer;
    }

    .edit {
      background-color: #dbeafe;
      color: #1d4ed8;
      font-weight: 600;
      margin-right: 4px;
    }

    .edit:hover {
      background-color: #bfdbfe;
    }

    .hapus {
      background-color: #fce8e8;
      color: #c0392b;
      font-weight: 600;
    }

    .hapus:hover {
      background-color: #f5d5d5;
    }

    form {
      display: inline;
    }

    .empty-row {
      color: #64748b;
      padding: 24px;
    }
  </style>
</head>

<body>

  <div class="container">

    <div class="header">
      <div class="header-top">
        <h1>Data Buku Perpustakaan</h1>
        <div class="user-bar">
          <span>Halo, <strong><?= htmlspecialchars($_SESSION['username'] ?? 'User') ?></strong></span>
          <a href="logout.php" class="logout">Logout</a>
        </div>
      </div>
      <p>Kelola koleksi buku perpustakaan di sini. Tambahkan buku baru, perbarui edisi atau jumlah stok, atau hapus buku yang sudah tidak tersedia.</p>

      <a href="crud/form.php" class="tambah">+ Tambah Buku</a>
    </div>

    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Sampul</th>
            <th>Judul Buku</th>
            <th>Penulis</th>
            <th>Edisi</th>
            <th>Stok</th>
            <th>Aksi</th>
          </tr>
        </thead>

        <tbody>
          <?php
          require_once "controller/book.php";
          $book = new Book();
          $datas = $book->getAllBooks();
          $i = 1;

          if (count($datas) > 0) {
            foreach ($datas as $data) {
          ?>
              <tr>
                <td><?= $i++ ?></td>
                <td>
                  <span class="badge-sampul"><?= htmlspecialchars($data['cover']) ?></span>
                </td>
                <td><?= htmlspecialchars($data['title']) ?></td>
                <td><?= htmlspecialchars($data['author']) ?></td>
                <td><?= htmlspecialchars($data['edition']) ?></td>
                <td><?= (int) $data['stock'] ?></td>
                <td class="aksi">
                  <a href="crud/form.php?id=<?= (int) $data['id'] ?>">
                    <button type="button" class="edit">Edit</button>
                  </a>

                  <form action="crud/delete.php" method="post" onsubmit="return confirm('Yakin ingin menghapus buku ini?');">
                    <input type="hidden" name="id" value="<?= (int) $data['id'] ?>">
                    <button type="submit" class="hapus">Hapus</button>
                  </form>
                </td>
              </tr>
          <?php
            }
          } else {
          ?>
            <tr>
              <td colspan="7" class="empty-row">Belum ada data buku. Klik <strong>+ Tambah Buku</strong> untuk menambahkan data baru.</td>
            </tr>
          <?php
          }
          ?>
        </tbody>
      </table>
    </div>

  </div>

</body>

</html>