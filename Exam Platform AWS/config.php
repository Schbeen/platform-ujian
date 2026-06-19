<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'ujian_user');
define('DB_PASS', 'ujian_pass123');
define('DB_NAME', 'db_ujian');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
session_start();
?>
