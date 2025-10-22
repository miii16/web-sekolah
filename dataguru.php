<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

// cek login
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}

// koneksi database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_smk"; 
$koneksi = new mysqli($host, $user, $pass, $db);
if ($koneksi->connect_error) die("Koneksi gagal: " . $koneksi->connect_error);

// ambil role user
$role_user = $_SESSION['role'];

// tambah data guru
if($role_user === 'admin' && isset($_POST['submit'])){
    $nama = $_POST['nama'];
    $nip = $_POST['nip'];
    $mapel = $_POST['mapel'];
    $jenis_kelamin = $_POST['jenis_kelamin'];

    $stmt = $koneksi->prepare("INSERT INTO guru (nama, nip, mapel, jenis_kelamin) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nama, $nip, $mapel, $jenis_kelamin);
    if($stmt->execute()) $success = "Data guru berhasil ditambahkan!";
    else $error = "Error: " . $stmt->error;
    $stmt->close();
}

// hapus data
if($role_user === 'admin' && isset($_GET['hapus'])){
    $id_hapus = intval($_GET['hapus']);
    $koneksi->query("DELETE FROM guru WHERE id=$id_hapus");
    header("Location: dataguru.php");
    exit;
}

// update data guru
if($role_user === 'admin' && isset($_POST['update'])){
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $nip = $_POST['nip'];
    $mapel = $_POST['mapel'];
    $jenis_kelamin = $_POST['jenis_kelamin'];

    $stmt = $koneksi->prepare("UPDATE guru SET nama=?, nip=?, mapel=?, jenis_kelamin=? WHERE id=?");
    $stmt->bind_param("ssssi", $nama, $nip, $mapel, $jenis_kelamin, $id);
    if($stmt->execute()) $success = "Data guru berhasil diupdate!";
    else $error = "Error: " . $stmt->error;
    $stmt->close();
}

// ambil semua data guru
$result = $koneksi->query("SELECT * FROM guru ORDER BY id ASC");

// ambil data edit jika ada
if($role_user === 'admin' && isset($_GET['edit'])){
    $id_edit = intval($_GET['edit']);
    $edit_result = $koneksi->query("SELECT * FROM guru WHERE id=$id_edit");
    $edit_data = $edit_result->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Guru - SMKN 2 Bandung</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#fdfdfd;color:#222;scroll-behavior:smooth;}

/* Navbar */
nav{background:#fff;box-shadow:0 3px 10px rgba(0,0,0,0.08);
padding:15px 40px;display:flex;justify-content:space-between;align-items:center;
position:sticky;top:0;z-index:1000;transition:.3s;}
nav .logo{display:flex;align-items:center;gap:10px;font-size:1.3rem;font-weight:700;color:#d32f2f;}
nav .logo img{width:45px;border-radius:8px;}
nav ul{list-style:none;display:flex;gap:25px;align-items:center;}
nav ul li a{text-decoration:none;color:#222;font-weight:500;transition:.3s;}
nav ul li a:hover{color:#d32f2f;}
.logout-btn{
  background:#d32f2f;
  color:white;
  padding:8px 18px;
  border:none;
  border-radius:30px;
  cursor:pointer;
  font-weight:600;
  transition:.3s;
}
.logout-btn:hover{
  background:#ffeb3b;
  color:#000;
  transform:translateY(-3px);
}

/* Header */
.page-header{padding:60px 20px;text-align:center;background:#d32f2f;color:white;}
.page-header h1{font-size:2rem;}

/* Container */
.container{max-width:1000px;margin:30px auto;padding:0 20px;}
form{margin-bottom:30px;display:flex;flex-wrap:wrap;gap:10px;background:white;padding:20px;
box-shadow:0 2px 8px rgba(0,0,0,0.1);border-radius:8px;}
form input, form select{padding:10px;border:1px solid #ccc;border-radius:5px;flex:1;}
form button{background:#d32f2f;color:white;padding:10px 20px;border:none;border-radius:5px;cursor:pointer;transition:.3s;}
form button:hover{background:#ffeb3b;color:#000;}
table{width:100%;border-collapse:collapse;background:white;box-shadow:0 2px 8px rgba(0,0,0,0.1);border-radius:8px;overflow:hidden;}
th,td{padding:12px 15px;text-align:left;border-bottom:1px solid #ddd;}
th{background:#d32f2f;color:white;}
tr:hover{background:#f1f1f1;}
.actions-btn{display:flex;gap:10px;}
.actions-btn a{text-decoration:none;padding:6px 12px;border-radius:5px;color:white;font-size:.9rem;}
.edit{background:#ffa000;}
.delete{background:#d32f2f;}
.message{margin-bottom:15px;padding:10px;border-radius:5px;}
.success{background:#d4edda;color:#155724;}
.error{background:#f8d7da;color:#721c24;}

/* Footer */
footer{background:#111;color:white;text-align:center;padding:30px 20px;margin-top:60px;font-size:.9rem;}
footer span{color:#ffeb3b;}
</style>
</head>
<body>

<!-- Navbar -->
<nav>
  <div class="logo"><img src="smkn2.png" alt="logo"> SMKN 2 Bandung</div>
  <ul>
    <li><a href="projek.php">Beranda</a></li>
    <li><a href="#jurusan">Jurusan</a></li>
    <li><a href="contact">Kontak</a></li>
    <li>
      <form action="logout.php" method="POST" style="display:inline;">
        <button type="submit" class="logout-btn">
          <i class="fas fa-sign-out-alt"></i> Logout (<?= htmlspecialchars($_SESSION['username']) ?>)
        </button>
      </form>
    </li>
  </ul>
</nav>

<!-- Header -->
<div class="page-header">
  <h1><?= ($role_user === 'admin') ? "Admin Data Guru SMKN 2 Bandung" : "Data Guru SMKN 2 Bandung" ?></h1>
</div>

<div class="container">
<?php if(isset($success)) echo "<div class='message success'>$success</div>"; ?>
<?php if(isset($error)) echo "<div class='message error'>$error</div>"; ?>

<?php if($role_user === 'admin'): ?>
<form method="post">
  <input type="hidden" name="id" value="<?= isset($edit_data['id']) ? $edit_data['id'] : '' ?>">
  <input type="text" name="nama" placeholder="Nama Guru" value="<?= $edit_data['nama'] ?? '' ?>" required>
  <input type="text" name="nip" placeholder="NIP" value="<?= $edit_data['nip'] ?? '' ?>" required>
  <input type="text" name="mapel" placeholder="Mata Pelajaran" value="<?= $edit_data['mapel'] ?? '' ?>" required>
  <select name="jenis_kelamin" required>
    <option value="">-- Jenis Kelamin --</option>
    <option value="Laki-laki" <?= (isset($edit_data['jenis_kelamin']) && $edit_data['jenis_kelamin']=='Laki-laki')?'selected':''; ?>>Laki-laki</option>
    <option value="Perempuan" <?= (isset($edit_data['jenis_kelamin']) && $edit_data['jenis_kelamin']=='Perempuan')?'selected':''; ?>>Perempuan</option>
  </select>
  <?php if(isset($edit_data)): ?>
    <button type="submit" name="update">Update Data</button>
  <?php else: ?>
    <button type="submit" name="submit">Tambah Data</button>
  <?php endif; ?>
</form>
<?php endif; ?>

<!-- Tabel Guru -->
<table>
<thead>
<tr>
  <th>No</th>
  <th>Nama</th>
  <th>NIP</th>
  <th>Mata Pelajaran</th>
  <th>Jenis Kelamin</th>
  <?php if($role_user==='admin') echo "<th>Aksi</th>"; ?>
</tr>
</thead>
<tbody>
<?php $no=1; while($row=$result->fetch_assoc()): ?>
<tr>
  <td><?= $no++ ?></td>
  <td><?= htmlspecialchars($row['nama']) ?></td>
  <td><?= htmlspecialchars($row['nip']) ?></td>
  <td><?= htmlspecialchars($row['mapel']) ?></td>
  <td><?= htmlspecialchars($row['jenis_kelamin']) ?></td>
  <?php if($role_user==='admin'): ?>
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

<footer>
  &copy; 2025 <span>SMKN 2 Bandung</span>
</footer>

</body>
</html>
