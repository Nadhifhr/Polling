<?php
// Ganti dengan detail koneksi PostgreSQL Anda
$host = "localhost";
$port = "5432"; // Port default PostgreSQL
$dbname = "polling_db"; // NAMA DATABASE ANDA
$user = "postgres"; // USERNAME POSTGRES
$password = "06092008"; // GANTI DENGAN PASSWORD POSTGRES ANDA

$connection_string = "host=$host port=$port dbname=$dbname user=$user password=$password";
$conn = pg_connect($connection_string);

// Tambahkan pengecekan koneksi yang lebih ketat
if (!$conn) {
    die("Koneksi Database Gagal. Pastikan PostgreSQL Server berjalan dan kredensial di config/db.php benar!");
}

// Opsional: Pastikan kode ini dieksekusi sebelum header()
ini_set('display_errors', 1);
error_reporting(E_ALL);
?>