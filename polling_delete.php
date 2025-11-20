<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("Polling tidak ditemukan.");
}

$polling_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Pastikan polling milik user
$check = pg_query_params($conn, "SELECT * FROM polling WHERE id = $1 AND user_id = $2", array($polling_id, $user_id));
if (!$check || pg_num_rows($check) == 0) {
    die("Polling tidak ditemukan atau bukan milik Anda.");
}

// Gunakan transaction untuk konsistensi
pg_query($conn, "BEGIN");
$ok = true;

// Hapus choices yang terkait dengan questions polling
// Pertama ambil semua question id
$questions_res = pg_query_params($conn, "SELECT id FROM questions WHERE polling_id = $1", array($polling_id));
if ($questions_res && pg_num_rows($questions_res) > 0) {
    while ($row = pg_fetch_assoc($questions_res)) {
        $qid = $row['id'];
        $res = pg_query_params($conn, "DELETE FROM choices WHERE question_id = $1", array($qid));
        if ($res === false) { $ok = false; break; }
    }
}

// Hapus questions
if ($ok) {
    $resq = pg_query_params($conn, "DELETE FROM questions WHERE polling_id = $1", array($polling_id));
    if ($resq === false) $ok = false;
}

// Hapus polling
if ($ok) {
    $resp = pg_query_params($conn, "DELETE FROM polling WHERE id = $1", array($polling_id));
    if ($resp === false) $ok = false;
}

if ($ok) {
    pg_query($conn, "COMMIT");
    header("Location: polling_list.php");
    exit;
} else {
    pg_query($conn, "ROLLBACK");
    die("Gagal menghapus polling. Silakan coba lagi.");
}
?>
