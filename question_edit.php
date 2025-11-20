<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("Pertanyaan tidak ditemukan.");
}

$qid = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Ambil pertanyaan dan cek kepemilikan melalui join ke polling
$query = "SELECT q.*, p.user_id, p.id AS polling_id FROM questions q JOIN polling p ON q.polling_id = p.id WHERE q.id = $1";
$res = pg_query_params($conn, $query, array($qid));
if (!$res || pg_num_rows($res) == 0) {
    die("Pertanyaan tidak ditemukan.");
}
$row = pg_fetch_assoc($res);
if ($row['user_id'] != $user_id) die("Akses ditolak.");

// proses update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $teks = trim($_POST['teks']);
    if (empty($teks)) {
        $error = "Pertanyaan tidak boleh kosong.";
    } else {
        $u = pg_query_params($conn, "UPDATE questions SET teks = $1 WHERE id = $2", array($teks, $qid));
        if ($u) {
            header("Location: polling_detail.php?id=" . $row['polling_id']);
            exit;
        } else {
            $error = "Gagal menyimpan perubahan.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pertanyaan</title>
    <style>
        body { font-family: Arial; background:#f4f6f9; }
        .container { width:50%; margin:40px auto; background:white; padding:20px; border-radius:8px; }
    </style>
</head>
<body>
<div class="container">
    <h2>Edit Pertanyaan</h2>
    <?php if (!empty($error)) echo "<p style='color:red;'>".htmlspecialchars($error)."</p>"; ?>
    <form method="POST" action="">
        <label>Pertanyaan</label>
        <textarea name="teks" required><?= htmlspecialchars($row['teks']) ?></textarea>
        <button type="submit">Simpan</button>
        <a href="polling_detail.php?id=<?= $row['polling_id'] ?>"><button type="button" style="background:#6c757d;">Batal</button></a>
    </form>
</div>
</body>
</html>
