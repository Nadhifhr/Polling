<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

if (!isset($_GET['id']) || !isset($_GET['question_id'])) {
    die("Parameter tidak lengkap.");
}

$cid = $_GET['id'];
$question_id = $_GET['question_id'];

// Cek apakah pilihan ini milik user yang login
$res = pg_query_params($conn,
    "SELECT c.id, q.polling_id, p.user_id
     FROM choice c
     JOIN questions q ON c.question_id = q.id
     JOIN polling p ON q.polling_id = p.id
     WHERE c.id = $1",
    array($cid)
);

if (!$res || pg_num_rows($res) == 0) {
    die("Pilihan tidak ditemukan.");
}

$row = pg_fetch_assoc($res);

// Cek pemilik polling
if ($row['user_id'] != $_SESSION['user_id']) {
    die("Akses ditolak.");
}

// Hapus pilihan
$delete = pg_query_params($conn,
    "DELETE FROM choice WHERE id = $1",
    array($cid)
);

if ($delete) {
    header("Location: question_detail.php?id=" . $question_id);
    exit;
} else {
    die("Gagal menghapus pilihan.");
}
?>
