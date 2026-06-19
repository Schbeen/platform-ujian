<?php
require_once 'auth.php';
requireRole(['mahasiswa']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ujian Online</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f4ff; margin: 0; }
        .navbar { background: #0c4a6e; color: white; padding: 16px 32px; display: flex; justify-content: space-between; }
        .content { padding: 32px; max-width: 700px; margin: 0 auto; }
        .card { background: white; border-radius: 12px; padding: 24px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        .badge { background: #0284c7; color: white; padding: 4px 12px; border-radius: 20px; font-size: 12px; }
        .soal-item { margin-bottom: 24px; padding-bottom: 24px; border-bottom: 1px solid #eee; }
        label { display: block; margin: 8px 0; cursor: pointer; }
        button { padding: 12px 32px; background: #0c4a6e; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; }
    </style>
</head>
<body>
<div class="navbar">
    <strong>Platform Ujian Online</strong>
    <span><?= $_SESSION['nama'] ?> <span class="badge">MAHASISWA</span> | <a href="logout.php" style="color:white">Logout</a></span>
</div>
<div class="content">
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_ujian'])) {
        $benar = 0; $total = 0;
        foreach ($_POST['jawaban'] as $soal_id => $jawaban) {
            $total++;
            $check = $conn->query("SELECT jawaban_benar FROM soal WHERE id=$soal_id")->fetch_assoc();
            if ($check['jawaban_benar'] === $jawaban) $benar++;
            $stmt = $conn->prepare("INSERT INTO jawaban (user_id, soal_id, jawaban) VALUES (?,?,?) ON DUPLICATE KEY UPDATE jawaban=?");
            $stmt->bind_param("iiss", $_SESSION['user_id'], $soal_id, $jawaban, $jawaban);
            $stmt->execute();
        }
        echo "<div class='card'><h3>Hasil Ujian</h3><p>Skor kamu: <strong>$benar / $total</strong></p></div>";
    }
    ?>
    <div class="card">
        <h3>Soal Ujian</h3>
        <form method="POST">
        <?php
        $soal_list = $conn->query("SELECT * FROM soal");
        $no = 1;
        while ($soal = $soal_list->fetch_assoc()) {
            echo "<div class='soal-item'>";
            echo "<p><strong>$no. {$soal['pertanyaan']}</strong></p>";
            foreach (['a','b','c','d'] as $opsi) {
                $key = "opsi_$opsi";
                echo "<label><input type='radio' name='jawaban[{$soal['id']}]' value='$opsi' required> " . strtoupper($opsi) . ". {$soal[$key]}</label>";
            }
            echo "</div>";
            $no++;
        }
        ?>
        <button type="submit" name="submit_ujian">Submit Jawaban</button>
        </form>
    </div>
</div>
</body>
</html>
