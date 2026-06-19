<?php
require_once 'auth.php';
requireRole(['admin']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f4ff; margin: 0; }
        .navbar { background: #1a3c6e; color: white; padding: 16px 32px; display: flex; justify-content: space-between; }
        .content { padding: 32px; }
        .card { background: white; border-radius: 12px; padding: 24px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        .badge { background: #dc3545; color: white; padding: 4px 12px; border-radius: 20px; font-size: 12px; }
        a { color: #1a3c6e; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #f8f9fa; }
    </style>
</head>
<body>
<div class="navbar">
    <strong>Platform Ujian Online</strong>
    <span><?= $_SESSION['nama'] ?> <span class="badge">ADMIN</span> | <a href="logout.php" style="color:white">Logout</a></span>
</div>
<div class="content">
    <div class="card">
        <h3>Manajemen User</h3>
        <?php
        $result = $conn->query("SELECT * FROM users ORDER BY role");
        echo "<table><tr><th>ID</th><th>Nama</th><th>Username</th><th>Role</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr><td>{$row['id']}</td><td>{$row['nama']}</td><td>{$row['username']}</td><td>{$row['role']}</td></tr>";
        }
        echo "</table>";
        ?>
    </div>
    <div class="card">
        <h3>Statistik Sistem</h3>
        <?php
        $total_users = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];
        $total_soal = $conn->query("SELECT COUNT(*) as c FROM soal")->fetch_assoc()['c'];
        $total_jawaban = $conn->query("SELECT COUNT(*) as c FROM jawaban")->fetch_assoc()['c'];
        ?>
        <p>Total User: <strong><?= $total_users ?></strong></p>
        <p>Total Soal: <strong><?= $total_soal ?></strong></p>
        <p>Total Jawaban Masuk: <strong><?= $total_jawaban ?></strong></p>
    </div>
</div>
</body>
</html>
