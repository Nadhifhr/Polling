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

// Ambil question + polling_id + owner
$res = pg_query_params($conn, "
    SELECT q.id, q.polling_id, p.user_id 
    FROM questions q 
    JOIN polling p ON q.polling_id = p.id 
    WHERE q.id = $1
", array($qid));




if (!$res || pg_num_rows($res) == 0) die("Pertanyaan tidak ditemukan.");

$row = pg_fetch_assoc($res);
if ($row['user_id'] != $user_id) die("Akses ditolak.");

$polling_id = $row['polling_id'];

// Transaction: hapus choice -> hapus question
pg_query($conn, "BEGIN");
$ok = true;

$r1 = pg_query_params($conn, "DELETE FROM choice WHERE question_id = $1", array($qid));
if ($r1 === false) $ok = false;

$r2 = pg_query_params($conn, "DELETE FROM questions WHERE id = $1", array($qid));
if ($r2 === false) $ok = false;

if ($ok) {
    pg_query($conn, "COMMIT");
    header("Location: polling_detail.php?id=" . $polling_id);
    exit;
} else {
    pg_query($conn, "ROLLBACK");
    die("Gagal menghapus pertanyaan.");
}
?>
