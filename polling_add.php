<?php
session_start();
include("config/db.php");


// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil data user
$user_id = $_SESSION['user_id'];

// Proses simpan data polling baru
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = trim($_POST['judul']);
    $deskripsi = trim($_POST['deskripsi']);

    if (!empty($judul)) {
        $query = "INSERT INTO polling (user_id, judul, deskripsi) VALUES ($1, $2, $3)";
        $result = pg_query_params($conn, $query, array($user_id, $judul, $deskripsi));

        if ($result) {
            header("Location: polling_list.php?success=1");
            exit;
        } else {
            $error = "⚠️ Gagal menyimpan polling!";
        }
    } else {
        $error = "Judul polling tidak boleh kosong!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buat Polling Baru</title>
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
            width: 450px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h2 { text-align: center; }
        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }
        textarea {
            height: 100px;
            resize: none;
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
        .back {
            text-align: center;
            margin-top: 15px;
        }
        .back a {
            color: #007bff;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Buat Polling Baru</h2>

    <?php if (!empty($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label for="judul">Judul Polling</label>
        <input type="text" name="judul" id="judul" placeholder="Masukkan judul polling" required>

        <label for="deskripsi">Deskripsi</label>
        <textarea name="deskripsi" id="deskripsi" placeholder="Masukkan deskripsi (opsional)"></textarea>

        <button type="submit">Simpan Polling</button>
    </form>

    <div class="back">
        <a href="polling_list.php">⬅️ Kembali ke daftar polling</a>
    </div>
</div>

</body>
</html>
