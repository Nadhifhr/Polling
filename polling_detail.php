<?php
session_start();
include("config/db.php");

// Pastikan user login
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

// Ambil ID polling dari URL
if (!isset($_GET['id'])) {
    die("Polling tidak ditemukan.");
}

$polling_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Ambil data polling
$query_polling = "SELECT * FROM polling WHERE id = $1 AND user_id = $2";
$result_polling = pg_query_params($conn, $query_polling, array($polling_id, $user_id));

if (!$result_polling || pg_num_rows($result_polling) == 0) {
    die("Polling tidak ditemukan atau bukan milik Anda.");
}

$polling = pg_fetch_assoc($result_polling);

// Ambil daftar pertanyaan untuk polling ini
$query_question = "SELECT * FROM questions WHERE polling_id = $1 ORDER BY id ASC";
$result_question = pg_query_params($conn, $query_question, array($polling_id));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Polling</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 0; }
        header { background: #007bff; color: white; padding: 15px; text-align: center; position: relative; }
        header a.logout { position: absolute; right: 20px; top: 18px; color: white; text-decoration: none; }
        header a.logout:hover { text-decoration: underline; }
        .container { width: 80%; margin: 30px auto; background: white; padding: 25px;
                     border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; }
        th, td { border-bottom: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #f2f2f2; }
        .button {
            display: inline-block; padding: 8px 12px; background: #28a745;
            color: white; text-decoration: none; border-radius: 5px;
        }
        .btn-edit { background: #ffc107; color: #000; }
        .btn-delete { background: #dc3545; }
        .btn-gray { background: #6c757d; }
        .inline { display:inline-block; margin-right:6px; }
    </style>
    <script>
        function confirmDeletePolling(id){
            if(confirm("Yakin ingin menghapus polling ini beserta seluruh pertanyaan & pilihan? Tindakan ini tidak bisa dikembalikan.")){
                window.location.href = "polling_delete.php?id=" + encodeURIComponent(id);
            }
        }
        function confirmDeleteQuestion(id){
            if(confirm("Yakin ingin menghapus pertanyaan ini beserta semua pilihan (choices)?")){
                window.location.href = "question_delete.php?id=" + encodeURIComponent(id);
            }
        }
        function confirmDeleteChoice(id, qid){
            if(confirm("Yakin ingin menghapus pilihan ini?")){
                window.location.href = "choice_delete.php?id=" + encodeURIComponent(id) + "&question_id=" + encodeURIComponent(qid);
            }
        }
    </script>
</head>
<body>

<header>
    <h2>Detail Polling</h2>
    <a href="logout.php" class="logout">Logout</a>
</header>

<div class="container">
    <h3><?= htmlspecialchars($polling['judul']) ?></h3>
    <p><strong>Deskripsi:</strong> <?= htmlspecialchars($polling['deskripsi']) ?></p>
    <p><strong>Tanggal Dibuat:</strong> <?= htmlspecialchars($polling['tanggal_dibuat']) ?></p>

    <a href="polling_edit.php?id=<?= $polling['id'] ?>" class="button inline btn-edit">✏ Edit Polling</a>
    <a href="javascript:void(0)" onclick="confirmDeletePolling(<?= (int)$polling['id'] ?>)" class="button inline btn-delete">🗑 Hapus Polling</a>

    <hr>
    <h3>Pertanyaan dalam Polling</h3>
    <a href="question_add.php?polling_id=<?= $polling['id'] ?>" class="button">+ Tambah Pertanyaan</a>
    <br><br>

    <table>
        <tr>
            <th>Pertanyaan</th>
            <th>Aksi</th>
        </tr>
        <?php
        if ($result_question && pg_num_rows($result_question) > 0) {
            while ($q = pg_fetch_assoc($result_question)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($q['teks']) . "</td>";
                echo "<td>";
                echo "<a href='question_detail.php?id=" . $q['id'] . "' class='button inline'>Detail</a> ";
                echo "<a href='question_edit.php?id=" . $q['id'] . "' class='button inline btn-edit'>Edit</a> ";
                echo "<a href=\"javascript:confirmDeleteQuestion(" . $q['id'] . ")\" class='button inline btn-delete'>Hapus</a>";
                echo "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='2' style='text-align:center;'>Belum ada pertanyaan.</td></tr>";
        }
        ?>
    </table>

    <br>
    <a href="polling_list.php" class="button btn-gray">⬅ Kembali</a>
</div>

</body>
</html>
