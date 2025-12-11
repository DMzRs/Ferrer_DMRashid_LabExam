<?php
session_start();

$username = "admin";
$password = "password";

$message = "";

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $input_username = $_POST['username'];
    $input_password = $_POST['password'];

    if($username === $input_username && $password === $input_password) {
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $username;
        header("Location: home.php");
        exit();
    } else {
        $message = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign in</title>
  <link rel='stylesheet' href='style/login_style.css'>
</head>
<body>
  <div class="Whole_BG">
    <div class="First_Main_BG">
      <div class="Login_Window">
        <div class="header">
          <h1>Sign in</h1>
        </div>
        <div class="special_buttons">
          <div class="icon_container">
           <img src="image/fb_icon.png" alt="">
          </div>
          <div class="icon_container">
           <img src="image/google_icon.png" alt="">
          </div>
          <div class="icon_container">
           <img src="image/github_icon.png" alt="">
          </div>
        </div>
        <div class="form_container">
          <form method="POST" action="">
            <input type="text" name="username" class="username" placeholder="Username" required>
            <input type="password" name="password" class="password" placeholder="Password" required>
            <button type="submit" name="login" style="color: white;">SIGN IN</button>
          </form>
          <?php if (!empty($message)) { ?>
            <p class="error" style="color: red;font-size: 14px;margin-top: 10px;text-align: center;"><?php echo $message; ?></p>
          <?php } ?>
        </div>
      </div>
    </div>
    <div class="Second_Main_BG">
      <div class="Signup_Window">
        <div class="logo_container">
         <img src="image/skills_logo.jpg" alt="">
        </div>
        <div class="greeting_container">
          <h1>Welcome to CCE Skills Clinic!</h1>
        </div>
        <div class="link_container">
          <h4>New Here?</h4>
        </div>
        <div>
          <div class="button_container">
            <Button><a href="register.php" style="text-decoration:none; color:#FFD700;">SIGN UP</a></Button>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>