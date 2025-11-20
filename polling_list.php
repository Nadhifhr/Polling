<?php
session_start();
include("config/db.php");

// 🔹 Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// 🔹 Ambil semua polling milik user (kalau mau semua user, hapus WHERE user_id = $1)
$query = "SELECT * FROM polling WHERE user_id = $1 ORDER BY tanggal_dibuat DESC";
$result = pg_query_params($conn, $query, array($user_id));

if (!$result) {
    die("Query error: " . pg_last_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Polling</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }

        /* Header pakai flex biar Logout sejajar kanan */
        header {
            background: #007bff;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h2 {
            margin: 0;
            font-size: 20px;
        }

        .logout {
            color: white;
            text-decoration: none;
            font-weight: bold;
            background: #dc3545;
            padding: 8px 15px;
            border-radius: 5px;
        }

        .logout:hover {
            background: #c82333;
        }

        .container {
            width: 80%;
            margin: 30px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border-bottom: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #f2f2f2;
        }

        a.button {
            display: inline-block;
            padding: 8px 15px;
            background: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        a.button:hover {
            background: #218838;
        }

        .action-buttons a {
            margin-right: 5px;
        }
    </style>
</head>
<body>

<header>
    <h2>Daftar Polling - <?= htmlspecialchars($username) ?></h2>
    <a class="logout" href="logout.php">Logout</a>
</header>

<div class="container">
    <a href="polling_add.php" class="button">+ Tambah Polling Baru</a>
    <br><br>

    <table>
        <tr>
            <th>Judul Polling</th>
            <th>Deskripsi</th>
            <th>Tanggal Buat</th>
            <th>Aksi</th>
        </tr>

        <?php
        if ($result && pg_num_rows($result) > 0) {
            while ($row = pg_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['judul']) . "</td>";
                echo "<td>" . htmlspecialchars($row['deskripsi']) . "</td>";
                echo "<td>" . htmlspecialchars($row['tanggal_dibuat']) . "</td>";
                echo "<td class='action-buttons'>
                        <a href='polling_detail.php?id=" . $row['id'] . "' class='button'>Detail</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='4' style='text-align:center;'>Belum ada polling.</td></tr>";
        }
        ?>
    </table>
</div>

</body>
</html>
