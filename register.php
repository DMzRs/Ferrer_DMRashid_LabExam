<?php
session_start();

$message = "";

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['signup'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $phonenumber = $_POST['number'];

    if(!empty($username) && !empty($email) && !empty($password) && !empty($phonenumber)) {
        $message = "Account created successfully! You can now log in.";
    } else {
        $message = "Please fill in all fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up</title>
  <link rel='stylesheet' href='style/login_style.css'>
</head>
<body>
  <div class="Whole_BG">
    <div class="Second_Main_BG">
      <div class="Signup_Window">
        <div class="logo_container">
         <img src="image/skills_logo.jpg" alt="">
        </div>
        <div class="greeting_container">
          <h1>Welcome to CCE Skills Clinic!</h1>
        </div>
        <div class="link_container">
          <h4>Already have an account?</h4>
        </div>
        <div>
          <div class="button_container">
            <Button><a href="login.php" style="text-decoration:none; color:#FFD700;">SIGN IN</a></Button>
          </div>
        </div>
      </div>
    </div>
    <div class="First_Main_BG">
      <div class="Login_Window">
        <div class="header">
          <h1>Create Account</h1>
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
            <input type="text" name="email" class="email" placeholder="Email" required>
            <input type="password" name="password" class="password" placeholder="Password" required>
            <input type="text" name="number" class="number" placeholder="Phone Number" required>
            <button type="submit" name="signup" style="color: white;">SIGN UP</button>
          </form>
          <?php if (!empty($message)) { ?>
            <p class="error" style="color: green;font-size: 14px;margin-top: 10px;text-align: center;"><?php echo $message; ?></p>
          <?php } ?>
        </div>
      </div>
    </div>
  </div>
</body>
</html>