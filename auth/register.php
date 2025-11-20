<?php
include("../config/db.php"); // koneksi ke PostgreSQL

// --- KODE DEBUGGING SEMENTARA START ---
// Ambil daftar kolom dari tabel users
$result_cols = pg_query($conn, "SELECT column_name FROM information_schema.columns WHERE table_name = 'users' AND table_schema = 'public'");
$columns = pg_fetch_all_columns($result_cols, 0);

if (!in_array('nama_lengkap', $columns)) {
    die("DEBUG ERROR: Kolom 'nama_lengkap' tidak ditemukan di database yang terhubung. Periksa dbname di config/db.php atau struktur tabel users di pgAdmin.");
}
// --- KODE DEBUGGING SEMENTARA END ---

// Proses form register
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $email = trim($_POST['email']);

    // Enkripsi password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Cek apakah username sudah ada di database
    $check_query = "SELECT * FROM users WHERE username = $1";
    $check_result = pg_query_params($conn, $check_query, array($username));

    if (pg_num_rows($check_result) > 0) {
        $error = "❌ Username sudah digunakan!";
    } else {
        // Simpan data user baru ke database
        $query = "INSERT INTO users (username, password, nama_lengkap, email) 
                  VALUES ($1, $2, $3, $4)";
        $result = pg_query_params($conn, $query, array($username, $hashed_password, $nama_lengkap, $email));

        if ($result) {
            header("Location: login.php?registered=1");
            exit;
        } else {
            $error = "⚠️ Gagal mendaftar. Silakan coba lagi.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register Akun</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            width: 350px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #007bff;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover { background: #0056b3; }
        .error {
            color: red;
            text-align: center;
            margin-bottom: 10px;
        }
        .login-link {
            text-align: center;
            margin-top: 15px;
        }
        .login-link a {
            color: #007bff;
            text-decoration: none;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Register Akun</h2>

    <?php if (!empty($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" required>
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email (opsional)">
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Daftar</button>
    </form>

    <div class="login-link">
        <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
    </div>
</div>

</body>
</html>
