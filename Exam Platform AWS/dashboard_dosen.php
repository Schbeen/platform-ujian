<?php
require_once 'auth.php';
requireRole(['dosen']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Dosen</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f4ff; margin: 0; }
        .navbar { background: #155724; color: white; padding: 16px 32px; display: flex; justify-content: space-between; }
        .content { padding: 32px; }
        .card { background: white; border-radius: 12px; padding: 24px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        .badge { background: #28a745; color: white; padding: 4px 12px; border-radius: 20px; font-size: 12px; }
        input, select, textarea { width: 100%; padding: 10px; margin-bottom: 12px; border: 1px solid #ddd; border-radius: 8px; }
        button { padding: 10px 24px; background: #155724; color: white; border: none; border-radius: 8px; cursor: pointer; }
    </style>
</head>
<body>
<div class="navbar">
    <strong>Platform Ujian Online</strong>
    <span><?= $_SESSION['nama'] ?> <span class="badge">DOSEN</span> | <a href="logout.php" style="color:white">Logout</a></span>
</div>
<div class="content">
    <div class="card">
        <h3>Tambah Soal Ujian</h3>
        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_soal'])) {
            $stmt = $conn->prepare("INSERT INTO soal (pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, jawaban_benar, dibuat_oleh) VALUES (?,?,?,?,?,?,?)");
            $stmt->bind_param("ssssssi", $_POST['pertanyaan'], $_POST['opsi_a'], $_POST['opsi_b'], $_POST['opsi_c'], $_POST['opsi_d'], $_POST['jawaban_benar'], $_SESSION['user_id']);
            $stmt->execute();
            echo "<p style='color:green'>Soal berhasil ditambahkan!</p>";
        }
        ?>
        <form method="POST">
            <textarea name="pertanyaan" placeholder="Pertanyaan" rows="3" required></textarea>
            <input type="text" name="opsi_a" placeholder="Opsi A" required>
            <input type="text" name="opsi_b" placeholder="Opsi B" required>
            <input type="text" name="opsi_c" placeholder="Opsi C" required>
            <input type="text" name="opsi_d" placeholder="Opsi D" required>
            <select name="jawaban_benar" required>
                <option value="">Pilih Jawaban Benar</option>
                <option value="a">A</option>
                <option value="b">B</option>
                <option value="c">C</option>
                <option value="d">D</option>
            </select>
            <button type="submit" name="tambah_soal">Simpan Soal</button>
        </form>
    </div>
</div>
</body>
</html>
