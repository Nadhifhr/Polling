<?php
session_start();
include("config/db.php");

// Pastikan user login
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

// Pastikan ada ID polling
if (!isset($_GET['id'])) {
    die("Polling tidak ditemukan.");
}

$polling_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Ambil data polling milik user
$query = "SELECT * FROM polling WHERE id = $1 AND user_id = $2";
$result = pg_query_params($conn, $query, array($polling_id, $user_id));

if (!$result || pg_num_rows($result) == 0) {
    die("Polling tidak ditemukan atau bukan milik Anda.");
}

$polling = pg_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Polling</title>
    <style>
        body { font-family: Arial; background:#f4f6f9; padding:0; margin:0; }
        .container { width: 60%; margin: 40px auto; background:white; padding:25px;
                     border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1); }
        label { font-weight: bold; }
        input[type=text], textarea {
            width:100%; padding:10px; margin:8px 0; border:1px solid #ccc;
            border-radius:5px;
        }
        button {
            padding:10px 15px; background:#28a745; color:white;
            border:none; border-radius:5px; cursor:pointer;
        }
        button:hover { background:#218838; }
        a { text-decoration:none; }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Polling</h2>

    <form method="POST" action="polling_update.php">
        <input type="hidden" name="id" value="<?= $polling['id'] ?>">

        <label>Judul Polling</label>
        <input type="text" name="judul" value="<?= htmlspecialchars($polling['judul']) ?>" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi" required><?= htmlspecialchars($polling['deskripsi']) ?></textarea>

        <button type="submit">Simpan Perubahan</button>
        <a href="polling_detail.php?id=<?= $polling['id'] ?>">
            <button type="button" style="background:#6c757d;">Kembali</button>
        </a>
    </form>
</div>

</body>
</html>
