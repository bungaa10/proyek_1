<?php include '../config/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Cafe</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
  <style>
    :root {
      --primary-color: #2c3e50;
      --secondary-color: #34495e;
      --accent-color: #3498db;
    }

    * {
      box-sizing: border-box;
    }

    body, html {
      margin: 0;
      padding: 0;
      height: 100%;
      font-family: Arial, sans-serif;
      background: #f8f9fa;
    }

    .container-fluid {
      display: flex;
      min-height: 100vh;
    }

    /* Sidebar */
    .sidebar {
      background: var(--primary-color);
      color: white;
      width: 250px; /* fixed width */
      padding: 20px;
      box-shadow: 2px 0 5px rgba(0,0,0,0.1);
      display: flex;
      flex-direction: column;
    }

    .sidebar h3 {
      margin-bottom: 30px;
      text-align: center;
      font-weight: bold;
    }

    .sidebar .nav-link {
      color: rgba(255,255,255,0.8);
      padding: 12px 15px;
      margin: 6px 0;
      border-radius: 8px;
      text-decoration: none;
      display: flex;
      align-items: center;
      transition: all 0.3s ease;
    }

    .sidebar .nav-link i {
      margin-right: 10px;
      min-width: 20px;
      text-align: center;
    }

    .sidebar .nav-link:hover,
    .sidebar .nav-link.active {
      background: var(--accent-color);
      color: white;
      transform: translateX(5px);
    }

    /* Main content */
    .main-content {
      flex-grow: 1;
      padding: 20px;
      overflow-x: auto; /* supaya tabel bisa di-scroll horizontal kalau lebar kecil */
      background: white;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
    }

    table thead tr {
      background: var(--primary-color);
      color: white;
    }

    table th, table td {
      padding: 12px 15px;
      border: 1px solid #ddd;
      text-align: left;
      vertical-align: middle;
    }

    table img {
      max-width: 100px;
      height: auto;
      display: block;
    }

    /* Tombol aksi */
    .btn-edit, .btn-delete {
      text-decoration: none;
      padding: 6px 12px;
      border-radius: 4px;
      color: white;
      font-weight: 600;
      font-size: 0.9em;
      margin-right: 5px;
      display: inline-block;
    }

    .btn-edit {
      background-color: #3498db;
    }

    .btn-edit:hover {
      background-color: #2980b9;
    }

    .btn-delete {
      background-color: #e74c3c;
    }

    .btn-delete:hover {
      background-color: #c0392b;
    }

    /* Responsive */
    @media(max-width: 768px) {
      .container-fluid {
        flex-direction: column;
      }
      .sidebar {
        width: 100%;
        min-height: auto;
        box-shadow: none;
      }
      .main-content {
        padding: 15px 10px;
      }
    }

  </style>
</head>
<body>

<div class="container-fluid">
  <aside class="sidebar">
    <h3><i class="fas fa-coffee"></i> Cafe Admin</h3>
    <nav>
      <a href="tampil.php" class="nav-link "><i class="fa-solid fa-house-user"></i> Dashboard</a>
      <a href="index.php" class="nav-link active"><i class="fas fa-utensils"></i> Kelola Menu</a>
      <a href="laporan.php" class="nav-link"><i class="fas fa-chart-bar"></i> Laporan</a>
      <a href="logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
  </aside>

  <main class="main-content">
    <h2>Daftar Menu</h2>
    <table>
      <thead>
        <tr>
          <th>No</th>
          <th>Nama Menu</th>
          <th>Deskripsi</th>
          <th>Harga</th>
          <th>Gambar</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
          $result = mysqli_query($connt, "SELECT * FROM menu_baru");
          $no = 1;
          while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <tr>
          <td><?= $no++; ?></td>
          <td><?= htmlspecialchars($row['nama'] ?? '[Nama kosong]'); ?></td>
          <td><?= htmlspecialchars($row['deskripsi'] ?? '[Deskripsi kosong]'); ?></td>
          <td><?= htmlspecialchars($row['harga']); ?></td>
          <td><img src="../images/<?= htmlspecialchars($row['gambar']); ?>" alt="Gambar Menu"></td>
          <td>
            <a href="tambah.php?id=<?= $row['id']; ?>" class="btn-edit">tambah</a>
            <a href="edit.php?id=<?= $row['id']; ?>" class="btn-edit">Edit</a>
            <a href="hapus.php?id=<?= $row['id']; ?>" class="btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus menu ini?');">Hapus</a>
          </td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </main>
</div>

</body>
</html>
