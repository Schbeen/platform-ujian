<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Platform Ujian Online</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f0f4ff; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .login-box { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); width: 380px; }
        h2 { text-align: center; margin-bottom: 24px; color: #1a3c6e; }
        input { width: 100%; padding: 12px; margin-bottom: 16px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; }
        button { width: 100%; padding: 12px; background: #1a3c6e; color: white; border: none; border-radius: 8px; font-size: 16px; cursor: pointer; }
        button:hover { background: #2a5298; }
        .error { color: red; font-size: 13px; margin-bottom: 12px; text-align: center; }
    </style>
</head>
<body>
<div class="login-box">
    <h2>Platform Ujian Online</h2>
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = $_POST['username'];
        $password = $_POST['password'];
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        if ($result && password_verify($password, $result['password'])) {
            $_SESSION['user_id'] = $result['id'];
            $_SESSION['role'] = $result['role'];
            $_SESSION['nama'] = $result['nama'];
            if ($result['role'] === 'admin') header("Location: dashboard_admin.php");
            elseif ($result['role'] === 'dosen') header("Location: dashboard_dosen.php");
            else header("Location: dashboard_mahasiswa.php");
            exit;
        } else {
            echo '<p class="error">Username atau password salah</p>';
        }
    }
    ?>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
</div>
</body>
</html>
