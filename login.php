<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="login-body">

<div class="login-card">

    <div class="login-icon">🔒</div>

    <h2>Welcome Back</h2>
    <p class="sub-text">Sign in to access Employee Management System</p>

    <form method="POST" action="login_process.php">

        <label>Email Address *</label>
        <input type="text" name="username" placeholder="admin@gmail.com" required>

        <label>Password *</label>
        <div class="password-box">
            <input type="password" name="password" required>
        </div>

        <div class="login-options">
            <label><input type="checkbox"> Remember me</label>
            <a href="#">Forgot Password?</a>
        </div>

        <button type="submit" class="login-btn">Sign In</button>

        <?php if(isset($_GET['error'])): ?>
            <p class="error">Invalid Login</p>
        <?php endif; ?>

    </form>

    <div class="demo-box">
        Demo Credentials:<br>
        Email: admin@gmail.com | Password: admin123
    </div>

</div>

</body>
</html>