<?php
require 'config.php';
$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo ->prepare("SELECT * FROM users WHERE username = ?");
    $stmt ->execute([$username]);
    $user = $stmt -> fetch(PDO::FETCH_ASSOC);

    IF ($user && password_verify($password, $user['password_hash'])){
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header("location: dashboard.php");
        exit;
    }else{
        $error = "Invalid username or password. ";
    }
}

?>
<!DOCTYPE html>
<html>
    <head>
        <title>Log In</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <form method="post" class="box">
            <h2>Log in</h2>
            <?php if($error): ?><p class ="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
                <input type="text" name="username" placeholder="Enter username" required>
                <input type="email" name="email" placeholder="Enter email" required>
                <input type="password" name="password" placeholder="Enter password" required>
                <button type="submit">Log In</button>
                <p><a href="forgot-password.php">Forgot password</a></p>
                <p>No account <a href="signup.php">Sign Up</a></p>
        </form>
    </body>
</html>