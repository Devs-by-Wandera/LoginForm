<?php
require 'config.php';
require 'mail.php';
$message ='';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $email = trim($_POST['email']);
  $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
  $stmt->execute([$email]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

  if($user){
    //remove any older tokens for this user
    $pdo->prepare("DELETE FROM password_resets WHERE user_id = ?") ->execute([$user['id']]);

    $token = bin2hex(random_bytes(32));
    $tokenHash = hash('sha256',$token);
    $pdo->prepare("INSERT INTO password_resets (user_id, token_hash, expires_at)
                  VALUES (?,?, DATE_ADD(NOW(), INTERVAL 1 HOUR))") ->execute([$user['id'],$tokenHash]);
    
    $link = "http://localhost/LoginForm/reset-password.php?token=" . $token;
    sendResetEmail($email, $link);
  }
  //same message whether or not the email exists
  $message = "If that email is registered, a reset link has been sent. ";
}
?>
<!DOCTYPE html>
<html>
  <head>
    <title>Forgot Password</title>
    <link rel="stylesheet" href="style.css">

  </head>
  <bdy>
    <form method="post" class="box">
      <h2>Forgot Password</h2>
       <?php if ($message): ?><p><?= htmlspecialchars($message) ?></p><?php endif; ?>
        <input type="email" name="email" placeholder="Enter your email" required>
        <button type="submit">Send Reset Link</button>
        <p><a href="login.php">Back to login</a></p>

    </form>
   
  </bdy>
</html>