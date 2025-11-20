<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

if (!isset($_GET['polling_id'])) {
    die("Polling tidak ditemukan.");
}

$polling_id = $_GET['polling_id'];
$user_id = $_SESSION['user_id'];

// Cek kepemilikan polling
$check = pg_query_params($conn, "SELECT * FROM polling WHERE id = $1 AND user_id = $2", array($polling_id, $user_id));
if (!$check || pg_num_rows($check) == 0) {
    die("Polling tidak ditemukan atau bukan milik Anda.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $teks = trim($_POST['teks']);
    if (empty($teks)) {
        $error = "Pertanyaan tidak boleh kosong.";
    } else {
        $res = pg_query_params($conn, "INSERT INTO questions (polling_id, teks) VALUES ($1, $2)", array($polling_id, $teks));
        if ($res) {
            header("Location: question_detail.php?id=" . pg_last_oid($res)); // pg_last_oid may not return id; safer redirect to polling_detail
            header("Location: polling_detail.php?id=" . $polling_id);
            exit;
        } else {
            $error = "Gagal menyimpan pertanyaan.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pertanyaan</title>
    <style>
        body { font-family: Arial; background:#f4f6f9; }
        .container { width:50%; margin:40px auto; background:white; padding:20px; border-radius:8px; }
        input, textarea { width:100%; padding:8px; margin:8px 0; }
        button { padding:8px 12px; background:#28a745; color:#fff; border:none; border-radius:4px; }
    </style>
</head>
<body>
<div class="container">
    <h2>Tambah Pertanyaan</h2>
    <?php if (!empty($error)) echo "<p style='color:red;'>".htmlspecialchars($error)."</p>"; ?>
    <form method="POST" action="">
        <label>Pertanyaan</label>
        <textarea name="teks" required></textarea>
        <button type="submit">Simpan</button>
        <a href="polling_detail.php?id=<?= $polling_id ?>"><button type="button" style="background:#6c757d;">Batal</button></a>
    </form>
</div>
</body>
</html>
