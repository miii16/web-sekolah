<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Cek login
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}

// Koneksi database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_smk"; 
$koneksi = new mysqli($host, $user, $pass, $db);
if ($koneksi->connect_error) die("Koneksi gagal: " . $koneksi->connect_error);

// Ambil role user yang login
$role_user = $_SESSION['role'];

// Tambah user (khusus admin)
if($role_user === 'admin' && isset($_POST['submit'])){
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $stmt = $koneksi->prepare("INSERT INTO users (username, password, role, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("sss", $username, $password, $role);
    if($stmt->execute()) $success = "User berhasil ditambahkan!";
    else $error = "Error: " . $stmt->error;
    $stmt->close();
}

// Hapus user (khusus admin)
if($role_user === 'admin' && isset($_GET['hapus'])){
    $id_hapus = intval($_GET['hapus']);
    $koneksi->query("DELETE FROM users WHERE id=$id_hapus");
    header("Location: datauser.php");
    exit;
}

// Update user (khusus admin)
if($role_user === 'admin' && isset($_POST['update'])){
    $id = $_POST['id'];
    $username = $_POST['username'];
    $role = $_POST['role'];
    $password_baru = $_POST['password'];

    if(!empty($password_baru)){
        // Update dengan password baru
        $password_hash = password_hash($password_baru, PASSWORD_DEFAULT);
        $stmt = $koneksi->prepare("UPDATE users SET username=?, role=?, password=? WHERE id=?");
        $stmt->bind_param("sssi", $username, $role, $password_hash, $id);
    } else {
        // Update tanpa ubah password
        $stmt = $koneksi->prepare("UPDATE users SET username=?, role=? WHERE id=?");
        $stmt->bind_param("ssi", $username, $role, $id);
    }

    if($stmt->execute()) $success = "User berhasil diupdate!";
    else $error = "Error: " . $stmt->error;
    $stmt->close();
}

// Ambil semua data user
$result = $koneksi->query("SELECT * FROM users ORDER BY id ASC");

// Ambil data edit (jika ada)
if($role_user === 'admin' && isset($_GET['edit'])){
    $id_edit = intval($_GET['edit']);
    $edit_result = $koneksi->query("SELECT * FROM users WHERE id=$id_edit");
    $edit_data = $edit_result->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data User - SMKN 2 Bandung</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#fdfdfd;color:#222;scroll-behavior:smooth;}
nav{background:#fff;box-shadow:0 3px 10px rgba(0,0,0,0.08);
padding:15px 40px;display:flex;justify-content:space-between;align-items:center;
position:sticky;top:0;z-index:1000;transition:.3s;}
nav .logo{display:flex;align-items:center;gap:10px;font-size:1.3rem;font-weight:700;color:#d32f2f;}
nav .logo img{width:45px;border-radius:8px;}
nav ul{list-style:none;display:flex;gap:25px;align-items:center;}
nav ul li a{text-decoration:none;color:#222;font-weight:500;transition:.3s;}
nav ul li a:hover{color:#d32f2f;}
.logout-btn{
  background:#d32f2f;color:white;padding:8px 18px;border:none;border-radius:30px;
  cursor:pointer;font-weight:600;transition:.3s;
}
.logout-btn:hover{background:#ffeb3b;color:#000;transform:translateY(-3px);}
.page-header{padding:60px 20px;text-align:center;background:#d32f2f;color:white;}
.page-header h1{font-size:2rem;}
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
    <li><a href="dataguru.php">Data Guru</a></li>
    <li><a href="datasiswa.php">Data Siswa</a></li>
    <li><a href="datauser.php">Data User</a></li>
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
  <h1><?= ($role_user === 'admin') ? "Admin Data User SMKN 2 Bandung" : "Data User SMKN 2 Bandung" ?></h1>
</div>

<div class="container">
<?php if(isset($success)) echo "<div class='message success'>$success</div>"; ?>
<?php if(isset($error)) echo "<div class='message error'>$error</div>"; ?>

<?php if($role_user === 'admin'): ?>
<form method="post">
  <input type="hidden" name="id" value="<?= $edit_data['id'] ?? '' ?>">
  <input type="text" name="username" placeholder="Username" value="<?= $edit_data['username'] ?? '' ?>" required>
  <input type="password" name="password" placeholder="<?= isset($edit_data) ? 'Kosongkan jika tidak diubah' : 'Password' ?>">
  <select name="role" required>
    <option value="">-- Pilih Role --</option>
    <option value="admin" <?= (isset($edit_data['role']) && $edit_data['role']=='admin')?'selected':''; ?>>Admin</option>
    <option value="user" <?= (isset($edit_data['role']) && $edit_data['role']=='user')?'selected':''; ?>>User</option>
  </select>
  <?php if(isset($edit_data)): ?>
    <button type="submit" name="update">Update User</button>
  <?php else: ?>
    <button type="submit" name="submit">Tambah User</button>
  <?php endif; ?>
</form>
<?php endif; ?>

<!-- Tabel Data User -->
<table>
<thead>
<tr>
  <th>No</th>
  <th>Username</th>
  <th>Role</th>
  <th>Dibuat Pada</th>
  <?php if($role_user==='admin') echo "<th>Aksi</th>"; ?>
</tr>
</thead>
<tbody>
<?php $no=1; while($row=$result->fetch_assoc()): ?>
<tr>
  <td><?= $no++ ?></td>
  <td><?= htmlspecialchars($row['username']) ?></td>
  <td><?= htmlspecialchars($row['role']) ?></td>
  <td><?= htmlspecialchars($row['created_at']) ?></td>
  <?php if($role_user==='admin'): ?>
  <td class="actions-btn">
    <a href="?edit=<?= $row['id'] ?>" class="edit">Edit</a>
    <a href="?hapus=<?= $row['id'] ?>" class="delete" onclick="return confirm('Hapus user ini?')">Hapus</a>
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
