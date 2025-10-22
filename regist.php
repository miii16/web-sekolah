<?php
// ====== Koneksi Database ======
$conn = new mysqli("localhost", "root", "", "db_smk");

// Cek koneksi
if ($conn->connect_error) {
  die("Koneksi gagal: " . $conn->connect_error);
}

// ====== Proses Register ======
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $username = $conn->real_escape_string($_POST['username']);
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $role     = $conn->real_escape_string($_POST['role']);

  // Cek apakah username sudah digunakan
  $cek = $conn->query("SELECT * FROM users WHERE username='$username'");
  if ($cek->num_rows > 0) {
    $error = "Username sudah digunakan!";
  } else {
    // Simpan data user baru
    $insert = $conn->query("INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')");
    if ($insert) {
      $success = "Registrasi berhasil! <a href='login.php'>Login sekarang</a>";
    } else {
      $error = "Terjadi kesalahan: " . $conn->error;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - SMKN 2 Bandung</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    /* ===== Reset & Font ===== */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background: #fdfdfd;
      color: #222;
      scroll-behavior: smooth;
    }

    /* ===== Navbar ===== */
    nav {
      background: #fff;
      box-shadow: 0 3px 10px rgba(0,0,0,0.08);
      padding: 15px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 1000;
      transition: 0.3s;
    }

    nav.scrolled {
      background: #d32f2f;
      color: white;
    }

    nav .logo {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 1.3rem;
      font-weight: 700;
      color: #d32f2f;
      transition: 0.3s;
    }

    nav.scrolled .logo {
      color: white;
    }

    nav .logo img {
      width: 45px;
      height: auto;
      border-radius: 8px;
    }

    nav ul {
      list-style: none;
      display: flex;
      gap: 25px;
    }

    nav ul li a {
      text-decoration: none;
      color: #222;
      font-weight: 500;
      position: relative;
      transition: 0.3s;
    }

    nav ul li a::after {
      content: "";
      position: absolute;
      width: 0;
      height: 2px;
      left: 0;
      bottom: -5px;
      background: #ffeb3b;
      transition: 0.3s;
    }

    nav ul li a:hover {
      color: #d32f2f;
    }

    nav ul li a:hover::after {
      width: 100%;
    }

    nav.scrolled ul li a {
      color: white;
    }

    nav.scrolled ul li a:hover {
      color: #ffeb3b;
    }

    .menu-toggle {
      display: none;
      font-size: 1.5rem;
      cursor: pointer;
    }

    .actions {
      display: flex;
      gap: 15px;
      align-items: center;
    }

    .actions .login {
      background: #d32f2f;
      color: white;
      padding: 8px 18px;
      border-radius: 30px;
      text-decoration: none;
      font-weight: 600;
      transition: 0.3s;
    }

    .actions .login:hover {
      background: #ffeb3b;
      color: #000;
      transform: translateY(-3px);
    }

    @media (max-width: 768px) {
      nav ul {
        display: none;
        flex-direction: column;
        position: absolute;
        top: 70px;
        right: 0;
        background: #fff;
        width: 200px;
        padding: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
      }

      nav ul.active {
        display: flex;
      }

      nav ul li {
        margin: 10px 0;
      }

      .menu-toggle {
        display: block;
      }
    }

    /* ===== Register Card ===== */
    .register-section {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 80vh;
      padding: 20px;
    }

    .register-card {
      background: white;
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.15);
      width: 100%;
      max-width: 400px;
      text-align: center;
    }

    .register-card i {
      font-size: 3rem;
      color: #d32f2f;
      margin-bottom: 15px;
    }

    .register-card h2 {
      font-size: 1.8rem;
      margin-bottom: 20px;
      color: #d32f2f;
    }

    .register-card form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    .register-card input,
    .register-card select {
      padding: 12px;
      border-radius: 10px;
      border: 1px solid #ccc;
      font-size: 1rem;
    }

    .register-card button {
      padding: 12px;
      border-radius: 30px;
      border: none;
      background: #d32f2f;
      color: white;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s;
    }

    .register-card button:hover {
      background: #ffeb3b;
      color: #000;
    }

    .register-card .link {
      margin-top: 10px;
      font-size: 0.9rem;
    }

    .register-card .link a {
      color: #d32f2f;
      text-decoration: none;
      font-weight: 500;
    }

    .register-card .link a:hover {
      color: #ffeb3b;
    }

    .error {
      color: red;
      margin-bottom: 10px;
      font-size: 0.9rem;
    }

    .success {
      color: green;
      margin-bottom: 10px;
      font-size: 0.9rem;
    }

    /* ===== Footer ===== */
    footer {
      background: #111;
      color: white;
      text-align: center;
      padding: 30px 20px;
      margin-top: 40px;
      font-size: 0.9rem;
    }

    footer span {
      color: #ffeb3b;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav id="navbar">
    <div class="logo">
      <img src="smkn2.png" alt="logo"> SMKN 2 Bandung
    </div>
    <ul>
      <li><a href="projek.php">Beranda</a></li>
      <li><a href="#jurusan">Jurusan</a></li>
      <li><a href="contact.html">Kontak</a></li>
    </ul>
    <div class="actions">
      <a href="login.php" class="login">Login</a>
      <div class="menu-toggle"><i class="fas fa-bars"></i></div>
    </div>
  </nav>

  <!-- Register Section -->
  <div class="register-section">
    <div class="register-card">
      <i class="fas fa-user-plus"></i>
      <h2>Register</h2>

      <!-- Pesan Error / Sukses -->
      <?php if (isset($error)): ?>
        <div class="error"><?= htmlspecialchars($error); ?></div>
      <?php elseif (isset($success)): ?>
        <div class="success"><?= $success; ?></div>
      <?php endif; ?>

      <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <select name="role" required>
          <option value="">-- Pilih Role --</option>
          <option value="admin">Admin</option>
          <option value="user">User</option>
        </select>
        <button type="submit">Daftar</button>
      </form>

      <div class="link">
        Sudah punya akun? <a href="login.php">Login</a>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer>
    &copy; 2025 <span>SMKN 2 Bandung</span> | Semua Hak Dilindungi
  </footer>

  <script>
    // Navbar scroll effect
    const nav = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
      nav.classList.toggle('scrolled', window.scrollY > 50);
    });

    // Responsive menu
    const menuToggle = document.querySelector('.menu-toggle');
    const navLinks = document.querySelector('nav ul');
    menuToggle.addEventListener('click', () => {
      navLinks.classList.toggle('active');
    });
  </script>
</body>
</html>
