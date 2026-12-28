<?php
  include("connection.php")

  
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Page</title>
  <link rel="stylesheet" href="login-landing_style.css">
</head>
<body>
  <div class="header">
    <div class="header-content">
      <div class="logo">
        <img src="img/logo1.jpg" alt="Logo" class="logo-img">
        <span class="logo-text">STUDENT ACHIEVEMENT TRACKING SYSTEM</span>
      </div>
      <div class="nav-buttons">
        <button><a href="home.html" style="color: white;">Home</a></button>
        <button><a href="about.html" style="color: white;">About Us</a></button>
      </div>
    </div>
  </div>

  <div class="login-container">
    <div class="login-box" id="login">
      <h2>Login</h2>
      <form name="login_form" action="loginlogic.php" method="POST">

        <label for="username">Username:</label>
        <input type="text" id="username" name="username" placeholder="Enter your username" required>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" placeholder="Enter your password" required>
        <div>
          <label for="remember">Remember me</label>
          <input type="checkbox" id="remember" name="remember" >
        </div>
        <a href="reset.html">Forgot Password?</a>
        
        <input type="submit" id="btn" value="Login" name="submit"/>
      
    </div>
  </div>
</body>
</html>
