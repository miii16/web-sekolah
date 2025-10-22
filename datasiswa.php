<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 🔹 Cek login
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit;
}

// 🔹 Koneksi database
$koneksi = new mysqli("localhost", "root", "", "db_smk");
if ($koneksi->connect_error) die("Koneksi gagal: " . $koneksi->connect_error);

$role_user = $_SESSION['role'];

// 🔹 Tambah data
if ($role_user === 'admin' && isset($_POST['submit'])) {
  $nama = $_POST['nama'];
  $nis = $_POST['nis'];
  $jurusan = $_POST['jurusan'];
  $kelas = $_POST['kelas'];

  $stmt = $koneksi->prepare("INSERT INTO siswa (nama, nis, jurusan, kelas) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("ssss", $nama, $nis, $jurusan, $kelas);
  $stmt->execute() ? $success = "Data berhasil ditambahkan!" : $error = "Error: " . $stmt->error;
  $stmt->close();
}

// 🔹 Hapus data
if ($role_user === 'admin' && isset($_GET['hapus'])) {
  $id = intval($_GET['hapus']);
  $koneksi->query("DELETE FROM siswa WHERE id=$id");
  header("Location: datasiswa.php");
  exit;
}

// 🔹 Update data
if ($role_user === 'admin' && isset($_POST['update'])) {
  $id = $_POST['id'];
  $nama = $_POST['nama'];
  $nis = $_POST['nis'];
  $jurusan = $_POST['jurusan'];
  $kelas = $_POST['kelas'];

  $stmt = $koneksi->prepare("UPDATE siswa SET nama=?, nis=?, jurusan=?, kelas=? WHERE id=?");
  $stmt->bind_param("ssssi", $nama, $nis, $jurusan, $kelas, $id);
  $stmt->execute() ? $success = "Data berhasil diupdate!" : $error = "Error: " . $stmt->error;
  $stmt->close();
}

// 🔹 Ambil semua data siswa
$result = $koneksi->query("SELECT * FROM siswa ORDER BY id ASC");

// 🔹 Data edit
if ($role_user === 'admin' && isset($_GET['edit'])) {
  $id_edit = intval($_GET['edit']);
  $edit_data = $koneksi->query("SELECT * FROM siswa WHERE id=$id_edit")->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Siswa - SMKN 2 Bandung</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
  /* ====== STYLE GLOBAL ====== */
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Poppins", sans-serif;
  }
  body {
    background: #fafafa;
    color: #222;
  }

  /* ====== NAVBAR ====== */
  nav {
    background: #fff;
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
    padding: 15px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: sticky;
    top: 0;
    z-index: 1000;
  }
  .logo {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 1.3rem;
    font-weight: 700;
    color: #d32f2f;
  }
  .logo img {
    width: 45px;
    border-radius: 8px;
  }
  nav ul {
    list-style: none;
    display: flex;
    gap: 25px;
    align-items: center;
  }
  nav ul li a {
    text-decoration: none;
    color: #222;
    font-weight: 500;
    transition: 0.3s;
  }
  nav ul li a:hover {
    color: #d32f2f;
  }
  .logout-btn {
    background: #d32f2f;
    color: white;
    padding: 8px 18px;
    border: none;
    border-radius: 30px;
    cursor: pointer;
    font-weight: 600;
    transition: 0.3s;
  }
  .logout-btn:hover {
    background: #ffeb3b;
    color: #000;
    transform: translateY(-3px);
  }

  /* ====== HEADER ====== */
  .page-header {
    padding: 60px 20px;
    text-align: center;
    background: #d32f2f;
    color: white;
  }
  .page-header h1 {
    font-size: 2rem;
  }

  /* ====== CONTAINER ====== */
  .container {
    max-width: 1000px;
    margin: 30px auto;
    padding: 0 20px;
  }

  /* ====== FORM TAMBAH/UPDATE ====== */
  form {
    margin-bottom: 30px;
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    background: white;
    padding: 20px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
  }
  form input, form select {
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    flex: 1;
  }
  form button {
    background: #d32f2f;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: 0.3s;
  }
  form button:hover {
    background: #ffeb3b;
    color: #000;
  }

  /* ====== TABEL ====== */
  table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
    overflow: hidden;
  }
  th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
  }
  th {
    background: #d32f2f;
    color: white;
  }
  tr:hover {
    background: #f1f1f1;
  }

  .actions-btn {
    display: flex;
    gap: 10px;
  }
  .actions-btn a {
    text-decoration: none;
    padding: 6px 12px;
    border-radius: 5px;
    color: white;
    font-size: 0.9rem;
  }
  .edit {
    background: #ffa000;
  }
  .delete {
    background: #d32f2f;
  }

  /* ====== PESAN ====== */
  .message {
    margin-bottom: 15px;
    padding: 10px;
    border-radius: 5px;
  }
  .success {
    background: #d4edda;
    color: #155724;
  }
  .error {
    background: #f8d7da;
    color: #721c24;
  }

  /* ====== FOOTER ====== */
  footer {
    background: #111;
    color: white;
    text-align: center;
    padding: 30px 20px;
    margin-top: 60px;
    font-size: 0.9rem;
  }
  footer span {
    color: #ffeb3b;
  }
  </style>
</head>
<body>

<!-- ====== NAVBAR ====== -->
<nav>
  <div class="logo">
    <img src="smkn2.png" alt="logo">
    SMKN 2 Bandung
  </div>
  <ul>
    <li><a href="projek.php">Beranda</a></li>
    <li><a href="#jurusan">Jurusan</a></li>
    <li><a href="contact.php">Kontak</a></li>
    <li>
      <form action="logout.php" method="POST" style="display:inline;">
        <button type="submit" class="logout-btn">
          <i class="fas fa-sign-out-alt"></i>
          Logout (<?= htmlspecialchars($_SESSION['username']) ?>)
        </button>
      </form>
    </li>
  </ul>
</nav>

<!-- ====== HEADER ====== -->
<div class="page-header">
  <h1>
    <?= ($role_user === 'admin') ? "Admin SMKN 2 Bandung" : "Data Siswa SMKN 2 Bandung" ?>
  </h1>
</div>

<!-- ====== ISI HALAMAN ====== -->
<div class="container">

  <?php if (isset($success)) echo "<div class='message success'>$success</div>"; ?>
  <?php if (isset($error)) echo "<div class='message error'>$error</div>"; ?>

  <?php if ($role_user === 'admin'): ?>
  <form method="post">
    <input type="hidden" name="id" value="<?= $edit_data['id'] ?? '' ?>">
    <input type="text" name="nama" placeholder="Nama siswa" value="<?= $edit_data['nama'] ?? '' ?>" required>
    <input type="text" name="nis" placeholder="NIS" value="<?= $edit_data['nis'] ?? '' ?>" required>

    <select name="jurusan" required>
      <option value="">-- Pilih Jurusan --</option>
      <?php foreach(['RPL','TKJ','Mesin','DKV','Pengelasan'] as $j): ?>
        <option value="<?= $j ?>" <?= (isset($edit_data['jurusan']) && $edit_data['jurusan']==$j)?'selected':''; ?>>
          <?= $j ?>
        </option>
      <?php endforeach; ?>
    </select>

    <select name="kelas" required>
      <option value="">-- Pilih Kelas --</option>
      <?php foreach(['X','XI','XII'] as $k): ?>
        <option value="<?= $k ?>" <?= (isset($edit_data['kelas']) && $edit_data['kelas']==$k)?'selected':''; ?>>
          <?= $k ?>
        </option>
      <?php endforeach; ?>
    </select>

    <?php if (isset($edit_data)): ?>
      <button type="submit" name="update">Update Data</button>
    <?php else: ?>
      <button type="submit" name="submit">Tambah Data</button>
    <?php endif; ?>
  </form>
  <?php endif; ?>

  <!-- ====== TABEL DATA SISWA ====== -->
  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>NIS</th>
        <th>Jurusan</th>
        <th>Kelas</th>
        <?php if ($role_user === 'admin') echo "<th>Aksi</th>"; ?>
      </tr>
    </thead>
    <tbody>
      <?php $no=1; while ($row=$result->fetch_assoc()): ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row['nama']) ?></td>
        <td><?= htmlspecialchars($row['nis']) ?></td>
        <td><?= htmlspecialchars($row['jurusan']) ?></td>
        <td><?= htmlspecialchars($row['kelas']) ?></td>

        <?php if ($role_user === 'admin'): ?>
        <td class="actions-btn">
          <a href="?edit=<?= $row['id'] ?>" class="edit">Edit</a>
          <a href="?hapus=<?= $row['id'] ?>" class="delete" onclick="return confirm('Hapus data ini?')">Hapus</a>
        </td>
        <?php endif; ?>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<!-- ====== FOOTER ====== -->
<footer>
  &copy; 2025 <span>SMKN 2 Bandung</span>
</footer>

</body>
</html>
