<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

if (!isset($_GET['question_id'])) {
    die("Pertanyaan tidak ditemukan.");
}

$question_id = $_GET['question_id'];

// Ambil polling_id untuk cek kepemilikan
$resq = pg_query_params(
    $conn,
    "SELECT q.id, q.polling_id, p.user_id
     FROM questions q
     JOIN polling p ON q.polling_id = p.id
     WHERE q.id = $1",
    array($question_id)
);

if (!$resq || pg_num_rows($resq) == 0) die("Pertanyaan tidak ditemukan.");
$row = pg_fetch_assoc($resq);

if ($row['user_id'] != $_SESSION['user_id']) die("Akses ditolak.");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $teks = trim($_POST['teks']);

    if (empty($teks)) {
        $error = "Pilihan tidak boleh kosong.";
    } else {
        // INSERT TANPA votes (karena kolomnya tidak ada)
        $res = pg_query_params(
            $conn,
            "INSERT INTO choice (question_id, teks) VALUES ($1, $2)",
            array($question_id, $teks)
        );

        if ($res) {
            header("Location: question_detail.php?id=" . $question_id);
            exit;
        } else {
            $error = "Gagal menyimpan pilihan.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pilihan</title>
    <style>
        body { font-family: Arial; background:#f4f6f9; }
        .container { width:50%; margin:40px auto; background:white; padding:20px; border-radius:8px; }
    </style>
</head>
<body>
<div class="container">
    <h2>Tambah Pilihan</h2>
    <?php if (!empty($error)) echo "<p style='color:red;'>".htmlspecialchars($error)."</p>"; ?>
    
    <form method="POST">
        <label>Pilihan</label>
        <input type="text" name="teks" required>
        <button type="submit">Simpan</button>
        <a href="question_detail.php?id=<?= $question_id ?>">
            <button type="button" style="background:#6c757d;">Batal</button>
        </a>
    </form>

</div>
</body>
</html>
