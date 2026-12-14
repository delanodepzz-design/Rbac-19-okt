<?php
require __DIR__ . '/../config.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (password_verify($_POST['password'] ?? '', get_password_hash())) {
        session_regenerate_id(true);
        $_SESSION['admin'] = true;
        header('Location: index.php');
        exit;
    }
    $error = 'Password salah. Coba lagi.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk Admin</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body class="admin-body">
<div class="login-box card">
  <h2>Masuk ke panel admin</h2>
  <?php if ($error): ?><div class="alert err"><?= e($error) ?></div><?php endif; ?>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <label for="password">Password</label>
    <input type="password" id="password" name="password" required autofocus>
    <p style="margin-top:16px"><button class="btn-admin" type="submit">Masuk</button></p>
  </form>
  <p style="margin-top:14px"><a href="../index.php">Kembali ke website</a></p>
</div>
</body>
</html>
