<?php
session_start();
if (isset($_SESSION['user'])) {
    header("Location: dashboard.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>ApexPlanet Final Project</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Welcome to ApexPlanet Final Project</h2>
<form method="POST" action="auth.php">
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit" name="login">Login</button>
    <button type="submit" name="register">Register</button>
</form>
</body>
</html>
