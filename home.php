home.php
<?php
session_start();

if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOME</title>
</head>
<body>
    <h1>WELCOME, <?php echo $_SESSION['username']?>!</h1>
    <h1>You are now logged in!</h1>

    <a href="logout.php">Logout</a>
</body>
</html>