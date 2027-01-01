<?php
require 'config.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username']);
  $email = trim($_POST['email']);
  $password = $_POST['password'];
  if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
    $error = "Please enter a valid email address. ";
  }
  elseif(strlen($username) < 3 || strlen($password) < 4) {
    $error = "Username must be 3+ characters and password 4+ characters.";
  } else {
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email =?");
    $stmt->execute([$username, $email]);

    if ($stmt->fetch()) {
      $error = "That username or email is already taken.";
    } else {
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $stmt = $pdo->prepare("INSERT INTO users (username,email, password_hash) VALUES (?,?, ?)");
      $stmt->execute([$username,$email, $hash]);

      session_regenerate_id(true);
      $_SESSION['user_id'] = $pdo->lastInsertId();
      $_SESSION['username'] = $username;
      $_SESSION['email'] = $email;
      header("Location: dashboard.php");
      exit;
    }
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Sign Up</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <form method="POST" class="box">
    <h2>Create Account</h2>
    <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <input type="text" name="username" placeholder="Enter Username" required>
    <input type="email" name="email" placeholder="Enter email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Sign Up</button>
    <p>Already have an account? <a href="login.php">Log in</a></p>
  </form>
</body>
</html>