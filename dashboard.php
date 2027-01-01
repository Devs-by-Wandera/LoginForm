<?php
require 'config.php';
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
    <head>
        <title>
            <link rel="stylesheet" href="style.css">

        </title>
    </head>
    <body>
        <div class="box">
            <h2>Welcome, <?=htmlspecialchars($_SESSION['username']) ?></h2>
            <a href="logout.php">Log out</a>
        </div>
    </body>
</html>