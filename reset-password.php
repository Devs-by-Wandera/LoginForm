<?php
require 'config.php';
$error = '';
$valid = false;

$token = $_GET['token'] ?? $_POST['token'] ?? '';
$tokenHash = hash('sha256', $token);

$stmt = $pdo->prepare("SELECT * FROM password_resets WHERE token_hash = ? AND expires_at > NOW()");
$stmt->execute([$tokenHash]);
$reset = $stmt->fetch(PDO::FETCH_ASSOC);

if ($reset) {
  $valid = true;

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    if (strlen($password) < 8) {
      $error = "Password must be at least 8 characters.";
    } elseif ($password !== $confirm) {
      $error = "Passwords do not match.";
    } else {
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?")
          ->execute([$hash, $reset['user_id']]);

      // Token is single-use
      $pdo->prepare("DELETE FROM password_resets WHERE user_id = ?")
          ->execute([$reset['user_id']]);

      header("Location: login.php?reset=1");
      exit;
    }
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Reset Password</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="box">
  <?php if (!$valid): ?>
    <h2>Link expired</h2>
    <p>This reset link is invalid or has expired.</p>
    <a href="forgot-password.php">Request a new one</a>
  <?php else: ?>
    <form method="POST">
      <h2>Choose a new password</h2>
      <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
      <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
      <input type="password" name="password" placeholder="New password" required>
      <input type="password" name="confirm" placeholder="Confirm new password" required>
      <button type="submit">Reset Password</button>
    </form>
  <?php endif; ?>
  </div>
</body>
</html>