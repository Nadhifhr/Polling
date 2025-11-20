<?php
session_start();
include("config/db.php");

if (!isset($_GET['id'])) {
    die("Pertanyaan tidak ditemukan.");
}

$qid = $_GET['id'];
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

// Ambil question + polling info
$res = pg_query_params(
    $conn,
    "SELECT q.*, p.user_id, p.id AS polling_id 
     FROM questions q 
     JOIN polling p ON q.polling_id = p.id 
     WHERE q.id = $1",
    array($qid)
);

if (!$res || pg_num_rows($res) == 0) {
    die("Pertanyaan tidak ditemukan.");
}

$q = pg_fetch_assoc($res);
$polling_id = $q['polling_id'];

// Ambil choices
$choice_res = pg_query_params(
    $conn,
    "SELECT * FROM choice WHERE question_id = $1 ORDER BY id ASC",
    array($qid)
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pertanyaan</title>
    <style>
        body { font-family: Arial; background:#f4f6f9; }
        .container { width:70%; margin:40px auto; background:white; padding:20px; border-radius:8px; }
        .button { padding:8px 12px; background:#28a745; color:white; border-radius:4px; text-decoration:none; }
        .btn-edit { background:#ffc107; color:#000; }
        .btn-delete { background:#dc3545; }
        table { width:100%; border-collapse:collapse; margin-top:15px; }
        th { background:#f0f0f0; text-align:left; }
        th, td { padding:12px; border-bottom:1px solid #ddd; }
        tr:hover { background:#fafafa; }
    </style>

    <script>
        function confirmDeleteChoice(id){
            if(confirm("Yakin ingin menghapus pilihan ini?")){
                window.location.href = "choice_delete.php?id=" + encodeURIComponent(id) + "&question_id=<?= (int)$qid ?>";
            }
        }
    </script>

</head>
<body>
<div class="container">
    <h2>Pertanyaan</h2>
    <p><?= htmlspecialchars($q['teks']) ?></p>

    <a href="choice_add.php?question_id=<?= $qid ?>" class="button">+ Tambah Pilihan</a>
    <a href="question_edit.php?id=<?= $qid ?>" class="button btn-edit">Edit Pertanyaan</a>
    <a href="polling_detail.php?id=<?= $polling_id ?>" class="button" style="background:#6c757d;">Kembali</a>

    <hr>
    <h3>Daftar Pilihan</h3>

    <table>
        <tr>
            <th style="width:60%;">Pilihan</th>
            <th style="width:15%;">Votes</th>
            <th style="width:25%;">Aksi</th>
        </tr>

        <?php
        if ($choice_res && pg_num_rows($choice_res) > 0) {
            while ($c = pg_fetch_assoc($choice_res)) {
                $votes = isset($c['votes']) ? (int)$c['votes'] : 0;

                echo "<tr>";
                echo "<td>" . htmlspecialchars($c['teks']) . "</td>";
                echo "<td>" . $votes . "</td>";
                echo "<td>";
                echo "<a href='choice_edit.php?id=" . $c['id'] . "' class='button btn-edit'>Edit</a> ";
                echo "<a href='javascript:confirmDeleteChoice(" . $c['id'] . ")' class='button btn-delete'>Hapus</a>";
                echo "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='3' style='text-align:center;'>Belum ada pilihan.</td></tr>";
        }
        ?>
    </table>
</div>
</body>
</html>