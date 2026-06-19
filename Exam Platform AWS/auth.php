<?php
require_once 'config.php';

function requireRole($allowed_roles) {
    if (!isset($_SESSION['role'])) {
        header("Location: index.php");
        exit;
    }
    if (!in_array($_SESSION['role'], $allowed_roles)) {
        http_response_code(403);
        die("
        <div style='text-align:center; margin-top:100px; font-family:Arial'>
            <h2 style='color:red'>403 - Akses Ditolak</h2>
            <p>Kamu tidak memiliki izin untuk mengakses halaman ini.</p>
            <a href='index.php'>Kembali ke Login</a>
        </div>");
    }
}
?>
