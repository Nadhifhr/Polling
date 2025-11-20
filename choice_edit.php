<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

if (!isset($_GET['id'])) die("Pilihan tidak ditemukan.");
$cid = $_GET['id'];

// Ambil data choice + cek apakah pilihan ini milik user
$res = pg_query_params($conn,
    "SELECT c.*, q.polling_id, q.id AS question_id, p.user_id 
     FROM choice c
     JOIN questions q ON c.question_id = q.id
     JOIN polling p ON q.polling_id = p.id
     WHERE c.id = $1",
    array($cid)
);

if (!$res || pg_num_rows($res) == 0) die("Pilihan tidak ditemukan.");
$row = pg_fetch_assoc($res);

if ($row['user_id'] != $_SESSION['user_id']) {
    die("Akses ditolak.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $teks = trim($_POST['teks']);

    if (empty($teks)) {
        $error = "Teks pilihan tidak boleh kosong.";
    } else {
        // Update pilihan
        $u = pg_query_params($conn,
            "UPDATE choice SET teks = $1 WHERE id = $2",
            array($teks, $cid)
        );

        if ($u) {
            header("Location: question_detail.php?id=" . $row['question_id']);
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
    <title>Edit Pilihan</title>
    <style>
        body { font-family: Arial; background:#f4f6f9; }
        .container {
            width:50%;
            margin:40px auto;
            background:white;
            padding:20px;
            border-radius:8px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }
        input[type=text] {
            width:100%;
            padding:10px;
            margin-top:10px;
            border:1px solid #ccc;
            border-radius:5px;
        }
        button {
            margin-top:15px;
            padding:8px 12px;
            border:none;
            background:#28a745;
            color:white;
            border-radius:5px;
            cursor:pointer;
        }
        .btn-cancel {
            background:#6c757d;
            text-decoration:none;
            padding:8px 12px;
            border-radius:5px;
            margin-left:10px;
            color:white;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Pilihan</h2>

    <?php if (!empty($error)) : ?>
        <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Pilihan</label>
        <input type="text" name="teks" value="<?= htmlspecialchars($row['teks']) ?>" required>

        <button type="submit">Simpan</button>
        <a href="question_detail.php?id=<?= $row['question_id'] ?>" class="btn-cancel">Batal</a>
    </form>
</div>

</body>
</html>
