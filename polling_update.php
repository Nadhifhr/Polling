<?php
session_start();
include("config/db.php");

// Pastikan user login
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $polling_id = $_POST['id'];
    $judul = trim($_POST['judul']);
    $deskripsi = trim($_POST['deskripsi']);
    $user_id = $_SESSION['user_id'];

    if (empty($judul) || empty($deskripsi)) {
        die("Semua field wajib diisi.");
    }

    // Pastikan polling benar milik user
    $check = pg_query_params($conn,
        "SELECT * FROM polling WHERE id = $1 AND user_id = $2",
        array($polling_id, $user_id)
    );

    if (!$check || pg_num_rows($check) == 0) {
        die("Akses ditolak! Polling bukan milik Anda.");
    }

    // Update polling
    $query = "UPDATE polling SET judul = $1, deskripsi = $2 WHERE id = $3";
    $result = pg_query_params($conn, $query, array($judul, $deskripsi, $polling_id));

    if ($result) {
        header("Location: polling_detail.php?id=" . $polling_id);
        exit;
    } else {
        echo "<p style='color:red;'>Gagal mengupdate polling!</p>";
    }
} else {
    header("Location: polling_list.php");
    exit;
}
?>
